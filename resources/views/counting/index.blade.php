@extends('layouts.dashboard-v2')

@section('title', 'Comptage des Votants - Election CI')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-blue-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- En-tête -->
        <div class="mb-8">
            <div class="flex flex-col space-y-4">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 flex items-center">
                        <i class="fas fa-calculator text-blue-600 mr-3"></i>
                        Comptage des Votants
                    </h1>
                    <p class="text-gray-600 mt-2">Comptez les votants en temps réel pour chaque bureau de vote</p>
                </div>
                
                <!-- Boutons d'action responsives -->
                <div class="flex flex-col sm:flex-row gap-2 sm:gap-3">
                    @if(auth()->user()->isAdmin())
                    <a href="{{ route('realtime.index') }}" 
                       class="w-full sm:w-auto px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-xl font-medium transition-all duration-200 flex items-center justify-center">
                        <i class="fas fa-chart-line mr-2"></i>
                        <span class="hidden sm:inline">Monitoring</span>
                        <span class="sm:hidden">Monitoring</span>
                    </a>
                    @endif
                    <a href="{{ route('dashboard.v2') }}" 
                       class="w-full sm:w-auto px-4 py-2 bg-white bg-opacity-20 hover:bg-opacity-30 text-gray-700 rounded-xl font-medium transition-all duration-200 flex items-center justify-center">
                        <i class="fas fa-arrow-left mr-2"></i>
                        <span class="hidden sm:inline">Retour au Dashboard</span>
                        <span class="sm:hidden">Dashboard</span>
                    </a>
                    <a href="{{ route('counting.history') }}" 
                       class="w-full sm:w-auto px-4 py-2 bg-white bg-opacity-20 hover:bg-opacity-30 text-gray-700 rounded-xl font-medium transition-all duration-200 flex items-center justify-center">
                        <i class="fas fa-history mr-2"></i>
                        <span class="hidden sm:inline">Historique</span>
                        <span class="sm:hidden">Historique</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Statistiques du superviseur -->
        <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-3 gap-3 sm:gap-4 mb-8">
            <div class="bg-white rounded-xl shadow-sm p-3 sm:p-6 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs sm:text-sm font-medium text-gray-600">Total Aujourd'hui</p>
                        <p class="text-lg sm:text-2xl font-bold text-blue-600" id="totalToday">0</p>
                    </div>
                    <div class="w-8 h-8 sm:w-12 sm:h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-calendar-day text-blue-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-3 sm:p-6 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs sm:text-sm font-medium text-gray-600">Cette Heure</p>
                        <p class="text-lg sm:text-2xl font-bold text-green-600" id="totalCurrentHour">0</p>
                    </div>
                    <div class="w-8 h-8 sm:w-12 sm:h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-clock text-green-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-3 sm:p-6 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs sm:text-sm font-medium text-gray-600">Moyenne/Bureau</p>
                        <p class="text-lg sm:text-2xl font-bold text-orange-600" id="avgPerOffice">0</p>
                    </div>
                    <div class="w-8 h-8 sm:w-12 sm:h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-chart-bar text-orange-600"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Session de comptage -->
        <div class="bg-white rounded-xl shadow-sm p-3 sm:p-6 border border-gray-100 mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg sm:text-xl font-semibold text-gray-900 flex items-center">
                        <i class="fas fa-calendar-check text-green-600 mr-2"></i>
                        {{ $election->name }}
                    </h2>
                    <p class="text-sm text-gray-600 mt-2">
                        Session démarrée le {{ $countSession->start_time->format('d/m/Y à H:i') }}
                    </p>
                </div>
                <span class="px-4 py-2 bg-green-100 text-green-800 rounded-full text-sm font-medium flex items-center">
                    <i class="fas fa-circle text-xs mr-2"></i>
                    Session Active
                </span>
            </div>
        </div>

        <!-- Filtres globaux -->
        <div class="bg-white rounded-xl shadow-sm p-4 sm:p-6 mb-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <!-- Recherche -->
                <div>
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
            </div>
            
            <!-- Bouton Effacer Filtres -->
            <div class="mt-4 flex justify-end">
                <button onclick="clearFilters()" 
                        class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg font-medium transition-all duration-200 flex items-center">
                    <i class="fas fa-times mr-2"></i>Effacer Filtres
                </button>
            </div>
        </div>

        <!-- Liste des lieux de vote -->
        <div class="space-y-4 sm:space-y-6">
            @forelse($votingPlaces as $votingPlace)
            <div class="voting-place-card bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" 
                 data-commune-id="{{ $votingPlace->commune_id ?? '' }}" 
                 data-sous-prefecture-id="{{ $votingPlace->sous_prefecture_id ?? '' }}">
                <!-- En-tête du lieu de vote -->
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-3 sm:px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                <i class="fas fa-building text-blue-600 mr-1 sm:mr-2"></i>
                                {{ $votingPlace->name }}
                            </h3>
                            <p class="text-xs sm:text-sm text-gray-600">
                                @if($votingPlace->commune)
                                    {{ $votingPlace->commune->name }} - {{ $votingPlace->commune->department->region->name }}
                                @elseif($votingPlace->sousPrefecture)
                                    {{ $votingPlace->sousPrefecture->name }} - {{ $votingPlace->sousPrefecture->department->region->name }}
                                @endif
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Liste des bureaux de vote -->
                <div class="p-3 sm:p-4 sm:p-3 sm:p-4 sm:p-6">

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4">
                        @forelse($votingPlace->votingOffices as $office)
                        <div class="bg-gradient-to-br from-white to-gray-50 rounded-xl p-3 sm:p-4 border border-gray-200 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1 office-card" 
                             data-commune-id="{{ $office->votingPlace->commune_id ?? '' }}" 
                             data-sous-prefecture-id="{{ $office->votingPlace->sous_prefecture_id ?? '' }}">
                            <!-- En-tête du bureau -->
                            <div class="flex items-center justify-between mb-3 sm:mb-4">
                                <h4 class="font-semibold text-gray-900 text-lg">Bureau {{ $office->code ?? $office->id }}</h4>
                                <button onclick="showOfficeHistory({{ $office->id }})" 
                                        class="text-blue-600 hover:text-blue-800 text-xs sm:text-sm font-medium flex items-center">
                                    <i class="fas fa-history mr-1"></i>Historique
                                </button>
                            </div>
                            
                            <!-- Total actuel -->
                            <div class="text-center mb-4 sm:mb-6">
                                <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-xl p-3 sm:p-4 text-white">
                                    <div class="text-4xl font-bold mb-1" id="officeTotal_{{ $office->id }}">
                                        {{ $office->today_count ?? 0 }}
                                    </div>
                                    <p class="text-blue-100 text-sm">Total aujourd'hui</p>
                                    <p class="text-xs text-blue-200 mt-1" id="lastCount_{{ $office->id }}">
                                        @if($office->votingCounts && $office->votingCounts->count() > 0)
                                            Mis à jour: {{ $office->votingCounts->first()->counted_at->format('H:i') }}
                                        @else
                                            Mis à jour: --
                                        @endif
                                    </p>
                                </div>
                                
                                <!-- Taux de participation -->
                                <div class="mt-4 grid grid-cols-2 gap-2 sm:gap-3">
                                    <div class="bg-white rounded-lg p-3 border border-gray-200">
                                        <div class="text-sm sm:text-base sm:text-lg font-bold text-gray-900" id="participationRate_{{ $office->id }}">
                                            {{ $office->registered_voters > 0 ? round((($office->today_count ?? 0) / $office->registered_voters) * 100, 1) : 0 }}%
                                        </div>
                                        <p class="text-xs text-gray-500">Taux participation</p>
                                    </div>
                                    <div class="bg-white rounded-lg p-3 border border-gray-200">
                                        <div class="text-sm sm:text-base sm:text-lg font-bold text-gray-900">{{ $office->registered_voters ?? 0 }}</div>
                                        <p class="text-xs text-gray-500">Population électorale</p>
                                    </div>
                                </div>
                                
                                <!-- Barre de progression -->
                                <div class="mt-3">
                                    <div class="w-full bg-gray-200 rounded-full h-2">
                                        <div class="bg-gradient-to-r from-green-500 to-blue-500 h-2 rounded-full transition-all duration-500" 
                                             id="progressBar_{{ $office->id }}"
                                             style="width: {{ $office->registered_voters > 0 ? min((($office->today_count ?? 0) / $office->registered_voters) * 100, 100) : 0 }}%"></div>
                                    </div>
                                    <div class="flex justify-between text-xs text-gray-500 mt-1">
                                        <span>0</span>
                                        <span id="progressText_{{ $office->id }}">{{ $office->registered_voters > 0 ? min((($office->today_count ?? 0) / $office->registered_voters) * 100, 100) : 0 }}%</span>
                                        <span>{{ $office->registered_voters ?? 0 }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Boutons d'ajout rapide -->
                            <div class="mb-3 sm:mb-4">
                                <p class="text-xs sm:text-sm font-medium text-gray-700 mb-3 text-center">⚡ Ajout rapide</p>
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
                            <div class="mb-3 sm:mb-4">
                                <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">🔢 Nouveau total</label>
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
                            <div class="mb-3 sm:mb-4">
                                <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">💬 Notes (optionnel)</label>
                                <textarea id="notes_{{ $office->id }}"
                                          rows="2"
                                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors resize-none"
                                          placeholder="Ajouter des notes..."></textarea>
                            </div>

                            <!-- Bouton d'enregistrement -->
                            <button onclick="saveCount({{ $office->id }})" 
                                    id="saveBtn_{{ $office->id }}"
                                    class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-lg transition-colors duration-200 flex items-center justify-center disabled:bg-gray-400 disabled:cursor-not-allowed">
                                <i class="fas fa-save mr-1 sm:mr-2"></i>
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
                <i class="fas fa-building text-6xl text-gray-300 mb-3 sm:mb-4"></i>
                <h3 class="text-sm sm:text-xl font-semibold text-gray-900 mb-2">Aucun lieu de vote assigné</h3>
                <p class="text-gray-600">Vous n'avez aucun lieu de vote assigné pour cette élection.</p>
            </div>
            @endforelse
        </div>

    </div>
</div>

<!-- Modal pour l'historique des comptages -->
<div id="historyModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 backdrop-blur-sm">
    <div class="flex items-center justify-center min-h-screen p-3 sm:p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-4xl w-full max-h-[90vh] overflow-y-auto transform transition-all duration-300 scale-95 opacity-0" id="historyModalContent">
            <!-- En-tête du modal -->
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-8 py-6 rounded-t-2xl">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-8 h-8 sm:w-10 sm:h-10 sm:w-12 sm:h-12 bg-white bg-opacity-20 rounded-2xl flex items-center justify-center mr-3 sm:mr-4">
                            <i class="fas fa-history text-white text-sm sm:text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-sm sm:text-xl font-bold text-white">Historique des Comptages</h3>
                            <p class="text-blue-100 text-sm" id="historyOfficeName">Bureau de vote</p>
                        </div>
                    </div>
                    <button onclick="closeHistoryModal()" 
                            class="w-8 h-8 sm:w-10 sm:h-10 bg-white bg-opacity-20 hover:bg-opacity-30 rounded-xl flex items-center justify-center text-white transition-all duration-200 hover:scale-110">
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
// Fonctions de filtrage par lieu de vote
function filterByCommune(communeId) {
    const places = document.querySelectorAll('.voting-place-card');
    places.forEach(place => {
        const placeCommuneId = place.getAttribute('data-commune-id');
        if (!communeId || placeCommuneId === communeId) {
            place.style.display = 'block';
        } else {
            place.style.display = 'none';
        }
    });
    
    // Réinitialiser le filtre sous-préfecture
    document.getElementById('sousPrefectureFilter').value = '';
}

function filterBySousPrefecture(sousPrefectureId) {
    const places = document.querySelectorAll('.voting-place-card');
    places.forEach(place => {
        const placeSousPrefectureId = place.getAttribute('data-sous-prefecture-id');
        if (!sousPrefectureId || placeSousPrefectureId === sousPrefectureId) {
            place.style.display = 'block';
        } else {
            place.style.display = 'none';
        }
    });
    
    // Réinitialiser le filtre commune
    document.getElementById('communeFilter').value = '';
}

// Fonction de recherche par nom de lieu de vote
function filterBySearch(searchTerm) {
    const places = document.querySelectorAll('.voting-place-card');
    places.forEach(place => {
        const placeName = place.querySelector('h3').textContent.toLowerCase();
        if (placeName.includes(searchTerm.toLowerCase())) {
            place.style.display = 'block';
        } else {
            place.style.display = 'none';
        }
    });
}

// Fonction pour effacer tous les filtres
function clearFilters() {
    // Réinitialiser tous les filtres
    document.getElementById('searchInput').value = '';
    document.getElementById('communeFilter').value = '';
    document.getElementById('sousPrefectureFilter').value = '';
    
    // Afficher tous les lieux de vote
    const places = document.querySelectorAll('.voting-place-card');
    places.forEach(place => {
        place.style.display = 'block';
    });
}
</script>
@endpush
@endsection

