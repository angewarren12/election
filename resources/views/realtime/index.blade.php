@extends('layouts.dashboard-v2')

@section('title', 'Monitoring Temps Réel - Election CI')

@push('styles')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-blue-50 py-4 sm:py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- En-tête -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 flex items-center">
                        <i class="fas fa-chart-line text-blue-600 mr-2 sm:mr-3 text-lg sm:text-xl"></i>
                        <span class="hidden sm:inline">Monitoring Temps Réel</span>
                        <span class="sm:hidden">Monitoring</span>
                    </h1>
                    <p class="text-gray-600 mt-2">Surveillance en temps réel des comptages d'affluence</p>
                </div>
                <div class="flex flex-wrap gap-2 sm:gap-3">
                    <a href="{{ route('counting.index') }}" 
                       class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-xl font-medium transition-all duration-200 flex items-center">
                        <i class="fas fa-calculator mr-1 sm:mr-2"></i><span class="hidden sm:inline">Comptage</span>
                    </a>
                    <button onclick="exportData()" 
                            class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-xl font-medium transition-all duration-200 flex items-center">
                        <i class="fas fa-download mr-1 sm:mr-2"></i><span class="hidden sm:inline">Exporter</span>
                    </button>
                    <button onclick="refreshData()" 
                            class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-medium transition-all duration-200 flex items-center">
                        <i class="fas fa-sync-alt mr-1 sm:mr-2"></i><span class="hidden sm:inline">Actualiser</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Filtres et Recherche -->
        <div class="bg-white rounded-xl shadow-sm p-4 sm:p-6 mb-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Recherche -->
                <div class="lg:col-span-1">
                    <label for="searchInput" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-search mr-1"></i>Rechercher
                    </label>
                    <input type="text" 
                           id="searchInput" 
                           placeholder="Nom du lieu de vote..."
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           oninput="filterBySearch(this.value)">
                </div>
                
                <!-- Filtre par Commune -->
                <div>
                    <label for="communeFilter" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-map-marker-alt mr-1"></i>Commune
                    </label>
                    <select id="communeFilter" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            onchange="filterByCommune(this.value)">
                        <option value="">Toutes les communes</option>
                        @foreach($communes as $commune)
                            <option value="{{ $commune->id }}">{{ $commune->name }}</option>
                        @endforeach
                    </select>
                </div>
                
                <!-- Filtre par Sous-Préfecture -->
                <div>
                    <label for="sousPrefectureFilter" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-building mr-1"></i>Sous-Préfecture
                    </label>
                    <select id="sousPrefectureFilter" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            onchange="filterBySousPrefecture(this.value)">
                        <option value="">Toutes les sous-préfectures</option>
                        @foreach($sousPrefectures as $sousPrefecture)
                            <option value="{{ $sousPrefecture->id }}">{{ $sousPrefecture->name }}</option>
                        @endforeach
                    </select>
                </div>
                
                <!-- Bouton Effacer Filtres -->
                <div class="flex items-end">
                    <button onclick="clearFilters()" 
                            class="w-full px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg font-medium transition-all duration-200 flex items-center justify-center">
                        <i class="fas fa-times mr-2"></i>Effacer Filtres
                    </button>
                </div>
            </div>
            </div>
        </div>

        <!-- Statistiques générales -->
        <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-3 sm:gap-4 sm:p-6 mb-8">
            <div class="bg-white rounded-xl shadow-sm p-4 sm:p-6 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs sm:text-sm font-medium text-gray-600">Total votants</p>
                        <p class="text-lg sm:text-2xl font-bold text-blue-600" id="totalToday">{{ number_format($stats['total_today']) }}</p>
                    </div>
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-calendar-day text-blue-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-4 sm:p-6 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-lg sm:text-2xl font-bold text-green-600" id="totalCurrentHour">{{ now()->format('d/m/Y') }} {{ now()->format('H:i') }}</p>
                    </div>
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-clock text-green-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-4 sm:p-6 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs sm:text-sm font-medium text-gray-600">Bureaux Total</p>
                        <p class="text-lg sm:text-2xl font-bold text-purple-600">{{ number_format($stats['total_offices']) }}</p>
                    </div>
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-building text-purple-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-4 sm:p-6 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs sm:text-sm font-medium text-gray-600">Superviseurs Actifs</p>
                        <p class="text-lg sm:text-2xl font-bold text-yellow-600">{{ number_format($stats['active_supervisors']) }}</p>
                    </div>
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-users text-yellow-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-4 sm:p-6 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs sm:text-sm font-medium text-gray-600">Taux Participation</p>
                        <p class="text-lg sm:text-2xl font-bold text-orange-600">{{ $stats['participation_rate'] }}%</p>
                    </div>
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-percentage text-orange-600"></i>
                    </div>
                </div>
            </div>
        </div>

        

        <!-- Lieux de vote (cards temps réel) -->
        <div class="bg-white rounded-xl shadow-sm p-4 sm:p-6 border border-gray-100 mb-8">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-building text-blue-600 mr-2"></i>
                    Lieux de Vote (Temps Réel)
                </h3>
                <div class="flex items-center gap-3">
                    <input type="text" id="searchPlace" placeholder="Rechercher un lieu..." class="w-64 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" oninput="filterBySearch(this.value)">
                </div>
            </div>
            <div id="placesGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3 sm:gap-4">
                <!-- cards générées en JS -->
            </div>
        </div>

        <!-- Modal détail lieu -->
        <div id="placeModal" class="fixed inset-0 bg-black bg-opacity-40 hidden items-start justify-center z-50 overflow-y-auto">
            <div class="bg-white rounded-xl shadow-2xl w-full max-w-6xl my-8 mx-4">
                <div class="px-6 py-4 border-b flex items-center justify-between">
                    <div>
                        <h3 class="text-xl font-bold text-gray-900" id="modalPlaceName">Lieu</h3>
                        <p class="text-xs text-gray-500" id="modalPlaceZone"></p>
                    </div>
                    <div class="flex items-center gap-3">
                        <button onclick="refreshModalData()" class="px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs sm:text-sm font-medium transition-colors duration-200 flex items-center">
                            <i class="fas fa-sync-alt mr-2"></i>Recharger
                        </button>
                        <button onclick="closePlaceModal()" class="text-gray-500 hover:text-gray-700"><i class="fas fa-times text-lg"></i></button>
                    </div>
                </div>
                <div class="p-4 sm:p-6">
                    <!-- Bureaux du lieu -->
                    <div class="mb-6">
                        <h4 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-building text-blue-600 mr-2"></i>
                            Bureaux de Vote
                        </h4>
                        <div id="modalOffices" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4">
                            <!-- cards bureaux générées dynamiquement -->
                        </div>
                    </div>
                    
                    <!-- Graphique de suivi en temps réel -->
                    <div class="mb-6">
                        <div class="flex items-center justify-between mb-4">
                            <h4 class="text-lg font-semibold text-gray-900 flex items-center">
                                <i class="fas fa-chart-line text-green-600 mr-2"></i>
                                Suivi en Temps Réel
                            </h4>
                            <div class="flex items-center gap-3">
                                <!-- Filtres rapides -->
                                <select id="chartTimeFilter" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="today">Aujourd'hui</option>
                                    <option value="last3hours">3 dernières heures</option>
                                    <option value="last6hours">6 dernières heures</option>
                                    <option value="last12hours">12 dernières heures</option>
                                    <option value="custom">Personnalisé</option>
                                </select>
                                
                                <!-- Filtre par bureau -->
                                <select id="chartBureauFilter" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="all">Tous les bureaux</option>
                                </select>
                                
                                <!-- Bouton plein écran -->
                                <button onclick="toggleChartFullscreen()" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm transition-colors duration-200">
                                    <i class="fas fa-expand mr-1"></i>
                                </button>
                            </div>
                        </div>
                        
                        <!-- Statistiques rapides -->
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3 sm:gap-4 mb-4">
                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-3">
                                <div class="text-xs text-blue-600 font-medium">Total Votes</div>
                                <div class="text-xl font-bold text-blue-700" id="chartTotalVotes">0</div>
                            </div>
                            <div class="bg-green-50 border border-green-200 rounded-lg p-3">
                                <div class="text-xs text-green-600 font-medium">Dernière Heure</div>
                                <div class="text-xl font-bold text-green-700" id="chartLastHour">0</div>
                            </div>
                            <div class="bg-purple-50 border border-purple-200 rounded-lg p-3">
                                <div class="text-xs text-purple-600 font-medium">Pic d'Activité</div>
                                <div class="text-xl font-bold text-purple-700" id="chartPeakTime">—</div>
                            </div>
                            <div class="bg-orange-50 border border-orange-200 rounded-lg p-3">
                                <div class="text-xs text-orange-600 font-medium">Moyenne/H</div>
                                <div class="text-xl font-bold text-orange-700" id="chartAvgPerHour">0</div>
                            </div>
                        </div>
                        
                        <!-- Graphique principal -->
                        <div class="bg-gradient-to-br from-gray-50 to-blue-50 rounded-xl p-4 sm:p-6 shadow-sm border border-gray-200" style="height: 500px;">
                            <canvas id="hourlyChart"></canvas>
                        </div>
                        
                        <!-- Contrôles du graphique -->
                        <div class="flex items-center justify-between mt-4 px-2">
                            <div class="flex items-center gap-3 sm:gap-4">
                                <button onclick="toggleChartType()" class="flex items-center gap-2 px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm hover:bg-gray-50 transition-colors">
                                    <i class="fas fa-chart-area" id="chartTypeIcon"></i>
                                    <span id="chartTypeText">Zone</span>
                                </button>
                                
                                <button onclick="toggleChartAnimation()" class="flex items-center gap-2 px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm hover:bg-gray-50 transition-colors">
                                    <i class="fas fa-play" id="chartAnimationIcon"></i>
                                    <span id="chartAnimationText">Animation</span>
                                </button>
                                
                                <button onclick="exportChart()" class="flex items-center gap-2 px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm hover:bg-gray-50 transition-colors">
                                    <i class="fas fa-download"></i>
                                    <span>Exporter</span>
                                </button>
                            </div>
                            
                            <div class="flex items-center gap-2 text-sm text-gray-600">
                                <i class="fas fa-info-circle"></i>
                                <span>Cliquez sur une ligne pour voir les détails</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sessions actives -->
        <div class="bg-white rounded-xl shadow-sm p-4 sm:p-6 border border-gray-100 mb-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-play-circle text-green-600 mr-2"></i>
                Sessions Actives
            </h3>
            <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-3 gap-3 sm:gap-4">
                @forelse($activeSessions as $session)
                <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                    <div class="flex items-center justify-between mb-2">
                        <h4 class="font-medium text-green-900">{{ $session->session_name }}</h4>
                        <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs font-medium">
                            {{ $session->status }}
                        </span>
                    </div>
                    <p class="text-sm text-green-700 mb-2">
                        Début: {{ $session->start_time->format('d/m/Y H:i') }}
                    </p>
                    <p class="text-sm text-green-700">
                        Durée: {{ $session->duration }} minutes
                    </p>
                    <p class="text-sm text-green-700">
                        Total: {{ number_format($session->total_counts) }} comptages
                    </p>
                </div>
                @empty
                <div class="col-span-full text-center py-8 text-gray-500">
                    <i class="fas fa-pause-circle text-4xl mb-3"></i>
                    <p>Aucune session active</p>
                </div>
                @endforelse
            </div>
        </div>

        <!-- Derniers comptages -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-history text-gray-600 mr-2"></i>
                    Derniers Comptages (Temps Réel)
                </h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date/Heure</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bureau de Vote</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lieu de Vote</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Région</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Compté par</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Valeur</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200" id="recentCountsTable">
                        @forelse($recentCounts as $count)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $count->counted_at->format('d/m/Y H:i:s') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $count->votingOffice->name }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $count->votingOffice->votingPlace->name }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                @if($count->votingOffice->votingPlace->commune)
                                    {{ $count->votingOffice->votingPlace->commune->department->region->name }}
                                @elseif($count->votingOffice->votingPlace->sousPrefecture)
                                    {{ $count->votingOffice->votingPlace->sousPrefecture->department->region->name }}
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $count->countedBy->name }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-xs sm:text-sm font-medium text-gray-900">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    +{{ $count->count_value }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                <i class="fas fa-inbox text-4xl mb-3"></i>
                                <p>Aucun comptage récent</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

@push('scripts')
<script>
// Variables globales pour sauvegarder l'état des filtres
window.realtimeFilters = {
    search: '',
    commune: '',
    sousPrefecture: ''
};

// Fonction pour appliquer les filtres sauvegardés
function applyCurrentFilters() {
    const cards = document.querySelectorAll('.place-card');
    cards.forEach(card => {
        let shouldShow = true;
        
        // Filtre par recherche
        if (window.realtimeFilters.search) {
            const placeName = card.querySelector('.place-name')?.textContent.toLowerCase() || '';
            if (!placeName.includes(window.realtimeFilters.search.toLowerCase())) {
                shouldShow = false;
            }
        }
        
        // Filtre par commune
        if (window.realtimeFilters.commune) {
            const cardCommuneId = card.getAttribute('data-commune-id');
            if (cardCommuneId !== window.realtimeFilters.commune) {
                shouldShow = false;
            }
        }
        
        // Filtre par sous-préfecture
        if (window.realtimeFilters.sousPrefecture) {
            const cardSousPrefectureId = card.getAttribute('data-sous-prefecture-id');
            if (cardSousPrefectureId !== window.realtimeFilters.sousPrefecture) {
                shouldShow = false;
            }
        }
        
        card.style.display = shouldShow ? 'block' : 'none';
    });
}

// Fonctions de filtrage pour les lieux de vote (scope global)
function filterBySearch(searchTerm) {
    window.realtimeFilters.search = searchTerm;
    applyCurrentFilters();
}

function filterByCommune(communeId) {
    window.realtimeFilters.commune = communeId;
    window.realtimeFilters.sousPrefecture = ''; // Réinitialiser l'autre filtre
    document.getElementById('sousPrefectureFilter').value = '';
    applyCurrentFilters();
}

function filterBySousPrefecture(sousPrefectureId) {
    window.realtimeFilters.sousPrefecture = sousPrefectureId;
    window.realtimeFilters.commune = ''; // Réinitialiser l'autre filtre
    document.getElementById('communeFilter').value = '';
    applyCurrentFilters();
}

function clearFilters() {
    // Réinitialiser tous les filtres
    window.realtimeFilters = { search: '', commune: '', sousPrefecture: '' };
    document.getElementById('searchInput').value = '';
    document.getElementById('communeFilter').value = '';
    document.getElementById('sousPrefectureFilter').value = '';
    
    // Réinitialiser aussi la zone de recherche existante
    const searchPlace = document.getElementById('searchPlace');
    if (searchPlace) searchPlace.value = '';
    
    // Afficher toutes les cartes
    const cards = document.querySelectorAll('.place-card');
    cards.forEach(card => {
        card.style.display = 'block';
    });
}

(function() {
    // Chargement et polling des lieux (cards)
    const grid = document.getElementById('placesGrid');
    const searchInput = document.getElementById('searchPlace');
    let pollingTimer;

    function loadPlaces() {
        const params = new URLSearchParams();
        
        // Vérifier si les éléments existent avant d'accéder à leur valeur
        const startTimeEl = document.getElementById('startTime');
        const endTimeEl = document.getElementById('endTime');
        const regionEl = document.getElementById('regionFilter');
        
        const startTime = startTimeEl ? startTimeEl.value : null;
        const endTime = endTimeEl ? endTimeEl.value : null;
        const region = regionEl ? regionEl.value : null;
        // Ne plus utiliser la recherche côté serveur, on fait le filtrage côté client
        
        if (startTime) params.set('start_time', startTime);
        if (endTime) params.set('end_time', endTime);
        if (region) params.set('region_id', region);

        fetch(`/realtime/api/places?${params.toString()}`)
            .then(r => r.json())
            .then(data => {
                renderPlaces(data.items || []);
                // Réappliquer les filtres après le rendu
                setTimeout(() => applyCurrentFilters(), 100);
            })
            .catch(() => {});
    }

    function renderPlaces(items) {
        if (!grid) {
            return;
        }
        grid.innerHTML = '';
        if (!items.length) {
            grid.innerHTML = '<div class="col-span-full text-center py-8 text-gray-500">Aucun lieu trouvé</div>';
            return;
        }
        items.forEach(item => {
            const active = item.last_count_at ? (new Date() - new Date(item.last_count_at)) < 5*60*1000 : false;
            const card = document.createElement('div');
            card.className = 'place-card rounded-lg border ' + (active ? 'border-green-200 bg-green-50' : 'border-gray-200 bg-gray-50') + ' p-4 hover:shadow-md transition-shadow';
            card.setAttribute('data-commune-id', item.commune_id || '');
            card.setAttribute('data-sous-prefecture-id', item.sous_prefecture_id || '');
            card.innerHTML = `
                <div class="flex items-start justify-between">
                    <div>
                        <h4 class="place-name text-base font-semibold text-gray-900">${item.name}</h4>
                        <p class="text-xs text-gray-600">
                            ${item.type === 'commune' ? 'Commune' : 'Sous-Préfecture'}: ${item.commune || item.sous_prefecture} · ${item.department} · ${item.region}
                        </p>
                    </div>
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium ${active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-700'}">
                        ${active ? 'Actif' : 'Inactif'}
                    </span>
                </div>
                <div class="mt-4 flex items-end justify-between">
                    <div>
                        <p class="text-sm text-gray-600">Participation</p>
                        <p class="text-lg sm:text-2xl font-bold text-blue-700">${(item.total || 0).toLocaleString('fr-FR')}</p>
                        <p class="text-lg font-semibold ${item.population && item.population > 0 && item.total ? 'text-green-600' : 'text-gray-400'}">${item.population && item.population > 0 ? ((item.total / item.population) * 100).toFixed(1) + '%' : '—'}</p>
                        <p class="text-xs text-gray-500">/ ${(item.population || 0).toLocaleString('fr-FR')} électeurs</p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-gray-500 mt-1">Dernier: ${item.last_count_at ? new Date(item.last_count_at).toLocaleTimeString('fr-FR', {hour:'2-digit',minute:'2-digit',second:'2-digit'}) : '—'}</p>
                        <button data-place-id="${item.id}" class="mt-2 inline-flex items-center px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white border rounded-lg text-sm transition-colors duration-200 show-detail">
                            <i class="fas fa-chart-line mr-2"></i>Détails
                        </button>
                    </div>
                </div>
            `;
            grid.appendChild(card);
        });

        // Bind boutons détail
        grid.querySelectorAll('.show-detail').forEach(btn => {
            btn.addEventListener('click', () => openPlaceModal(btn.getAttribute('data-place-id')));
        });
    }

    // Polling
    function startPolling() {
        if (pollingTimer) clearInterval(pollingTimer);
        loadPlaces();
        pollingTimer = setInterval(loadPlaces, 5000);
    }

    // Événements
    if (searchInput) {
        searchInput.addEventListener('input', () => {
            loadPlaces();
        });
    }

    // Démarrage
    startPolling();

    // Variables pour le graphique
    let hourlyChart = null;
    let currentModalPlaceId = null;
    let chartData = null;
    let isChartFullscreen = false;
    let chartAnimationEnabled = true;
    let chartType = 'line'; // 'line' ou 'area'

    // Modal handlers
    window.openPlaceModal = async function(placeId) {
        currentModalPlaceId = placeId;
        const params = new URLSearchParams();
        
        // Vérifier si les éléments existent avant d'accéder à leur valeur
        const startTimeEl = document.getElementById('startTime');
        const endTimeEl = document.getElementById('endTime');
        const startTime = startTimeEl ? startTimeEl.value : null;
        const endTime = endTimeEl ? endTimeEl.value : null;
        
        if (startTime) params.set('start_time', startTime);
        if (endTime) params.set('end_time', endTime);
        
        try {
            // Charger les détails des bureaux
            const response = await fetch(`/realtime/api/places/${placeId}?${params.toString()}`);
            const data = await response.json();
            
            document.getElementById('modalPlaceName').textContent = data.place.name;
            document.getElementById('modalPlaceZone').textContent = `${data.place.type === 'commune' ? 'Commune' : 'Sous-Préfecture'}: ${data.place.commune || data.place.sous_prefecture} · ${data.place.department} · ${data.place.region}`;
            
            const container = document.getElementById('modalOffices');
            container.innerHTML = '';
            if (!data.offices || !data.offices.length) {
                container.innerHTML = '<div class="col-span-full text-center text-gray-500 py-8">Aucun bureau trouvé</div>';
            } else {
                data.offices.forEach(office => {
                    const card = document.createElement('div');
                    card.className = 'bg-gradient-to-br from-white to-blue-50 border border-blue-100 rounded-lg p-4 hover:shadow-md transition-shadow';
                    card.innerHTML = `
                        <div class="flex items-center justify-between mb-2">
                            <h5 class="font-semibold text-gray-900">${office.name}</h5>
                            <span class="text-xs text-gray-500">${office.code || '—'}</span>
                        </div>
                        <div class="flex items-end justify-between">
                            <div>
                                <p class="text-xs text-gray-600">Total votes</p>
                                <p class="text-lg sm:text-2xl font-bold text-blue-600">${(office.total || 0).toLocaleString('fr-FR')}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-xs text-gray-500">${office.last_count_at ? new Date(office.last_count_at).toLocaleTimeString('fr-FR', {hour:'2-digit', minute:'2-digit'}) : 'Aucun'}</p>
                            </div>
                        </div>
                    `;
                    container.appendChild(card);
                });
            }
            
            // Charger les données horaires pour le graphique
            await loadPlaceHourlyData(placeId);
            
            const modal = document.getElementById('placeModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        } catch (err) {
            console.error('Erreur lors du chargement des détails:', err);
        }
    };

    async function loadPlaceHourlyData(placeId) {
        try {
            // Construire les paramètres selon les filtres
            const params = new URLSearchParams();
            const timeFilterEl = document.getElementById('chartTimeFilter');
            const startTimeEl = document.getElementById('startTime');
            const endTimeEl = document.getElementById('endTime');
            const timeFilter = timeFilterEl ? timeFilterEl.value : 'today';
            const startTime = startTimeEl ? startTimeEl.value : null;
            const endTime = endTimeEl ? endTimeEl.value : null;
            
            // Appliquer le filtre de temps
            if (timeFilter === 'custom' && startTime && endTime) {
                params.set('start_time', startTime);
                params.set('end_time', endTime);
            } else if (timeFilter !== 'today') {
                const now = new Date();
                let startDate;
                
                switch (timeFilter) {
                    case 'last3hours':
                        startDate = new Date(now.getTime() - 3 * 60 * 60 * 1000);
                        break;
                    case 'last6hours':
                        startDate = new Date(now.getTime() - 6 * 60 * 60 * 1000);
                        break;
                    case 'last12hours':
                        startDate = new Date(now.getTime() - 12 * 60 * 60 * 1000);
                        break;
                    default:
                        startDate = new Date(now.getFullYear(), now.getMonth(), now.getDate());
                }
                
                params.set('start_time', startDate.toISOString());
                params.set('end_time', now.toISOString());
            }
            
            const response = await fetch(`/realtime/api/places/${placeId}/hourly?${params.toString()}`);
            chartData = await response.json();
            
            // Mettre à jour les filtres de bureau
            updateBureauFilter(chartData);
            
            // Calculer et afficher les statistiques
            calculateChartStats(chartData);
            
            renderHourlyChart(chartData);
        } catch (error) {
            console.error('Erreur lors du chargement des données horaires:', error);
        }
    }

    function updateBureauFilter(data) {
        const bureauFilter = document.getElementById('chartBureauFilter');
        const currentValue = bureauFilter.value;
        
        // Sauvegarder la sélection actuelle
        bureauFilter.innerHTML = '<option value="all">Tous les bureaux</option>';
        
        // Ajouter les options pour chaque bureau
        data.datasets.forEach((dataset, index) => {
            const option = document.createElement('option');
            option.value = index;
            option.textContent = dataset.label;
            bureauFilter.appendChild(option);
        });
        
        // Restaurer la sélection si possible
        if (currentValue !== 'all' && data.datasets[parseInt(currentValue)]) {
            bureauFilter.value = currentValue;
        }
    }

    function calculateChartStats(data) {
        if (!data || !data.datasets) return;
        
        let totalVotes = 0;
        let lastHourVotes = 0;
        let peakTime = null;
        let maxVotes = 0;
        let totalHours = 0;
        
        // Calculer les statistiques
        data.datasets.forEach(dataset => {
            const lastValue = dataset.data[dataset.data.length - 1] || 0;
            totalVotes += lastValue;
            
            // Dernière heure (approximatif)
            if (dataset.data.length > 1) {
                lastHourVotes += lastValue - (dataset.data[dataset.data.length - 2] || 0);
            }
            
            // Trouver le pic d'activité
            dataset.data.forEach((value, index) => {
                if (value > maxVotes) {
                    maxVotes = value;
                    peakTime = data.labels[index];
                }
            });
        });
        
        // Calculer la moyenne par heure
        if (data.labels.length > 1) {
            const firstHour = new Date('1970-01-01 ' + data.labels[0]).getHours();
            const lastHour = new Date('1970-01-01 ' + data.labels[data.labels.length - 1]).getHours();
            totalHours = Math.max(1, lastHour - firstHour);
        }
        
        // Mettre à jour l'interface
        document.getElementById('chartTotalVotes').textContent = totalVotes.toLocaleString('fr-FR');
        document.getElementById('chartLastHour').textContent = lastHourVotes.toLocaleString('fr-FR');
        document.getElementById('chartPeakTime').textContent = peakTime || '—';
        document.getElementById('chartAvgPerHour').textContent = Math.round(totalVotes / totalHours).toLocaleString('fr-FR');
    }

    function renderHourlyChart(data) {
        const ctx = document.getElementById('hourlyChart').getContext('2d');
        
        if (hourlyChart) {
            hourlyChart.destroy();
        }
        
        // Filtrer les datasets selon le filtre de bureau
        const bureauFilter = document.getElementById('chartBureauFilter').value;
        let filteredData = { ...data };
        
        if (bureauFilter !== 'all') {
            const selectedIndex = parseInt(bureauFilter);
            filteredData.datasets = [data.datasets[selectedIndex]];
        }
        
        // Configurer les datasets selon le type de graphique
        const datasets = filteredData.datasets.map((dataset, index) => ({
            ...dataset,
            fill: chartType === 'area',
            tension: 0.4,
            pointRadius: chartType === 'line' ? 4 : 0,
            pointHoverRadius: 6,
            borderWidth: 3,
            backgroundColor: chartType === 'area' ? dataset.borderColor + '30' : 'transparent'
        }));
        
        hourlyChart = new Chart(ctx, {
            type: chartType === 'area' ? 'line' : 'line',
            data: {
                labels: filteredData.labels,
                datasets: datasets
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: {
                    duration: chartAnimationEnabled ? 1000 : 0,
                    easing: 'easeInOutQuart'
                },
                plugins: {
                    title: {
                        display: true,
                        text: `Évolution en temps réel par bureau de vote - ${getTimeFilterText()}`,
                        font: {
                            size: 16,
                            weight: 'bold'
                        },
                        color: '#374151'
                    },
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            usePointStyle: true,
                            padding: 15,
                            font: {
                                size: 12
                            }
                        }
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        titleColor: 'white',
                        bodyColor: 'white',
                        borderColor: '#3B82F6',
                        borderWidth: 1,
                        callbacks: {
                            title: function(context) {
                                return `Heure: ${context[0].label}`;
                            },
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                label += context.parsed.y.toLocaleString('fr-FR') + ' votes';
                                return label;
                            },
                            footer: function(context) {
                                if (context.length > 1) {
                                    const total = context.reduce((sum, item) => sum + item.parsed.y, 0);
                                    return `Total: ${total.toLocaleString('fr-FR')} votes`;
                                }
                                return '';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        title: {
                            display: true,
                            text: 'Heure de comptage',
                            font: {
                                weight: 'bold'
                            }
                        },
                        grid: {
                            display: true,
                            color: 'rgba(0, 0, 0, 0.1)'
                        },
                        ticks: {
                            maxRotation: 45,
                            minRotation: 45,
                            font: {
                                size: 11
                            }
                        }
                    },
                    y: {
                        title: {
                            display: true,
                            text: 'Nombre de votes (cumulé)',
                            font: {
                                weight: 'bold'
                            }
                        },
                        beginAtZero: true,
                        grid: {
                            display: true,
                            color: 'rgba(0, 0, 0, 0.1)'
                        },
                        ticks: {
                            callback: function(value) {
                                return value.toLocaleString('fr-FR');
                            },
                            font: {
                                size: 11
                            }
                        }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index'
                },
                onClick: function(event, elements) {
                    if (elements.length > 0) {
                        const element = elements[0];
                        const datasetIndex = element.datasetIndex;
                        const dataIndex = element.index;
                        const dataset = hourlyChart.data.datasets[datasetIndex];
                        const value = dataset.data[dataIndex];
                        const label = hourlyChart.data.labels[dataIndex];
                        
                        showDataPointDetails(label, dataset.label, value);
                    }
                }
            }
        });
    }

    function getTimeFilterText() {
        const filter = document.getElementById('chartTimeFilter').value;
        const texts = {
            'today': 'Aujourd\'hui',
            'last3hours': '3 dernières heures',
            'last6hours': '6 dernières heures',
            'last12hours': '12 dernières heures',
            'custom': 'Période personnalisée'
        };
        return texts[filter] || 'Aujourd\'hui';
    }

    function showDataPointDetails(time, bureau, votes) {
        const modal = document.createElement('div');
        modal.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
        modal.innerHTML = `
            <div class="bg-white rounded-xl p-4 sm:p-6 max-w-md w-full mx-4">
                <h3 class="text-sm sm:text-lg font-bold text-gray-900 mb-4">Détails du Point</h3>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Heure:</span>
                        <span class="font-medium">${time}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Bureau:</span>
                        <span class="font-medium">${bureau}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Votes cumulés:</span>
                        <span class="font-bold text-blue-600">${votes.toLocaleString('fr-FR')}</span>
                    </div>
                </div>
                <div class="flex justify-end mt-6">
                    <button onclick="this.closest('.fixed').remove()" class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition-colors">
                        Fermer
                    </button>
                </div>
            </div>
        `;
        document.body.appendChild(modal);
    }

    window.closePlaceModal = function() {
        const modal = document.getElementById('placeModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        
        // Détruire le graphique pour libérer la mémoire
        if (hourlyChart) {
            hourlyChart.destroy();
            hourlyChart = null;
        }
        
        currentModalPlaceId = null;
    }

    // Fonction pour recharger les données du modal
    window.refreshModalData = async function() {
        if (!currentModalPlaceId) return;
        
        // Afficher un indicateur de chargement sur le bouton
        const refreshBtn = event.target.closest('button');
        const originalContent = refreshBtn.innerHTML;
        refreshBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Rechargement...';
        refreshBtn.disabled = true;
        
        try {
            // Recharger les données des bureaux
            const params = new URLSearchParams();
            const startTimeEl = document.getElementById('startTime');
            const endTimeEl = document.getElementById('endTime');
            const startTime = startTimeEl ? startTimeEl.value : null;
            const endTime = endTimeEl ? endTimeEl.value : null;
            if (startTime) params.set('start_time', startTime);
            if (endTime) params.set('end_time', endTime);
            
            const response = await fetch(`/realtime/api/places/${currentModalPlaceId}?${params.toString()}`);
            const data = await response.json();
            
            // Mettre à jour les bureaux
            const container = document.getElementById('modalOffices');
            container.innerHTML = '';
            if (!data.offices || !data.offices.length) {
                container.innerHTML = '<div class="col-span-full text-center text-gray-500 py-8">Aucun bureau trouvé</div>';
            } else {
                data.offices.forEach(office => {
                    const card = document.createElement('div');
                    card.className = 'bg-gradient-to-br from-white to-blue-50 border border-blue-100 rounded-lg p-4 hover:shadow-md transition-shadow';
                    card.innerHTML = `
                        <div class="flex items-center justify-between mb-2">
                            <h5 class="font-semibold text-gray-900">${office.name}</h5>
                            <span class="text-xs text-gray-500">${office.code || '—'}</span>
                        </div>
                        <div class="flex items-end justify-between">
                            <div>
                                <p class="text-xs text-gray-600">Total votes</p>
                                <p class="text-lg sm:text-2xl font-bold text-blue-600">${(office.total || 0).toLocaleString('fr-FR')}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-xs text-gray-500">${office.last_count_at ? new Date(office.last_count_at).toLocaleTimeString('fr-FR', {hour:'2-digit', minute:'2-digit'}) : 'Aucun'}</p>
                            </div>
                        </div>
                    `;
                    container.appendChild(card);
                });
            }
            
            // Recharger le graphique
            await loadPlaceHourlyData(currentModalPlaceId);
            
            // Afficher une notification de succès
            showSuccessMessage('Données mises à jour avec succès !');
            
        } catch (error) {
            console.error('Erreur lors du rechargement:', error);
            showErrorMessage('Erreur lors du rechargement des données');
        } finally {
            // Restaurer le bouton
            refreshBtn.innerHTML = originalContent;
            refreshBtn.disabled = false;
        }
    }

    // Fonctions d'aide pour les notifications
    function showSuccessMessage(message) {
        // Créer une notification temporaire
        const notification = document.createElement('div');
        notification.className = 'fixed top-4 right-4 bg-green-500 text-white px-4 py-2 rounded-lg shadow-lg z-50';
        notification.textContent = message;
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.remove();
        }, 3000);
    }

    function showErrorMessage(message) {
        // Créer une notification temporaire
        const notification = document.createElement('div');
        notification.className = 'fixed top-4 right-4 bg-red-500 text-white px-4 py-2 rounded-lg shadow-lg z-50';
        notification.textContent = message;
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.remove();
        }, 3000);
    }

    // Fonctions de contrôle du graphique
    window.toggleChartType = function() {
        chartType = chartType === 'line' ? 'area' : 'line';
        const icon = document.getElementById('chartTypeIcon');
        const text = document.getElementById('chartTypeText');
        
        if (chartType === 'area') {
            icon.className = 'fas fa-chart-line';
            text.textContent = 'Ligne';
        } else {
            icon.className = 'fas fa-chart-area';
            text.textContent = 'Zone';
        }
        
        if (chartData) {
            renderHourlyChart(chartData);
        }
    }

    window.toggleChartAnimation = function() {
        chartAnimationEnabled = !chartAnimationEnabled;
        const icon = document.getElementById('chartAnimationIcon');
        const text = document.getElementById('chartAnimationText');
        
        if (chartAnimationEnabled) {
            icon.className = 'fas fa-pause';
            text.textContent = 'Pause';
        } else {
            icon.className = 'fas fa-play';
            text.textContent = 'Animation';
        }
        
        if (chartData) {
            renderHourlyChart(chartData);
        }
    }

    window.toggleChartFullscreen = function() {
        const chartContainer = document.querySelector('#hourlyChart').closest('.bg-gradient-to-br');
        const modal = document.getElementById('placeModal');
        
        if (!isChartFullscreen) {
            // Passer en plein écran
            chartContainer.style.position = 'fixed';
            chartContainer.style.top = '0';
            chartContainer.style.left = '0';
            chartContainer.style.width = '100vw';
            chartContainer.style.height = '100vh';
            chartContainer.style.zIndex = '9999';
            chartContainer.style.borderRadius = '0';
            chartContainer.style.padding = '2rem';
            
            const btn = event.target.closest('button');
            btn.innerHTML = '<i class="fas fa-compress mr-1"></i>';
            
            isChartFullscreen = true;
        } else {
            // Sortir du plein écran
            chartContainer.style.position = '';
            chartContainer.style.top = '';
            chartContainer.style.left = '';
            chartContainer.style.width = '';
            chartContainer.style.height = '500px';
            chartContainer.style.zIndex = '';
            chartContainer.style.borderRadius = '';
            chartContainer.style.padding = '';
            
            const btn = event.target.closest('button');
            btn.innerHTML = '<i class="fas fa-expand mr-1"></i>';
            
            isChartFullscreen = false;
        }
        
        // Redimensionner le graphique
        if (hourlyChart) {
            setTimeout(() => {
                hourlyChart.resize();
            }, 100);
        }
    }

    window.exportChart = function() {
        if (!hourlyChart) return;
        
        const canvas = hourlyChart.canvas;
        const url = canvas.toDataURL('image/png');
        
        const link = document.createElement('a');
        link.download = `graphique-${currentModalPlaceId}-${new Date().toISOString().split('T')[0]}.png`;
        link.href = url;
        link.click();
        
        showSuccessMessage('Graphique exporté avec succès !');
    }

    // Événements des filtres
    document.addEventListener('DOMContentLoaded', function() {
        // Filtre de temps
        const timeFilter = document.getElementById('chartTimeFilter');
        if (timeFilter) {
            timeFilter.addEventListener('change', function() {
                if (currentModalPlaceId) {
                    loadPlaceHourlyData(currentModalPlaceId);
                }
            });
        }
        
        // Filtre de bureau
        const bureauFilter = document.getElementById('chartBureauFilter');
        if (bureauFilter) {
            bureauFilter.addEventListener('change', function() {
                if (chartData) {
                    renderHourlyChart(chartData);
                }
            });
        }
    });

    // Fonction pour appliquer les filtres
    window.applyFilters = function() {
        const startTimeEl = document.getElementById('startTime');
        const endTimeEl = document.getElementById('endTime');
        const regionEl = document.getElementById('regionFilter');
        const startTime = startTimeEl ? startTimeEl.value : null;
        const endTime = endTimeEl ? endTimeEl.value : null;
        const region = regionEl ? regionEl.value : null;

        const params = new URLSearchParams();
        if (startTime) params.set('start_time', startTime);
        if (endTime) params.set('end_time', endTime);
        if (region) params.set('region_id', region);

        fetch(`/realtime/filter?${params.toString()}`)
        .then(response => response.json())
        .then(data => {
            updateFilteredData(data);
        })
        .catch(error => {
            console.error('Erreur lors du filtrage:', error);
        });
    };

    // Fonction pour mettre à jour les données filtrées
    function updateFilteredData(data) {
        // Mettre à jour le tableau des comptages
        const tableBody = document.getElementById('recentCountsTable');
        tableBody.innerHTML = '';

        if (data.counts && data.counts.length > 0) {
            data.counts.forEach(count => {
                const row = document.createElement('tr');
                row.className = 'hover:bg-gray-50';
                row.innerHTML = `
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        ${new Date(count.counted_at).toLocaleString('fr-FR')}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        ${count.voting_office.name}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        ${count.voting_office.voting_place.name}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        ${count.voting_office.voting_place.commune.sous_prefecture.department.region.name}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        ${count.counted_by.name}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-xs sm:text-sm font-medium text-gray-900">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            +${count.count_value}
                        </span>
                    </td>
                `;
                tableBody.appendChild(row);
            });
        } else {
            tableBody.innerHTML = `
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                        <i class="fas fa-inbox text-4xl mb-3"></i>
                        <p>Aucun comptage trouvé pour cette période</p>
                    </td>
                </tr>
            `;
        }
    }


    // Fonction pour exporter les données
    window.exportData = function() {
        const startTimeEl = document.getElementById('startTime');
        const endTimeEl = document.getElementById('endTime');
        const regionEl = document.getElementById('regionFilter');
        const startTime = startTimeEl ? startTimeEl.value : null;
        const endTime = endTimeEl ? endTimeEl.value : null;
        const region = regionEl ? regionEl.value : null;

        const params = new URLSearchParams();
        if (startTime) params.set('start_time', startTime);
        if (endTime) params.set('end_time', endTime);
        if (region) params.set('region_id', region);

        window.open(`/realtime/export?${params.toString()}`, '_blank');
    };

    // Fonction pour actualiser les données
    window.refreshData = function() {
        location.reload();
    };

    // Mise à jour automatique toutes les 30 secondes
    setInterval(function() {
        fetch('/realtime/filter')
        .then(response => response.json())
        .then(data => {
            // Mettre à jour les statistiques générales
            if (data.stats) {
                document.getElementById('totalToday').textContent = data.stats.total_counts || 0;
            }
        })
        .catch(error => console.error('Erreur lors de la mise à jour:', error));
    }, 30000);

})();
</script>
@endpush
@endsection
