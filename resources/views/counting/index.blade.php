@extends('layouts.dashboard-v2')

@section('title', 'Comptage des Votants - Election CI')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-blue-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- En-tête -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 flex items-center">
                        <i class="fas fa-calculator text-blue-600 mr-3"></i>
                        Comptage des Votants
                    </h1>
                    <p class="text-gray-600 mt-2">Comptez les votants en temps réel pour chaque bureau de vote</p>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('dashboard.v2') }}" 
                       class="px-4 py-2 bg-white bg-opacity-20 hover:bg-opacity-30 text-gray-700 rounded-xl font-medium transition-all duration-200 flex items-center">
                        <i class="fas fa-arrow-left mr-2"></i>Retour au Dashboard
                    </a>
                    <a href="{{ route('counting.history') }}" 
                       class="px-4 py-2 bg-white bg-opacity-20 hover:bg-opacity-30 text-gray-700 rounded-xl font-medium transition-all duration-200 flex items-center">
                        <i class="fas fa-history mr-2"></i>Historique
                    </a>
                </div>
            </div>
        </div>

        <!-- Statistiques du superviseur -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total Aujourd'hui</p>
                        <p class="text-2xl font-bold text-blue-600" id="totalToday">0</p>
                    </div>
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-calendar-day text-blue-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Cette Heure</p>
                        <p class="text-2xl font-bold text-green-600" id="totalCurrentHour">0</p>
                    </div>
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-clock text-green-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Bureaux Actifs</p>
                        <p class="text-2xl font-bold text-purple-600" id="activeOffices">0</p>
                    </div>
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-building text-purple-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Dernière Activité</p>
                        <p class="text-sm font-bold text-gray-600" id="lastActivity">--:--</p>
                    </div>
                    <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-user-clock text-yellow-600"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Session de comptage -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 mb-8">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-play-circle text-green-600 mr-2"></i>
                    Session de Comptage
                </h2>
                <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-medium">
                    {{ $countSession->session_name }}
                </span>
            </div>
            <p class="text-gray-600">
                Session démarrée le {{ $countSession->start_time->format('d/m/Y à H:i') }}
                <span class="text-sm text-gray-500">(Durée: {{ $countSession->duration }} minutes)</span>
            </p>
        </div>

        <!-- Liste des lieux de vote -->
        <div class="space-y-6">
            @forelse($votingPlaces as $votingPlace)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <!-- En-tête du lieu de vote -->
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                <i class="fas fa-building text-blue-600 mr-2"></i>
                                {{ $votingPlace->name }}
                            </h3>
                            <p class="text-sm text-gray-600">
                                {{ $votingPlace->commune->name }} - {{ $votingPlace->commune->sousPrefecture->department->region->name }}
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-gray-600">Total Lieu</p>
                            <p class="text-xl font-bold text-blue-600" id="placeTotal_{{ $votingPlace->id }}">0</p>
                        </div>
                    </div>
                </div>

                <!-- Liste des bureaux de vote -->
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @forelse($votingPlace->votingOffices as $office)
                        <div class="bg-gray-50 rounded-lg p-4 border border-gray-200 hover:shadow-md transition-shadow duration-200">
                            <div class="flex items-center justify-between mb-3">
                                <h4 class="font-medium text-gray-900">{{ $office->name }}</h4>
                                <span class="text-xs text-gray-500">Bureau</span>
                            </div>
                            
                            <!-- Compteur -->
                            <div class="text-center mb-3">
                                <div class="text-3xl font-bold text-blue-600 mb-1" id="officeTotal_{{ $office->id }}">
                                    {{ $office->today_count ?? 0 }}
                                </div>
                                <p class="text-xs text-gray-500">Total aujourd'hui</p>
                            </div>

                            <!-- Bouton compteur -->
                            <button onclick="incrementCount({{ $office->id }})" 
                                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition-colors duration-200 flex items-center justify-center">
                                <i class="fas fa-plus mr-2"></i>
                                +1 Votant
                            </button>

                            <!-- Dernière activité -->
                            <div class="mt-2 text-center">
                                <p class="text-xs text-gray-500" id="lastCount_{{ $office->id }}">
                                    Dernière activité: --
                                </p>
                            </div>
                        </div>
                        @empty
                        <div class="col-span-full text-center py-8 text-gray-500">
                            <i class="fas fa-building text-4xl mb-3"></i>
                            <p>Aucun bureau de vote trouvé pour ce lieu.</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
            @empty
            <div class="bg-white rounded-xl shadow-sm p-8 border border-gray-100 text-center">
                <i class="fas fa-building text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Aucun lieu de vote assigné</h3>
                <p class="text-gray-600">Vous n'avez aucun lieu de vote assigné pour cette élection.</p>
            </div>
            @endforelse
        </div>

    </div>
</div>

@push('scripts')
<script>
(function() {
    let updateInterval;

    // Fonction pour incrémenter le compteur
    window.incrementCount = function(officeId) {
        // Animation du bouton
        const button = event.target;
        button.classList.add('bg-blue-800');
        button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Comptage...';
        button.disabled = true;

        // Appel AJAX
        fetch(`/counting/increment/${officeId}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Mettre à jour l'affichage
                document.getElementById(`officeTotal_${officeId}`).textContent = data.total_today;
                document.getElementById(`lastCount_${officeId}`).textContent = 
                    `Dernière activité: ${data.last_count_time}`;
                
                // Mettre à jour les statistiques globales
                updateGlobalStats();
                
                // Animation de succès
                button.classList.remove('bg-blue-800');
                button.classList.add('bg-green-600');
                button.innerHTML = '<i class="fas fa-check mr-2"></i>Compté!';
                
                setTimeout(() => {
                    button.classList.remove('bg-green-600');
                    button.innerHTML = '<i class="fas fa-plus mr-2"></i>+1 Votant';
                    button.disabled = false;
                }, 1000);
            } else {
                alert('Erreur lors du comptage: ' + (data.error || 'Erreur inconnue'));
                button.classList.remove('bg-blue-800');
                button.innerHTML = '<i class="fas fa-plus mr-2"></i>+1 Votant';
                button.disabled = false;
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Erreur de connexion');
            button.classList.remove('bg-blue-800');
            button.innerHTML = '<i class="fas fa-plus mr-2"></i>+1 Votant';
            button.disabled = false;
        });
    };

    // Fonction pour mettre à jour les statistiques globales
    function updateGlobalStats() {
        fetch('/counting/supervisor-stats')
        .then(response => response.json())
        .then(data => {
            document.getElementById('totalToday').textContent = data.total_today;
            document.getElementById('totalCurrentHour').textContent = data.total_current_hour;
            document.getElementById('activeOffices').textContent = data.offices_counted_today;
            
            if (data.last_activity) {
                const lastActivity = new Date(data.last_activity);
                document.getElementById('lastActivity').textContent = 
                    lastActivity.toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' });
            }
        })
        .catch(error => console.error('Erreur lors de la mise à jour des stats:', error));
    }

    // Mettre à jour les statistiques toutes les 30 secondes
    function startStatsUpdate() {
        updateGlobalStats();
        updateInterval = setInterval(updateGlobalStats, 30000);
    }

    // Démarrer la mise à jour automatique
    startStatsUpdate();

    // Nettoyer l'intervalle quand la page se ferme
    window.addEventListener('beforeunload', function() {
        if (updateInterval) {
            clearInterval(updateInterval);
        }
    });

})();
</script>
@endpush
@endsection
