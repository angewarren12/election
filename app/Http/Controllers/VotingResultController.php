<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\VotingResult;
use App\Models\Election;
use App\Models\VotingOffice;
use App\Models\VotingPlace;
use App\Models\Candidate;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class VotingResultController extends Controller
{
    /**
     * Afficher les résultats d'une élection
     */
    public function index(Election $election)
    {
        $votingOffices = VotingOffice::whereHas('votingPlace', function($query) use ($election) {
            $query->where('election_id', $election->id);
        })->with(['votingPlace.commune.department.region', 'votingPlace.sousPrefecture.department.region'])
        ->get();

        // Récupérer les résultats par bureau de vote
        $resultsByOffice = [];
        foreach ($votingOffices as $office) {
            $results = VotingResult::where('voting_office_id', $office->id)
                ->with('candidate')
                ->get();
            
            if ($results->count() > 0) {
                $resultsByOffice[$office->id] = [
                    'office' => $office,
                    'results' => $results,
                    'totals' => $this->calculateOfficeTotals($results)
                ];
            }
        }

        // Calculer les totaux globaux
        $globalTotals = $this->calculateGlobalTotals($election);

        return view('elections.results', compact('election', 'votingOffices', 'resultsByOffice', 'globalTotals'));
    }

    /**
     * Afficher les résultats d'un bureau de vote spécifique
     */
    public function showOfficeResults(Election $election, VotingOffice $votingOffice)
    {
        // Charger les relations nécessaires
        $votingOffice->load('votingPlace');
        
        // Récupérer tous les candidats de l'élection
        $allCandidates = Candidate::where('election_id', $election->id)->get();
        
        // Récupérer les résultats existants
        $existingResults = VotingResult::where('voting_office_id', $votingOffice->id)
            ->with(['candidate', 'createdBy'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Créer une collection de résultats complets (incluant les candidats sans résultats)
        $results = collect();
        
        foreach ($allCandidates as $candidate) {
            $candidateResult = $existingResults->where('candidate_id', $candidate->id)->first();
            
            if ($candidateResult) {
                // Utiliser le résultat existant
                $results->push($candidateResult);
            } else {
                // Créer un résultat vide pour ce candidat
                $emptyResult = new VotingResult([
                    'candidate_id' => $candidate->id,
                    'voting_office_id' => $votingOffice->id,
                    'votes_received' => 0,
                    'total_registered_voters' => 0,
                    'total_voters' => 0,
                    'total_valid_votes' => 0,
                    'total_invalid_votes' => 0,
                ]);
                $emptyResult->setRelation('candidate', $candidate);
                $results->push($emptyResult);
            }
        }
        
        $totals = $this->calculateOfficeTotals($existingResults);

        return view('elections.office-results', compact('election', 'votingOffice', 'results', 'allCandidates', 'totals'));
    }

    /**
     * Afficher le formulaire de saisie des résultats pour un bureau de vote
     */
    public function createOfficeResults(Election $election, VotingOffice $votingOffice)
    {
        $candidates = Candidate::where('election_id', $election->id)->get();
        
        // Vérifier s'il y a déjà des résultats pour ce bureau (optimisé avec eager loading)
        $existingResults = VotingResult::where('voting_office_id', $votingOffice->id)
            ->with(['candidate', 'createdBy'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Récupérer les statistiques générales si elles existent
        $generalStats = null;
        $candidateVotes = []; // Pour stocker les voix par candidat
        
        if ($existingResults->count() > 0) {
            // Prendre le résultat le plus récent pour les statistiques générales
            $latestResult = $existingResults->first(); // Premier = plus récent car trié par created_at desc
            $generalStats = [
                'total_registered_voters' => $latestResult->total_registered_voters,
                'total_voters' => $latestResult->total_voters,
                'total_valid_votes' => $latestResult->total_valid_votes,
                'blank_votes' => $latestResult->blank_votes,
                'total_invalid_votes' => $latestResult->total_invalid_votes,
            ];
            
            // Récupérer les voix par candidat (prendre les résultats les plus récents pour chaque candidat)
            $latestCandidateResults = VotingResult::where('voting_office_id', $votingOffice->id)
                ->where('votes_received', '>', 0) // Seulement les résultats avec des voix
                ->orderBy('created_at', 'desc')
                ->get()
                ->groupBy('candidate_id')
                ->map(function($group) {
                    return $group->first(); // Prendre le plus récent pour chaque candidat
                });
            
            foreach ($latestCandidateResults as $result) {
                $candidateVotes[$result->candidate_id] = $result->votes_received;
            }
            
            \Log::info('Statistiques générales récupérées', [
                'voting_office_id' => $votingOffice->id,
                'general_stats' => $generalStats,
                'candidate_votes' => $candidateVotes,
                'latest_result_id' => $latestResult->id,
                'latest_result_created_at' => $latestResult->created_at,
                'total_results_count' => $existingResults->count()
            ]);
        } else {
            // Si aucun résultat n'existe, pré-remplir avec les données du bureau
            $generalStats = [
                'total_registered_voters' => $votingOffice->registered_voters, // Pré-remplir avec la valeur connue
                'total_voters' => $votingOffice->registered_voters, // Pré-remplir avec la même valeur
                'total_valid_votes' => '',
                'blank_votes' => '',
                'total_invalid_votes' => '',
            ];
            
            \Log::info('Aucun résultat existant trouvé - Pré-remplissage avec données du bureau', [
                'voting_office_id' => $votingOffice->id,
                'registered_voters' => $votingOffice->registered_voters
            ]);
        }
        
        // Utiliser existingResults comme results pour la vue
        $results = $existingResults;
        
        return view('elections.create-office-results', compact('election', 'votingOffice', 'candidates', 'existingResults', 'generalStats', 'results', 'candidateVotes'));
    }

    /**
     * Enregistrer les résultats d'un bureau de vote
     */
    public function storeOfficeResults(Request $request, Election $election, VotingOffice $votingOffice)
    {
        \Log::info('storeOfficeResults appelé', [
            'election_id' => $election->id,
            'voting_office_id' => $votingOffice->id,
            'request_data' => $request->all()
        ]);
        
        try {
            // Si c'est juste l'enregistrement des statistiques générales (première étape)
            if ($request->has('total_registered_voters') && !$request->has('candidates')) {
                \Log::info('Sauvegarde des statistiques générales');
                $request->validate([
                    'total_registered_voters' => 'required|integer|min:0',
                    'total_voters' => 'required|integer|min:0',
                    'valid_votes' => 'required|integer|min:0',
                    'blank_votes' => 'required|integer|min:0',
                    'invalid_votes' => 'required|integer|min:0',
                ]);

                // Vérifier la cohérence
                if ($request->total_voters > $request->total_registered_voters) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Le nombre de votants ne peut pas dépasser le nombre d\'inscrits'
                    ], 422);
                }

                // Vérifier la cohérence des totaux
                $totalCalculated = $request->valid_votes + $request->blank_votes + $request->invalid_votes;
                if ($totalCalculated !== $request->total_voters) {
                    return response()->json([
                        'success' => false,
                        'message' => "Incohérence: Total votants ({$request->total_voters}) ≠ Suffrages exprimés ({$request->valid_votes}) + Bulletins blancs ({$request->blank_votes}) + Bulletins nuls ({$request->invalid_votes}) = {$totalCalculated}"
                    ], 422);
                }

                // Utiliser les valeurs du formulaire
                $totalValidVotes = $request->valid_votes;

                DB::beginTransaction();
                \Log::info('Transaction commencée');

                try {
                    // Supprimer les anciens résultats s'ils existent
                    $deletedCount = VotingResult::where('voting_office_id', $votingOffice->id)->delete();
                    \Log::info('Anciens résultats supprimés', ['count' => $deletedCount]);

                    // Créer un enregistrement temporaire avec les statistiques générales
                    // On utilise le premier candidat comme référence pour les statistiques générales
                    $firstCandidate = Candidate::where('election_id', $election->id)->first();
                    \Log::info('Premier candidat trouvé', ['candidate_id' => $firstCandidate ? $firstCandidate->id : null]);
                    
                    if ($firstCandidate) {
                        $votingResultData = [
                            'election_id' => $election->id,
                            'voting_office_id' => $votingOffice->id,
                            'candidate_id' => $firstCandidate->id,
                            'votes_received' => 0, // Temporaire, sera mis à jour lors de la saisie des candidats
                            'total_registered_voters' => $request->total_registered_voters,
                            'total_voters' => $request->total_voters,
                            'total_valid_votes' => $totalValidVotes,
                            'blank_votes' => $request->blank_votes,
                            'total_invalid_votes' => $request->invalid_votes,
                            'notes' => 'Statistiques générales enregistrées - En attente de saisie des candidats',
                            'created_by' => auth()->id()
                        ];
                        \Log::info('Données VotingResult à créer', $votingResultData);
                        
                        $votingResult = VotingResult::create($votingResultData);
                        \Log::info('VotingResult créé avec succès', ['id' => $votingResult->id]);
                    }

                    // Mettre à jour le bureau de vote avec les statistiques générales
                    \Log::info('Mise à jour du bureau de vote', [
                        'voting_office_id' => $votingOffice->id,
                        'registered_voters' => $request->total_registered_voters,
                        'total_voters' => $request->total_voters
                    ]);
                    
                    $votingOffice->update([
                        'registered_voters' => $request->total_registered_voters,
                        'total_voters' => $request->total_voters,
                        'valid_votes' => $totalValidVotes,
                        'invalid_votes' => $request->total_invalid_votes,
                    ]);
                    \Log::info('Bureau de vote mis à jour avec succès');

                    DB::commit();
                    \Log::info('Transaction commitée avec succès');

                    return response()->json([
                        'success' => true,
                        'message' => 'Statistiques générales enregistrées avec succès'
                    ]);

                } catch (\Exception $e) {
                    DB::rollback();
                    \Log::error('Erreur lors de la sauvegarde des statistiques générales', [
                        'error' => $e->getMessage(),
                        'file' => $e->getFile(),
                        'line' => $e->getLine(),
                        'trace' => $e->getTraceAsString()
                    ]);
                    throw $e;
                }
            }

            // Si c'est l'enregistrement complet avec les candidats (deuxième étape)
            \Log::info('Sauvegarde des résultats par candidat', [
                'candidates_count' => count($request->candidates ?? []),
                'candidates_data' => $request->candidates
            ]);
            $request->validate([
                'total_registered_voters' => 'required|integer|min:0',
                'total_voters' => 'required|integer|min:0',
                'valid_votes' => 'required|integer|min:0',
                'blank_votes' => 'required|integer|min:0',
                'invalid_votes' => 'required|integer|min:0',
                'candidates' => 'required|array',
                'candidates.*.candidate_id' => 'required|exists:candidates,id',
                'candidates.*.votes_received' => 'required|integer|min:0',
                'pv_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'notes' => 'nullable|string|max:1000'
            ]);

            // Utiliser les suffrages exprimés du formulaire (saisie manuelle)
            $totalValidVotes = $request->valid_votes;

            // Vérifier la cohérence des totaux
            $totalCalculated = $request->valid_votes + $request->blank_votes + $request->invalid_votes;
            if ($totalCalculated !== $request->total_voters) {
                return response()->json([
                    'success' => false,
                    'message' => "Incohérence: Total votants ({$request->total_voters}) ≠ Suffrages exprimés ({$request->valid_votes}) + Bulletins blancs ({$request->blank_votes}) + Bulletins nuls ({$request->invalid_votes}) = {$totalCalculated}"
                ], 422);
            }

            // Vérifier la cohérence des votes candidats
            $totalVotes = collect($request->candidates)->sum('votes_received');
            if ($totalVotes != $totalValidVotes) {
                return response()->json([
                    'success' => false,
                    'message' => "Le total des votes reçus ($totalVotes) ne correspond pas au nombre de suffrages exprimés ($totalValidVotes)"
                ], 422);
            }

            DB::beginTransaction();

            try {
                // Supprimer les anciens résultats s'ils existent
                VotingResult::where('voting_office_id', $votingOffice->id)->delete();

                // Gérer le téléchargement de la photo du PV
                $pvPhoto = null;
                if ($request->hasFile('pv_photo')) {
                    $photo = $request->file('pv_photo');
                    $photoName = time() . '_' . $votingOffice->id . '_pv.' . $photo->getClientOriginalExtension();
                    $photo->storeAs('public/voting-results', $photoName);
                    $pvPhoto = $photoName;
                }

                // Créer les nouveaux résultats
                \Log::info('Création des résultats pour chaque candidat', [
                    'candidates_to_create' => count($request->candidates)
                ]);
                
                foreach ($request->candidates as $index => $candidateData) {
                    \Log::info("Création du résultat pour le candidat {$index}", [
                        'candidate_id' => $candidateData['candidate_id'],
                        'votes_received' => $candidateData['votes_received']
                    ]);
                    
                    $result = VotingResult::create([
                        'election_id' => $election->id,
                        'voting_office_id' => $votingOffice->id,
                        'candidate_id' => $candidateData['candidate_id'],
                        'votes_received' => $candidateData['votes_received'],
                        'total_registered_voters' => $request->total_registered_voters,
                        'total_voters' => $request->total_voters,
                        'total_valid_votes' => $totalValidVotes,
                        'blank_votes' => $request->blank_votes,
                        'total_invalid_votes' => $request->invalid_votes,
                        'pv_photo' => $pvPhoto,
                        'notes' => $request->notes,
                        'created_by' => auth()->id()
                    ]);
                    
                    \Log::info("Résultat créé avec succès", [
                        'result_id' => $result->id,
                        'candidate_id' => $result->candidate_id,
                        'votes_received' => $result->votes_received
                    ]);
                }

                // Mettre à jour le bureau de vote
                $votingOffice->update([
                    'registered_voters' => $request->total_registered_voters,
                    'total_voters' => $request->total_voters,
                    'valid_votes' => $totalValidVotes,
                    'invalid_votes' => $request->invalid_votes,
                ]);

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => 'Résultats enregistrés avec succès !',
                    'redirect' => route('elections.office-results', [$election, $votingOffice])
                ]);

            } catch (\Exception $e) {
                DB::rollback();
                throw $e;
            }

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Erreur générale dans storeOfficeResults', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de l\'enregistrement: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Réinitialiser les résultats d'un bureau de vote
     */
    public function resetOfficeResults(Request $request, Election $election, VotingOffice $votingOffice)
    {
        \Log::info('resetOfficeResults appelé', [
            'election_id' => $election->id,
            'voting_office_id' => $votingOffice->id
        ]);

        try {
            DB::beginTransaction();

            // Supprimer tous les résultats pour ce bureau de vote
            $deletedCount = VotingResult::where('voting_office_id', $votingOffice->id)->delete();
            
            \Log::info('Résultats supprimés', [
                'voting_office_id' => $votingOffice->id,
                'deleted_count' => $deletedCount
            ]);

            // Réinitialiser les statistiques du bureau de vote
            $votingOffice->update([
                'registered_voters' => null,
                'total_voters' => null,
                'valid_votes' => null,
                'invalid_votes' => null,
            ]);

            \Log::info('Bureau de vote réinitialisé', [
                'voting_office_id' => $votingOffice->id
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Les statistiques générales ont été réinitialisées avec succès',
                'deleted_count' => $deletedCount
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            
            \Log::error('Erreur lors de la réinitialisation des statistiques', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de la réinitialisation: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Calculer les totaux pour un bureau de vote
     */
    private function calculateOfficeTotals($results)
    {
        if ($results->count() == 0) {
            return [
                'total_registered_voters' => 0,
                'total_voters' => 0,
                'total_valid_votes' => 0,
                'total_invalid_votes' => 0,
                'participation_rate' => 0,
                'validity_rate' => 0
            ];
        }

        $firstResult = $results->first();
        $totalRegisteredVoters = $firstResult->total_registered_voters;
        $totalVoters = $firstResult->total_voters;
        $totalValidVotes = $firstResult->total_valid_votes;
        $totalInvalidVotes = $firstResult->total_invalid_votes;

        $participationRate = $totalRegisteredVoters > 0 ? round(($totalVoters / $totalRegisteredVoters) * 100, 2) : 0;
        $validityRate = $totalVoters > 0 ? round(($totalValidVotes / $totalVoters) * 100, 2) : 0;

        return [
            'total_registered_voters' => $totalRegisteredVoters,
            'total_voters' => $totalVoters,
            'total_valid_votes' => $totalValidVotes,
            'total_invalid_votes' => $totalInvalidVotes,
            'participation_rate' => $participationRate,
            'validity_rate' => $validityRate
        ];
    }

    /**
     * Calculer les totaux globaux pour une élection
     */
    private function calculateGlobalTotals(Election $election)
    {
        // Récupérer les résultats les plus récents par bureau de vote
        $latestResults = VotingResult::where('election_id', $election->id)
            ->select('voting_office_id', 'total_registered_voters', 'total_voters', 'total_valid_votes', 'total_invalid_votes')
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('voting_office_id')
            ->map(function($group) {
                return $group->first(); // Prendre le plus récent pour chaque bureau
            });

        if ($latestResults->count() == 0) {
            return [
                'total_voters' => 0,
                'valid_votes' => 0,
                'invalid_votes' => 0,
                'participation_rate' => 0,
                'validity_rate' => 0,
                'candidate_totals' => []
            ];
        }

        // Calculer les totaux globaux depuis les résultats les plus récents
        $totalRegisteredVoters = $latestResults->sum('total_registered_voters');
        $totalVoters = $latestResults->sum('total_voters');
        $validVotes = $latestResults->sum('total_valid_votes');
        $invalidVotes = $latestResults->sum('total_invalid_votes');

        // Calculer les totaux par candidat (prendre les résultats les plus récents pour chaque candidat)
        $candidateResults = VotingResult::where('election_id', $election->id)
            ->where('votes_received', '>', 0)
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('candidate_id')
            ->map(function($group) {
                return $group->first(); // Prendre le plus récent pour chaque candidat
            });

        $candidateTotals = [];
        foreach ($candidateResults as $result) {
            $candidateTotals[] = [
                'candidate' => $result->candidate,
                'total_votes' => $result->votes_received,
                'percentage' => 0 // Sera calculé après
            ];
        }

        // Calculer les taux
        $participationRate = $totalRegisteredVoters > 0 ? round(($totalVoters / $totalRegisteredVoters) * 100, 2) : 0;
        $validityRate = $totalVoters > 0 ? round(($validVotes / $totalVoters) * 100, 2) : 0;

        // Calculer les pourcentages des candidats
        foreach ($candidateTotals as &$candidateTotal) {
            $candidateTotal['percentage'] = $validVotes > 0 ? round(($candidateTotal['total_votes'] / $validVotes) * 100, 2) : 0;
        }

        // Trier par nombre de voix décroissant
        usort($candidateTotals, function($a, $b) {
            return $b['total_votes'] <=> $a['total_votes'];
        });

        return [
            'total_voters' => $totalRegisteredVoters, // Utiliser les inscrits comme référence
            'valid_votes' => $validVotes,
            'invalid_votes' => $invalidVotes,
            'participation_rate' => $participationRate,
            'validity_rate' => $validityRate,
            'candidate_totals' => $candidateTotals
        ];
    }

    /**
     * Exporter les résultats en PDF
     */
    public function exportPdf(Election $election)
    {
        // TODO: Implémenter l'export PDF
        return response()->json(['message' => 'Export PDF à implémenter']);
    }

    /**
     * Afficher les résultats de tous les bureaux d'un lieu de vote
     */
    public function showVotingPlaceResults(Election $election, VotingPlace $votingPlace)
    {
        \Log::info('showVotingPlaceResults appelé', [
            'election_id' => $election->id,
            'voting_place_id' => $votingPlace->id
        ]);

        // Charger les relations nécessaires
        $votingPlace->load(['commune.department.region', 'sousPrefecture.department.region']);
        
        // Récupérer tous les bureaux de vote de ce lieu
        $votingOffices = VotingOffice::where('voting_place_id', $votingPlace->id)
            ->with(['votingResults.candidate'])
            ->get();

        // Récupérer les candidats de l'élection
        $candidates = Candidate::where('election_id', $election->id)->get();

        // Organiser les résultats par bureau
        $resultsByOffice = [];
        $totalStats = [
            'total_registered_voters' => 0,
            'total_voters' => 0,
            'total_valid_votes' => 0,
            'total_invalid_votes' => 0,
            'candidate_totals' => []
        ];

        foreach ($votingOffices as $office) {
            $officeResults = $office->votingResults()->orderBy('created_at', 'desc')->get();
            
            if ($officeResults->count() > 0) {
                $officeTotals = $this->calculateOfficeTotals($officeResults);
                
                // Ajouter aux totaux globaux
                $totalStats['total_registered_voters'] += $officeTotals['total_registered_voters'];
                $totalStats['total_voters'] += $officeTotals['total_voters'];
                $totalStats['total_valid_votes'] += $officeTotals['total_valid_votes'];
                $totalStats['total_invalid_votes'] += $officeTotals['total_invalid_votes'];

                $resultsByOffice[$office->id] = [
                    'office' => $office,
                    'results' => $officeResults,
                    'totals' => $officeTotals
                ];

                // Calculer les totaux par candidat pour ce bureau
                foreach ($officeResults as $result) {
                    $candidateId = $result->candidate_id;
                    if (!isset($totalStats['candidate_totals'][$candidateId])) {
                        $totalStats['candidate_totals'][$candidateId] = [
                            'candidate' => $result->candidate,
                            'total_votes' => 0,
                            'percentage' => 0
                        ];
                    }
                    $totalStats['candidate_totals'][$candidateId]['total_votes'] += $result->votes_received;
                }
            }
        }

        // Calculer les pourcentages globaux des candidats
        foreach ($totalStats['candidate_totals'] as &$candidateTotal) {
            $candidateTotal['percentage'] = $totalStats['total_valid_votes'] > 0 
                ? round(($candidateTotal['total_votes'] / $totalStats['total_valid_votes']) * 100, 2) 
                : 0;
        }

        // Trier les candidats par nombre de voix décroissant
        uasort($totalStats['candidate_totals'], function($a, $b) {
            return $b['total_votes'] <=> $a['total_votes'];
        });

        // Calculer les taux globaux
        $globalParticipationRate = $totalStats['total_registered_voters'] > 0 
            ? round(($totalStats['total_voters'] / $totalStats['total_registered_voters']) * 100, 2) 
            : 0;
        
        $globalValidityRate = $totalStats['total_voters'] > 0 
            ? round(($totalStats['total_valid_votes'] / $totalStats['total_voters']) * 100, 2) 
            : 0;

        \Log::info('Résultats du lieu de vote calculés', [
            'voting_place_id' => $votingPlace->id,
            'offices_count' => count($resultsByOffice),
            'total_stats' => $totalStats
        ]);

        return view('elections.voting-place-results', compact(
            'election', 
            'votingPlace', 
            'votingOffices', 
            'candidates', 
            'resultsByOffice', 
            'totalStats',
            'globalParticipationRate',
            'globalValidityRate'
        ));
    }

    /**
     * Exporter les résultats en Excel
     */
    public function exportExcel(Election $election)
    {
        // TODO: Implémenter l'export Excel
        return response()->json(['message' => 'Export Excel à implémenter']);
    }
}
