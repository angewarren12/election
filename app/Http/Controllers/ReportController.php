<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Election;
use App\Models\Report;
use App\Services\ReportGenerator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ReportController extends Controller
{
    protected $reportGenerator;

    public function __construct(ReportGenerator $reportGenerator)
    {
        $this->reportGenerator = $reportGenerator;
    }

    /**
     * Page principale de génération de rapports
     */
    public function index(Election $election)
    {
        $user = auth()->user();
        
        // Charger l'élection avec ses relations
        $election->load(['electionType', 'candidates']);
        
        // Récupérer l'historique des rapports pour cette élection
        $reports = Report::forElection($election->id)
            ->forUser($user->id)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Données pour les filtres
        $regions = \App\Models\Region::with('departments.communes')->get();
        $candidates = $election->candidates;

        return view('reports.index', compact('election', 'reports', 'regions', 'candidates'));
    }

    /**
     * Générer un rapport
     */
    public function generate(Election $election, Request $request)
    {
        $user = auth()->user();
        
        // Validation des données
        $validator = Validator::make($request->all(), [
            'type' => 'required|in:synthesis,detailed,geographic,comparative,participation,anomalies,executive',
            'format' => 'required|in:pdf,excel,csv,word',
            'filters' => 'nullable|array',
            'filters.region_id' => 'nullable|array',
            'filters.region_id.*' => 'exists:regions,id',
            'filters.department_id' => 'nullable|array',
            'filters.department_id.*' => 'exists:departments,id',
            'filters.commune_id' => 'nullable|array',
            'filters.commune_id.*' => 'exists:communes,id',
            'filters.candidate_id' => 'nullable|array',
            'filters.candidate_id.*' => 'exists:candidates,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Créer l'enregistrement du rapport
            $report = Report::create([
                'election_id' => $election->id,
                'user_id' => $user->id,
                'type' => $request->type,
                'format' => $request->format,
                'filters' => $request->filters ?? [],
                'file_path' => '', // Sera rempli après génération
                'status' => 'pending',
            ]);

            // Générer le fichier
            $filePath = $this->reportGenerator->generate($election, $request->type, $request->format, $request->filters ?? [], $report->id);

            // Mettre à jour le rapport avec le chemin du fichier
            $report->update([
                'file_path' => $filePath,
                'file_size' => Storage::size($filePath),
                'status' => 'completed',
                'generated_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Rapport généré avec succès !',
                'report' => $report,
                'download_url' => $report->getDownloadUrl(),
            ]);

        } catch (\Exception $e) {
            // Marquer le rapport comme échoué
            if (isset($report)) {
                $report->update(['status' => 'failed']);
            }

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la génération du rapport: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Télécharger un rapport
     */
    public function download(Report $report)
    {
        $user = auth()->user();
        
        // Vérifier que l'utilisateur peut télécharger ce rapport
        if ($report->user_id !== $user->id) {
            abort(403, 'Vous n\'êtes pas autorisé à télécharger ce rapport.');
        }

        // Vérifier que le fichier existe
        if (!$report->isReady()) {
            abort(404, 'Le rapport n\'est pas disponible.');
        }

        // Générer le nom de fichier
        $fileName = sprintf(
            'rapport_%s_%s_%s.%s',
            $report->type,
            Str::slug($report->election->name, '_'),
            now()->format('Y-m-d_H-i-s'),
            $report->format
        );

        return Storage::download($report->file_path, $fileName);
    }

    /**
     * Supprimer un rapport
     */
    public function destroy(Report $report)
    {
        $user = auth()->user();
        
        // Vérifier que l'utilisateur peut supprimer ce rapport
        if ($report->user_id !== $user->id) {
            abort(403, 'Vous n\'êtes pas autorisé à supprimer ce rapport.');
        }

        try {
            // Supprimer le fichier
            if (Storage::exists($report->file_path)) {
                Storage::delete($report->file_path);
            }

            // Supprimer l'enregistrement
            $report->delete();

            return response()->json([
                'success' => true,
                'message' => 'Rapport supprimé avec succès !'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtenir l'historique des rapports (API)
     */
    public function history(Election $election)
    {
        $user = auth()->user();
        
        $reports = Report::forElection($election->id)
            ->forUser($user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return response()->json($reports);
    }

    /**
     * Obtenir les données pour les filtres (API)
     */
    public function getFilterData(Election $election)
    {
        $regions = \App\Models\Region::with(['departments.communes.votingPlaces' => function($query) use ($election) {
            $query->where('election_id', $election->id);
        }])->get();

        $candidates = $election->candidates;

        $votingPlaces = \App\Models\VotingPlace::where('election_id', $election->id)
            ->with(['commune', 'sousPrefecture'])
            ->get();

        $votingOffices = \App\Models\VotingOffice::whereHas('votingPlace', function($query) use ($election) {
            $query->where('election_id', $election->id);
        })->with('votingPlace')->get();

        return response()->json([
            'regions' => $regions,
            'candidates' => $candidates,
            'voting_places' => $votingPlaces,
            'voting_offices' => $votingOffices,
        ]);
    }
}