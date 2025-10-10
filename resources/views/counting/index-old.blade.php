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
                                @if($votingPlace->commune)
                                    {{ $votingPlace->commune->name }} - {{ $votingPlace->commune->department->region->name }}
                                @elseif($votingPlace->sousPrefecture)
                                    {{ $votingPlace->sousPrefecture->name }} - {{ $votingPlace->sousPrefecture->department->region->name }}
                                @endif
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
                        <div class="bg-gradient-to-br from-white to-gray-50 rounded-xl p-6 border border-gray-200 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                            <!-- En-tête du bureau -->
                            <div class="flex items-center justify-between mb-4">
                                <h4 class="font-semibold text-gray-900 text-lg">{{ $office->name }}</h4>
                                <button onclick="showOfficeHistory({{ $office->id }})" 
                                        class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center">
                                    <i class="fas fa-history mr-1"></i>Historique
                                </button>
                            </div>
                            
                            <!-- Total actuel -->
                            <div class="text-center mb-6">
                                <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-xl p-4 text-white">
                                    <div class="text-4xl font-bold mb-1" id="officeTotal_{{ $office->id }}">
                                        {{ $office->today_count ?? 0 }}
                                    </div>
                                    <p class="text-blue-100 text-sm">Total aujourd'hui</p>
                                    <p class="text-xs text-blue-200 mt-1" id="lastCount_{{ $office->id }}">
                                        Mis à jour: --
                                    </p>
                                </div>
                            </div>

                            <!-- Boutons d'ajout rapide -->
                            <div class="mb-4">
                                <p class="text-sm font-medium text-gray-700 mb-3 text-center">⚡ Ajout rapide</p>
                                <div class="grid grid-cols-5 gap-2">
                                    <button onclick="quickIncrement({{ $office->id }}, 1)" 
                                            class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-2 rounded-lg transition-colors duration-200 text-sm">
                                        +1
                                    </button>
                                    <button onclick="quickIncrement({{ $office->id }}, 5)" 
                                            class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-2 rounded-lg transition-colors duration-200 text-sm">
                                        +5
                                    </button>
                                    <button onclick="quickIncrement({{ $office->id }}, 10)" 
                                            class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-2 rounded-lg transition-colors duration-200 text-sm">
                                        +10
                                    </button>
                                    <button onclick="quickIncrement({{ $office->id }}, 25)" 
                                            class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-2 rounded-lg transition-colors duration-200 text-sm">
                                        +25
                                    </button>
                                    <button onclick="quickIncrement({{ $office->id }}, 50)" 
                                            class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-2 rounded-lg transition-colors duration-200 text-sm">
                                        +50
                                    </button>
                                </div>
                            </div>

                            <!-- Saisie directe -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">🔢 Nouveau total</label>
                                <div class="relative">
                                    <input type="number" 
                                           id="directInput_{{ $office->id }}"
                                           min="{{ $office->today_count ?? 0 }}"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                           placeholder="Saisir le total">
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                                        <span class="text-gray-500 text-sm">votes</span>
                                    </div>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">
                                    Minimum: <span class="font-medium" id="minTotal_{{ $office->id }}">{{ $office->today_count ?? 0 }}</span> votes
                                </p>
                            </div>

                            <!-- Notes -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">💬 Notes (optionnel)</label>
                                <textarea id="notes_{{ $office->id }}"
                                          rows="2"
                                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors resize-none"
                                          placeholder="Ajouter des notes..."></textarea>
                            </div>

                            <!-- Bouton d'enregistrement -->
                            <button onclick="saveCount({{ $office->id }})" 
                                    id="saveBtn_{{ $office->id }}"
                                    class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-lg transition-colors duration-200 flex items-center justify-center disabled:bg-gray-400 disabled:cursor-not-allowed">
                                <i class="fas fa-save mr-2"></i>
                                <span id="saveBtnText_{{ $office->id }}">Enregistrer</span>
                            </button>

                            <!-- Messages d'erreur/succès -->
                            <div id="message_{{ $office->id }}" class="mt-2 text-center text-sm hidden"></div>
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

<!-- Modal pour l'historique des comptages -->
<div id="historyModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 backdrop-blur-sm">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-4xl w-full max-h-[90vh] overflow-y-auto transform transition-all duration-300 scale-95 opacity-0" id="historyModalContent">
            <!-- En-tête du modal -->
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-8 py-6 rounded-t-2xl">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-white bg-opacity-20 rounded-2xl flex items-center justify-center mr-4">
                            <i class="fas fa-history text-white text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-white">Historique des Comptages</h3>
                            <p class="text-blue-100 text-sm" id="historyOfficeName">Bureau de vote</p>
                        </div>
                    </div>
                    <button onclick="closeHistoryModal()" 
                            class="w-10 h-10 bg-white bg-opacity-20 hover:bg-opacity-30 rounded-xl flex items-center justify-center text-white transition-all duration-200 hover:scale-110">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>
            </div>
            
            <!-- Contenu du modal -->
            <div class="p-8">
                <div id="historyContent">
                    <!-- L'historique sera chargé ici -->
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="{{ asset('js/counting-enhanced.js') }}"></script>
<script>
// Scripts complémentaires si nécessaire
        const currentTotal = parseInt(document.getElementById(`officeTotal_${officeId}`).textContent);
        const newTotal = currentTotal + value;
        
        // Mettre à jour le champ de saisie directe
        document.getElementById(`directInput_${officeId}`).value = newTotal;
        
        // Mettre à jour le minimum
        document.getElementById(`minTotal_${officeId}`).textContent = currentTotal;
        
        // Marquer comme changement en attente
        pendingChanges[officeId] = {
            type: 'increment',
            value: value,
            total: newTotal
        };
        
        // Animation du bouton
        const button = event.target;
        button.classList.add('bg-blue-800');
        button.textContent = `+${value} ✓`;
        
        setTimeout(() => {
            button.classList.remove('bg-blue-800');
            button.textContent = `+${value}`;
        }, 1000);
    };

    // Fonction pour sauvegarder le comptage
    window.saveCount = function(officeId) {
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
