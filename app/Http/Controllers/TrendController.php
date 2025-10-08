<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TrendRequest;
use App\Models\TrendRecord;
use App\Models\TrendRecordHistory;
use App\Models\TrendNotification;
use App\Models\User;
use App\Models\VotingOffice;
use App\Models\Role;
use Carbon\Carbon;

class TrendController extends Controller
{
    // ===== ADMIN METHODS =====
    
    /**
     * Afficher la liste des demandes de tendances (Admin)
     */
    public function index()
    {
        $requests = TrendRequest::with(['requestedBy', 'records.votingOffice'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('trends.admin.index', compact('requests'));
    }

    /**
     * Afficher le formulaire de création (Admin)
     */
    public function create()
    {
        return view('trends.admin.create');
    }

    /**
     * Créer une nouvelle demande de tendances (Admin)
     */
    public function store(Request $request)
    {
        $request->validate([
            'target_date' => 'required|date|after_or_equal:today',
            'target_hour' => 'required',
            'description' => 'required|string|max:255'
        ]);

        $trendRequest = TrendRequest::create([
            'requested_by' => auth()->id(),
            'target_date' => $request->target_date,
            'target_hour' => $request->target_hour,
            'description' => $request->description,
            'status' => 'active'
        ]);

        // Envoyer notifications à tous les superviseurs de lieux de vote
        $this->sendNotificationsToSupervisors($trendRequest);

        return redirect()->route('trends.admin.index')
            ->with('success', 'Demande de tendances créée avec succès !');
    }

    /**
     * Afficher les détails d'une demande (Admin)
     */
    public function show(TrendRequest $trendRequest)
    {
        $trendRequest->load(['requestedBy', 'records.recordedBy', 'records.votingOffice.votingPlace']);
        
        return view('trends.admin.show', compact('trendRequest'));
    }

    /**
     * Terminer une demande (Admin)
     */
    public function complete(TrendRequest $trendRequest)
    {
        $trendRequest->update(['status' => 'completed']);
        
        return redirect()->back()
            ->with('success', 'Demande terminée avec succès !');
    }

    /**
     * Afficher l'historique complet d'une demande (Admin)
     */
    public function showHistory(TrendRequest $trendRequest)
    {
        // Récupérer tous les enregistrements avec leur historique
        $records = TrendRecord::where('request_id', $trendRequest->id)
            ->with([
                'votingOffice.votingPlace.commune.sousPrefecture.department.region',
                'recordedBy',
                'lastUpdatedBy',
                'history.modifiedBy'
            ])
            ->get();

        // Statistiques
        $totalOffices = $records->count();
        $totalVoters = $records->sum('voters_count');
        $uniqueModifiers = $records->pluck('recorded_by')->merge($records->pluck('last_updated_by'))->filter()->unique()->count();

        return view('trends.admin.history', compact('trendRequest', 'records', 'totalOffices', 'totalVoters', 'uniqueModifiers'));
    }

    /**
     * Afficher l'historique d'un enregistrement spécifique (Admin)
     */
    public function showRecordHistory(TrendRecord $trendRecord)
    {
        $trendRecord->load([
            'request',
            'votingOffice.votingPlace.commune.sousPrefecture.department.region',
            'recordedBy',
            'lastUpdatedBy',
            'history.modifiedBy'
        ]);

        return view('trends.admin.record-history', compact('trendRecord'));
    }

    // ===== SUPERVISOR METHODS =====

    /**
     * Dashboard superviseur - Afficher les notifications actives
     */
    public function supervisorDashboard()
    {
        $user = auth()->user();
        
        // Récupérer les notifications non lues
        $notifications = TrendNotification::with('request')
            ->where('user_id', $user->id)
            ->where('is_read', false)
            ->orderBy('sent_at', 'desc')
            ->get();

        // Récupérer TOUS les bureaux accessibles selon la hiérarchie
        $votingOffices = $user->getAccessibleVotingOfficesByHierarchy();
        
        // Récupérer l'historique des enregistrements (tous ceux de la zone, pas seulement du user)
        $votingOfficeIds = $votingOffices->pluck('id');
        $records = TrendRecord::with(['request', 'votingOffice.votingPlace', 'recordedBy', 'lastUpdatedBy'])
            ->whereIn('voting_office_id', $votingOfficeIds)
            ->orderBy('recorded_at', 'desc')
            ->limit(10)
            ->get();

        return view('trends.supervisor.dashboard', compact('notifications', 'votingOffices', 'records'));
    }

    /**
     * Afficher le formulaire d'enregistrement (Superviseur)
     */
    public function createRecord(TrendRequest $trendRequest)
    {
        $user = auth()->user();
        
        // Récupérer TOUS les bureaux accessibles selon la hiérarchie
        $votingOffices = $user->getAccessibleVotingOfficesByHierarchy();

        // Récupérer les enregistrements existants pour cette demande
        $existingRecords = TrendRecord::where('request_id', $trendRequest->id)
            ->whereIn('voting_office_id', $votingOffices->pluck('id'))
            ->with(['recordedBy', 'lastUpdatedBy'])
            ->get()
            ->keyBy('voting_office_id');

        // Informations du superviseur pour la traçabilité
        $supervisorInfo = $user->getSupervisorZoneInfo();

        return view('trends.supervisor.create-record', compact(
            'trendRequest', 
            'votingOffices', 
            'existingRecords',
            'supervisorInfo'
        ));
    }

    /**
     * Enregistrer les tendances (Superviseur) - AVEC VALIDATION HIÉRARCHIQUE
     */
    public function storeRecord(Request $request, TrendRequest $trendRequest)
    {
        $request->validate([
            'recorded_at' => 'required|date',
            'records' => 'nullable|array',
            'records.*.voting_office_id' => 'required|exists:voting_offices,id',
            'records.*.voters_count' => 'nullable|integer|min:0',
            'records.*.notes' => 'nullable|string'
        ]);

        $user = auth()->user();
        $recordedAt = Carbon::parse($request->recorded_at);
        
        // Obtenir les informations hiérarchiques du superviseur
        $supervisorInfo = $user->getSupervisorZoneInfo();
        
        $successCount = 0;
        $skippedCount = 0;
        $errors = [];

        // Les records sont déjà un tableau plat avec office_id comme clé
        $allRecords = $request->records ?? [];

        foreach ($allRecords as $recordData) {
            // Ignorer les enregistrements vides (pas de voters_count ET pas de notes)
            if (empty($recordData['voters_count']) && empty($recordData['notes'])) {
                $skippedCount++;
                continue;
            }
            
            // Si voters_count est vide mais notes existe, on met 0
            if (empty($recordData['voters_count']) && !empty($recordData['notes'])) {
                $recordData['voters_count'] = 0;
            }

            // Vérifier si un enregistrement existe déjà
            $existingRecord = TrendRecord::where('request_id', $trendRequest->id)
                ->where('voting_office_id', $recordData['voting_office_id'])
                ->first();

            if ($existingRecord) {
                // VALIDATION HIÉRARCHIQUE : Vérifier si l'utilisateur peut modifier
                if (!$user->canModifyTrendRecord($existingRecord)) {
                    $higherRoleName = $existingRecord->last_updater_role_name ?? $existingRecord->recorder_role_name;
                    $errors[] = "Bureau #{$recordData['voting_office_id']}: Déjà renseigné par un {$higherRoleName}. Vous ne pouvez pas le modifier.";
                    continue;
                }

                // Validation de cohérence temporelle
                $validation = TrendRecord::validateVotersCount(
                    $recordData['voting_office_id'],
                    $recordedAt,
                    $recordData['voters_count']
                );

                if (!$validation['valid']) {
                    $errors[] = "Bureau #{$recordData['voting_office_id']}: " . $validation['message'];
                    continue;
                }

                // Sauvegarder dans l'historique AVANT modification
                TrendRecordHistory::create([
                    'trend_record_id' => $existingRecord->id,
                    'trend_request_id' => $trendRequest->id,
                    'voting_office_id' => $existingRecord->voting_office_id,
                    'modified_by' => $user->id,
                    'modifier_role' => $supervisorInfo['role'],
                    'modifier_zone_id' => $supervisorInfo['zone_id'],
                    'modifier_zone_type' => $supervisorInfo['zone_type'],
                    'hierarchy_level' => $supervisorInfo['hierarchy_level'],
                    'recorded_at' => $recordedAt,
                    'voters_count' => $recordData['voters_count'],
                    'notes' => $recordData['notes'] ?? null,
                    'action_type' => 'updated',
                    'previous_voters_count' => $existingRecord->voters_count,
                    'previous_notes' => $existingRecord->notes
                ]);

                // Mettre à jour l'enregistrement
                $existingRecord->update([
                    'recorded_at' => $recordedAt,
                    'voters_count' => $recordData['voters_count'],
                    'notes' => $recordData['notes'] ?? null,
                    'last_updated_at' => now(),
                    'last_updated_by' => $user->id,
                    'last_updater_role' => $supervisorInfo['role'],
                    'last_updater_hierarchy_level' => $supervisorInfo['hierarchy_level']
                ]);

                $successCount++;
            } else {
                // Nouvelle création
                $validation = TrendRecord::validateVotersCount(
                    $recordData['voting_office_id'],
                    $recordedAt,
                    $recordData['voters_count']
                );

                if (!$validation['valid']) {
                    $errors[] = "Bureau #{$recordData['voting_office_id']}: " . $validation['message'];
                    continue;
                }

                $newRecord = TrendRecord::create([
                    'request_id' => $trendRequest->id,
                    'recorded_by' => $user->id,
                    'voting_office_id' => $recordData['voting_office_id'],
                    'recorded_at' => $recordedAt,
                    'voters_count' => $recordData['voters_count'],
                    'notes' => $recordData['notes'] ?? null,
                    'recorder_role' => $supervisorInfo['role'],
                    'recorder_zone_id' => $supervisorInfo['zone_id'],
                    'recorder_zone_type' => $supervisorInfo['zone_type'],
                    'hierarchy_level' => $supervisorInfo['hierarchy_level']
                ]);

                // Créer l'entrée d'historique pour la création
                TrendRecordHistory::create([
                    'trend_record_id' => $newRecord->id,
                    'trend_request_id' => $trendRequest->id,
                    'voting_office_id' => $recordData['voting_office_id'],
                    'modified_by' => $user->id,
                    'modifier_role' => $supervisorInfo['role'],
                    'modifier_zone_id' => $supervisorInfo['zone_id'],
                    'modifier_zone_type' => $supervisorInfo['zone_type'],
                    'hierarchy_level' => $supervisorInfo['hierarchy_level'],
                    'recorded_at' => $recordedAt,
                    'voters_count' => $recordData['voters_count'],
                    'notes' => $recordData['notes'] ?? null,
                    'action_type' => 'created'
                ]);

                $successCount++;
            }
        }

        // Marquer la notification comme lue
        $notification = TrendNotification::where('request_id', $trendRequest->id)
            ->where('user_id', $user->id)
            ->first();
        
        if ($notification) {
            $notification->markAsRead();
        }

        // Construire le message de retour
        $message = '';
        
        if ($successCount > 0) {
            $message = "{$successCount} tendance(s) enregistrée(s) avec succès.";
        }
        
        if ($skippedCount > 0) {
            $message .= " {$skippedCount} bureau(x) ignoré(s) (non renseigné).";
        }
        
        if (!empty($errors)) {
            $message .= " " . count($errors) . " erreur(s) : " . implode(' | ', $errors);
        }

        // Déterminer le type de message
        if ($successCount === 0 && !empty($errors)) {
            return redirect()->route('trends.supervisor.dashboard')
                ->with('error', $message);
        } elseif (!empty($errors)) {
            return redirect()->route('trends.supervisor.dashboard')
                ->with('warning', $message);
        } elseif ($successCount === 0 && $skippedCount > 0) {
            return redirect()->route('trends.supervisor.dashboard')
                ->with('info', 'Aucune tendance enregistrée. Les autres superviseurs de la hiérarchie peuvent renseigner les bureaux laissés vides.');
        } else {
            return redirect()->route('trends.supervisor.dashboard')
                ->with('success', $message);
        }
    }

    /**
     * Historique des enregistrements (Superviseur)
     */
    public function history()
    {
        $user = auth()->user();
        
        $records = TrendRecord::with(['request', 'votingOffice.votingPlace'])
            ->where('recorded_by', $user->id)
            ->orderBy('recorded_at', 'desc')
            ->paginate(15);

        return view('trends.supervisor.history', compact('records'));
    }

    // ===== API METHODS =====

    /**
     * API pour récupérer les notifications non lues (temps réel)
     */
    public function getUnreadNotifications()
    {
        $user = auth()->user();
        
        $notifications = TrendNotification::with('request')
            ->where('user_id', $user->id)
            ->where('is_read', false)
            ->orderBy('sent_at', 'desc')
            ->get();

        // Filtrer les notifications qui doivent être affichées maintenant
        $activeNotifications = $notifications->filter(function($notification) {
            return $this->shouldShowNotification($notification);
        });

        return response()->json([
            'notifications' => $activeNotifications->map(function($notification) {
                $targetDateTime = Carbon::parse($notification->request->target_date . ' ' . $notification->request->target_hour);
                $now = Carbon::now();
                $minutesLeft = $now->diffInMinutes($targetDateTime, false);
                
                return [
                    'id' => $notification->id,
                    'request_id' => $notification->request_id,
                    'title' => $notification->title,
                    'message' => $notification->message,
                    'sent_at' => $notification->sent_at->format('d/m/Y H:i'),
                    'target_time' => $targetDateTime->format('H:i'),
                    'minutes_left' => max(0, $minutesLeft),
                    'is_urgent' => $minutesLeft <= 5
                ];
            })
        ]);
    }

    // ===== PRIVATE METHODS =====

    /**
     * Envoyer notifications à TOUS les superviseurs (tous niveaux hiérarchiques)
     */
    private function sendNotificationsToSupervisors(TrendRequest $trendRequest)
    {
        // Liste de tous les rôles de superviseurs
        $supervisorRoles = [
            'region_supervisor',
            'department_supervisor',
            'sous_prefecture_supervisor',
            'commune_supervisor',
            'voting_place_supervisor',
            'voting_office_supervisor'
        ];

        // Récupérer tous les superviseurs (tous niveaux)
        $supervisors = User::whereHas('roles', function($query) use ($supervisorRoles) {
            $query->whereIn('name', $supervisorRoles)
                  ->where('user_roles.is_active', true);
        })->get();

        foreach ($supervisors as $supervisor) {
            // Personnaliser le message selon le rôle
            $roleNames = [
                'region_supervisor' => 'Superviseur Régional',
                'department_supervisor' => 'Superviseur Départemental',
                'sous_prefecture_supervisor' => 'Superviseur de Sous-Préfecture',
                'commune_supervisor' => 'Superviseur Communal',
                'voting_place_supervisor' => 'Superviseur de Lieu de Vote',
                'voting_office_supervisor' => 'Superviseur de Bureau de Vote',
            ];

            $primaryRole = $supervisor->getPrimaryRole();
            $roleName = $roleNames[$primaryRole] ?? 'Superviseur';

            TrendNotification::create([
                'request_id' => $trendRequest->id,
                'user_id' => $supervisor->id,
                'title' => "📊 Nouvelle demande de tendances - {$roleName}",
                'message' => "Demande de tendances pour le {$trendRequest->target_date->format('d/m/Y')} à {$trendRequest->target_hour->format('H:i')}: {$trendRequest->description}. Vous pouvez renseigner les tendances des bureaux de vote de votre zone.",
                'sent_at' => now()
            ]);
        }
    }

    /**
     * Vérifier si une notification doit être affichée (5 min avant l'heure)
     */
    public function shouldShowNotification($notification)
    {
        $targetDateTime = Carbon::parse($notification->request->target_date . ' ' . $notification->request->target_hour);
        $now = Carbon::now();
        
        // Calculer le moment où le modal doit apparaître (5 minutes avant)
        $showTime = $targetDateTime->subMinutes(5);
        
        // Le modal doit s'afficher si :
        // 1. On est dans les 5 minutes avant l'heure demandée
        // 2. On n'a pas encore dépassé l'heure demandée
        // 3. La notification n'est pas encore lue
        return $now->gte($showTime) && 
               $now->lte($targetDateTime) && 
               !$notification->is_read;
    }

    /**
     * Afficher les analytics des tendances pour l'admin
     */
    public function analytics()
    {
        // Statistiques générales
        $totalRequests = TrendRequest::count();
        $totalRecords = TrendRecord::count();
        $totalVoters = TrendRecord::sum('voters_count');
        
        // Calculer le taux de réponse (approximatif)
        $totalVotingOffices = \App\Models\VotingOffice::count();
        $responseRate = $totalVotingOffices > 0 ? round(($totalRecords / ($totalRequests * $totalVotingOffices)) * 100, 1) : 0;
        
        // Données pour les graphiques
        $hourlyData = $this->getHourlyTrendsData();
        $dailyData = $this->getDailyTrendsData();
        $regionalData = $this->getRegionalTrendsData();
        $hierarchyData = $this->getHierarchyTrendsData();
        
        // Derniers enregistrements
        $recentRecords = TrendRecord::with([
            'votingOffice.votingPlace.commune.sousPrefecture.department.region',
            'recordedBy'
        ])
        ->orderBy('recorded_at', 'desc')
        ->limit(20)
        ->get();
        
        return view('trends.admin.analytics', compact(
            'totalRequests',
            'totalRecords', 
            'totalVoters',
            'responseRate',
            'hourlyData',
            'dailyData',
            'regionalData',
            'hierarchyData',
            'recentRecords'
        ));
    }
    
    /**
     * Récupérer les données d'évolution par heure
     */
    private function getHourlyTrendsData()
    {
        $records = TrendRecord::selectRaw('HOUR(recorded_at) as hour, AVG(voters_count) as avg_voters')
            ->where('recorded_at', '>=', now()->subDays(7))
            ->groupBy('hour')
            ->orderBy('hour')
            ->get();
        
        $labels = [];
        $data = [];
        
        for ($i = 0; $i < 24; $i++) {
            $labels[] = sprintf('%02d:00', $i);
            $record = $records->firstWhere('hour', $i);
            $data[] = $record ? round($record->avg_voters) : 0;
        }
        
        return [
            'labels' => $labels,
            'data' => $data
        ];
    }
    
    /**
     * Récupérer les données d'évolution par jour
     */
    private function getDailyTrendsData()
    {
        $records = TrendRecord::selectRaw('DATE(recorded_at) as date, SUM(voters_count) as total_voters')
            ->where('recorded_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();
        
        $labels = [];
        $data = [];
        
        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $labels[] = now()->subDays($i)->format('d/m');
            $record = $records->firstWhere('date', $date);
            $data[] = $record ? $record->total_voters : 0;
        }
        
        return [
            'labels' => $labels,
            'data' => $data
        ];
    }
    
    /**
     * Récupérer les données par région
     */
    private function getRegionalTrendsData()
    {
        $records = TrendRecord::with('votingOffice.votingPlace.commune.sousPrefecture.department.region')
            ->get()
            ->groupBy(function($record) {
                return $record->votingOffice->votingPlace->commune->sousPrefecture->department->region->name;
            })
            ->map(function($group) {
                return $group->sum('voters_count');
            })
            ->sortDesc();
        
        return [
            'labels' => $records->keys()->toArray(),
            'data' => $records->values()->toArray()
        ];
    }
    
    /**
     * Récupérer les données par niveau hiérarchique
     */
    private function getHierarchyTrendsData()
    {
        $records = TrendRecord::selectRaw('recorder_role, COUNT(*) as count')
            ->groupBy('recorder_role')
            ->get();
        
        $roleNames = [
            'region_supervisor' => 'Régional',
            'department_supervisor' => 'Départemental', 
            'sous_prefecture_supervisor' => 'Sous-Préfecture',
            'commune_supervisor' => 'Communal',
            'voting_place_supervisor' => 'Lieu de Vote',
            'voting_office_supervisor' => 'Bureau de Vote'
        ];
        
        $labels = [];
        $data = [];
        
        foreach ($roleNames as $role => $name) {
            $labels[] = $name;
            $record = $records->firstWhere('recorder_role', $role);
            $data[] = $record ? $record->count : 0;
        }
        
        return [
            'labels' => $labels,
            'data' => $data
        ];
    }

    /**
     * Générer un rapport complet des tendances
     */
    public function generateReport(Request $request)
    {
        // Statistiques générales
        $totalRequests = TrendRequest::count();
        $totalRecords = TrendRecord::count();
        $totalVoters = TrendRecord::sum('voters_count');
        
        // Calculer le taux de réponse
        $totalVotingOffices = \App\Models\VotingOffice::count();
        $responseRate = $totalVotingOffices > 0 ? round(($totalRecords / ($totalRequests * $totalVotingOffices)) * 100, 1) : 0;
        
        // Statistiques par région
        $regionalStats = TrendRecord::with('votingOffice.votingPlace.commune.sousPrefecture.department.region')
            ->get()
            ->groupBy(function($record) {
                return $record->votingOffice->votingPlace->commune->sousPrefecture->department->region->name;
            })
            ->map(function($group) {
                return [
                    'total_voters' => $group->sum('voters_count'),
                    'total_records' => $group->count(),
                    'avg_voters' => round($group->avg('voters_count'), 1)
                ];
            });
        
        // Statistiques par niveau hiérarchique
        $hierarchyStats = TrendRecord::selectRaw('recorder_role, COUNT(*) as count, AVG(voters_count) as avg_voters, SUM(voters_count) as total_voters')
            ->groupBy('recorder_role')
            ->get()
            ->keyBy('recorder_role');
        
        // Top 10 des bureaux de vote les plus actifs
        $topVotingOffices = TrendRecord::with('votingOffice.votingPlace.commune.sousPrefecture.department.region')
            ->selectRaw('voting_office_id, COUNT(*) as record_count, SUM(voters_count) as total_voters, AVG(voters_count) as avg_voters')
            ->groupBy('voting_office_id')
            ->orderBy('record_count', 'desc')
            ->limit(10)
            ->get();
        
        $reportData = [
            'generated_at' => now()->format('d/m/Y H:i:s'),
            'total_requests' => $totalRequests,
            'total_records' => $totalRecords,
            'total_voters' => $totalVoters,
            'response_rate' => $responseRate,
            'regional_stats' => $regionalStats,
            'hierarchy_stats' => $hierarchyStats,
            'top_voting_offices' => $topVotingOffices,
            'recommendations' => $this->generateRecommendations($regionalStats, $hierarchyStats)
        ];
        
        return view('trends.admin.report', compact('reportData'));
    }
    
    /**
     * Générer des recommandations basées sur les données
     */
    private function generateRecommendations($regionalStats, $hierarchyStats)
    {
        $recommendations = [];
        
        // Recommandations basées sur les régions
        if ($regionalStats->count() > 0) {
            $recommendations[] = "Analyser les facteurs de succès dans les régions performantes.";
            $recommendations[] = "Identifier les régions nécessitant un soutien supplémentaire.";
        }
        
        // Recommandations basées sur les niveaux hiérarchiques
        $communeSupervisorCount = $hierarchyStats->get('commune_supervisor', (object)['count' => 0])->count;
        $votingPlaceSupervisorCount = $hierarchyStats->get('voting_place_supervisor', (object)['count' => 0])->count;
        
        if ($communeSupervisorCount > $votingPlaceSupervisorCount) {
            $recommendations[] = "Les superviseurs communaux sont plus actifs que les superviseurs de lieu de vote. Considérer une redistribution des responsabilités.";
        }
        
        $recommendations[] = "Surveiller les heures de pointe d'affluence pour optimiser la répartition des ressources.";
        $recommendations[] = "Analyser les tendances quotidiennes pour anticiper les pics de participation.";
        
        return $recommendations;
    } 
}