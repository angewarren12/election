@extends('layouts.dashboard-v2')

@section('title', 'Détails de la demande')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-blue-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- En-tête -->
        <div class="mb-8">
            <div class="metro-card">
                <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-6 rounded-t-xl">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                        <div class="flex items-center mb-4 lg:mb-0">
                            <div class="w-16 h-16 bg-white bg-opacity-20 rounded-2xl flex items-center justify-center mr-4">
                                <i class="fas fa-chart-line text-white text-2xl"></i>
                            </div>
                            <div>
                                <h1 class="text-3xl font-bold text-white mb-2">Détails de la Demande</h1>
                                <p class="text-blue-100">{{ $trendRequest->description }}</p>
                            </div>
                        </div>
                        <div class="flex flex-wrap gap-3">
                            <a href="{{ route('trends.admin.index') }}" 
                               class="px-4 py-2 bg-white bg-opacity-20 hover:bg-opacity-30 text-white rounded-xl font-medium transition-all duration-200 flex items-center">
                                <i class="fas fa-arrow-left mr-2"></i>Retour
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Informations principales -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="metro-card p-6">
                <p class="text-sm text-gray-600 mb-2">Date cible</p>
                <p class="text-2xl font-bold text-gray-900">{{ $trendRequest->target_date->format('d/m/Y') }}</p>
                <p class="text-sm text-blue-600 mt-1">{{ $trendRequest->target_hour->format('H:i') }}</p>
            </div>

            <div class="metro-card p-6">
                <p class="text-sm text-gray-600 mb-2">Demandé par</p>
                <p class="text-lg font-bold text-gray-900">{{ $trendRequest->requestedBy->name }}</p>
                <p class="text-xs text-gray-500 mt-1">{{ $trendRequest->created_at->format('d/m/Y H:i') }}</p>
            </div>

            <div class="metro-card p-6">
                <p class="text-sm text-gray-600 mb-2">Enregistrements</p>
                <p class="text-2xl font-bold text-green-600">{{ $trendRequest->total_records }}</p>
                <p class="text-xs text-gray-500 mt-1">bureaux renseignés</p>
            </div>

            <div class="metro-card p-6">
                <p class="text-sm text-gray-600 mb-2">Total votants</p>
                <p class="text-2xl font-bold text-blue-600">{{ number_format($trendRequest->total_voters) }}</p>
                <p class="text-xs text-gray-500 mt-1">votants cumulés</p>
            </div>
        </div>

        <!-- Liste des enregistrements -->
        <div class="metro-card overflow-hidden">
            <div class="bg-gradient-to-r from-purple-50 to-pink-50 px-6 py-4 border-b border-gray-200">
                <h3 class="text-xl font-bold text-gray-900 flex items-center">
                    <i class="fas fa-list text-purple-600 mr-3"></i>
                    Enregistrements ({{ $trendRequest->records->count() }})
                </h3>
            </div>

            <div class="overflow-x-auto">
                @if($trendRequest->records->count() > 0)
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Bureau</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Lieu de vote</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Votants</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Enregistré par</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Date/Heure</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @foreach($trendRequest->records as $record)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <p class="font-semibold text-gray-900">{{ $record->votingOffice->name }}</p>
                                <p class="text-xs text-gray-500">{{ $record->votingOffice->code ?? 'N/A' }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm text-gray-900">{{ $record->votingOffice->votingPlace->name }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-2xl font-bold text-blue-600">{{ $record->voters_count }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-semibold text-gray-900">{{ $record->recordedBy->name }}</p>
                                <p class="text-xs text-gray-600">{{ $record->recorder_role_name ?? 'N/A' }}</p>
                                @if($record->last_updated_at)
                                <p class="text-xs text-yellow-600 mt-1">
                                    <i class="fas fa-edit mr-1"></i>
                                    Modifié par {{ $record->lastUpdatedBy->name }}
                                </p>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm text-gray-900">{{ $record->recorded_at->format('d/m/Y') }}</p>
                                <p class="text-xs text-gray-500">{{ $record->recorded_at->format('H:i') }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <button onclick="showRecordHistory({{ $record->id }})" 
                                        class="inline-flex items-center px-3 py-1.5 bg-blue-100 text-blue-800 hover:bg-blue-200 rounded-lg text-xs font-medium transition-colors duration-200">
                                    <i class="fas fa-history mr-1"></i>Historique
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                <div class="p-12 text-center">
                    <i class="fas fa-inbox text-gray-400 text-4xl mb-4"></i>
                    <p class="text-gray-600">Aucun enregistrement pour cette demande</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal pour l'historique d'un enregistrement -->
<div id="recordHistoryModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-4xl shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <!-- En-tête du modal -->
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-4 rounded-t-lg">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center mr-4">
                            <i class="fas fa-history text-white text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-white" id="modalTitle">Historique de l'Enregistrement</h3>
                            <p class="text-blue-100 text-sm" id="modalSubtitle">Chargement...</p>
                        </div>
                    </div>
                    <button onclick="closeRecordHistory()" class="text-white hover:text-gray-200 text-2xl">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>

            <!-- Contenu du modal -->
            <div class="p-6">
                <!-- État actuel -->
                <div class="mb-6">
                    <h4 class="text-lg font-semibold text-gray-900 mb-3 flex items-center">
                        <i class="fas fa-info-circle text-blue-600 mr-2"></i>
                        État Actuel
                    </h4>
                    <div id="currentState" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <!-- Contenu chargé dynamiquement -->
                    </div>
                </div>

                <!-- Historique -->
                <div>
                    <h4 class="text-lg font-semibold text-gray-900 mb-3 flex items-center">
                        <i class="fas fa-history text-purple-600 mr-2"></i>
                        Historique des Modifications
                    </h4>
                    <div id="historyContent">
                        <!-- Contenu chargé dynamiquement -->
                    </div>
                </div>
            </div>

            <!-- Footer du modal -->
            <div class="px-6 py-4 bg-gray-50 rounded-b-lg flex justify-end">
                <button onclick="closeRecordHistory()" 
                        class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors duration-200">
                    Fermer
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function showRecordHistory(recordId) {
    // Afficher le modal
    document.getElementById('recordHistoryModal').classList.remove('hidden');
    
    // Afficher un indicateur de chargement
    document.getElementById('currentState').innerHTML = '<div class="col-span-full text-center py-4"><i class="fas fa-spinner fa-spin text-blue-600 text-2xl"></i><p class="mt-2 text-gray-600">Chargement...</p></div>';
    document.getElementById('historyContent').innerHTML = '<div class="text-center py-4"><i class="fas fa-spinner fa-spin text-blue-600 text-2xl"></i><p class="mt-2 text-gray-600">Chargement...</p></div>';
    
    // Charger les données via AJAX
    fetch(`/trends/record/${recordId}/history`)
        .then(response => response.text())
        .then(html => {
            // Extraire les données du HTML retourné
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            
            // Mettre à jour le titre
            const titleElement = doc.querySelector('h1');
            if (titleElement) {
                document.getElementById('modalTitle').textContent = titleElement.textContent.replace('Historique de l\'Enregistrement - ', '');
            }
            
            // Mettre à jour l'état actuel
            const currentStateElement = doc.querySelector('.metro-card.p-6.mb-8 .grid');
            if (currentStateElement) {
                document.getElementById('currentState').innerHTML = currentStateElement.innerHTML;
            }
            
            // Mettre à jour l'historique
            const historyElement = doc.querySelector('.metro-card.overflow-hidden .p-6');
            if (historyElement) {
                document.getElementById('historyContent').innerHTML = historyElement.innerHTML;
            }
        })
        .catch(error => {
            console.error('Erreur lors du chargement:', error);
            document.getElementById('currentState').innerHTML = '<div class="col-span-full text-center py-4 text-red-600"><i class="fas fa-exclamation-triangle mr-2"></i>Erreur lors du chargement</div>';
            document.getElementById('historyContent').innerHTML = '<div class="text-center py-4 text-red-600"><i class="fas fa-exclamation-triangle mr-2"></i>Erreur lors du chargement</div>';
        });
}

function closeRecordHistory() {
    document.getElementById('recordHistoryModal').classList.add('hidden');
}

// Fermer le modal en cliquant à l'extérieur
document.getElementById('recordHistoryModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeRecordHistory();
    }
});
</script>
@endpush

@endsection
