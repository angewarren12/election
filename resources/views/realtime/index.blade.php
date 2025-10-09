@extends('layouts.dashboard-v2')

@section('title', 'Monitoring Temps Réel - Election CI')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-blue-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- En-tête -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 flex items-center">
                        <i class="fas fa-chart-line text-blue-600 mr-3"></i>
                        Monitoring Temps Réel
                    </h1>
                    <p class="text-gray-600 mt-2">Surveillance en temps réel des comptages d'affluence</p>
                </div>
                <div class="flex gap-3">
                    <button onclick="exportData()" 
                            class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-xl font-medium transition-all duration-200 flex items-center">
                        <i class="fas fa-download mr-2"></i>Exporter
                    </button>
                    <button onclick="refreshData()" 
                            class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-medium transition-all duration-200 flex items-center">
                        <i class="fas fa-sync-alt mr-2"></i>Actualiser
                    </button>
                </div>
            </div>
        </div>

        <!-- Statistiques générales -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total Aujourd'hui</p>
                        <p class="text-2xl font-bold text-blue-600" id="totalToday">{{ number_format($stats['total_today']) }}</p>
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
                        <p class="text-2xl font-bold text-green-600" id="totalCurrentHour">{{ number_format($stats['total_current_hour']) }}</p>
                    </div>
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-clock text-green-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Bureaux Total</p>
                        <p class="text-2xl font-bold text-purple-600">{{ number_format($stats['total_offices']) }}</p>
                    </div>
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-building text-purple-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Superviseurs Actifs</p>
                        <p class="text-2xl font-bold text-yellow-600">{{ number_format($stats['active_supervisors']) }}</p>
                    </div>
                    <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-users text-yellow-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Taux Participation</p>
                        <p class="text-2xl font-bold text-orange-600">{{ $stats['participation_rate'] }}%</p>
                    </div>
                    <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-percentage text-orange-600"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filtres temporels -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 mb-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-filter text-blue-600 mr-2"></i>
                Filtres Temporels
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Début</label>
                    <input type="datetime-local" id="startTime" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Fin</label>
                    <input type="datetime-local" id="endTime" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Région</label>
                    <select id="regionFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Toutes les régions</option>
                        <!-- Options seront chargées dynamiquement -->
                    </select>
                </div>
                <div class="flex items-end">
                    <button onclick="applyFilters()" 
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition-colors duration-200">
                        <i class="fas fa-search mr-2"></i>Filtrer
                    </button>
                </div>
            </div>
        </div>

        <!-- Lieux de vote (cards temps réel) -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 mb-8">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-building text-blue-600 mr-2"></i>
                    Lieux de Vote (Temps Réel)
                </h3>
                <div class="flex items-center gap-3">
                    <input type="text" id="searchPlace" placeholder="Rechercher un lieu..." class="w-64 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>
            <div id="placesGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                <!-- cards générées en JS -->
            </div>
        </div>

        <!-- Modal détail lieu -->
        <div id="placeModal" class="fixed inset-0 bg-black bg-opacity-40 hidden items-start justify-center z-50">
            <div class="bg-white rounded-xl shadow-2xl w-full max-w-3xl mt-16">
                <div class="px-6 py-4 border-b flex items-center justify-between">
                    <div>
                        <h3 class="text-xl font-bold text-gray-900" id="modalPlaceName">Lieu</h3>
                        <p class="text-xs text-gray-500" id="modalPlaceZone"></p>
                    </div>
                    <button onclick="closePlaceModal()" class="text-gray-500 hover:text-gray-700"><i class="fas fa-times text-lg"></i></button>
                </div>
                <div class="p-6">
                    <div id="modalOffices" class="space-y-3 max-h-[60vh] overflow-y-auto">
                        <!-- rows offices -->
                    </div>
                </div>
            </div>
        </div>

        <!-- Sessions actives -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 mb-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-play-circle text-green-600 mr-2"></i>
                Sessions Actives
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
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
                                {{ $count->votingOffice->votingPlace->commune->sousPrefecture->department->region->name }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $count->countedBy->name }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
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
(function() {
    // Chargement et polling des lieux (cards)
    const grid = document.getElementById('placesGrid');
    const searchInput = document.getElementById('searchPlace');
    let pollingTimer;

    function loadPlaces() {
        const params = new URLSearchParams();
        const startTime = document.getElementById('startTime').value;
        const endTime = document.getElementById('endTime').value;
        const region = document.getElementById('regionFilter').value;
        const search = searchInput.value.trim();
        if (startTime) params.set('start_time', startTime);
        if (endTime) params.set('end_time', endTime);
        if (region) params.set('region_id', region);
        if (search) params.set('search', search);

        fetch(`/realtime/api/places?${params.toString()}`)
            .then(r => r.json())
            .then(data => renderPlaces(data.items || []))
            .catch(() => {});
    }

    function renderPlaces(items) {
        grid.innerHTML = '';
        if (!items.length) {
            grid.innerHTML = '<div class="col-span-full text-center py-8 text-gray-500">Aucun lieu trouvé</div>';
            return;
        }
        items.forEach(item => {
            const active = item.last_count_at ? (new Date() - new Date(item.last_count_at)) < 5*60*1000 : false;
            const card = document.createElement('div');
            card.className = 'rounded-lg border ' + (active ? 'border-green-200 bg-green-50' : 'border-gray-200 bg-gray-50') + ' p-4 hover:shadow-md transition-shadow';
            card.innerHTML = `
                <div class="flex items-start justify-between">
                    <div>
                        <h4 class="text-base font-semibold text-gray-900">${item.name}</h4>
                        <p class="text-xs text-gray-600">${item.commune} · ${item.sous_prefecture} · ${item.department} · ${item.region}</p>
                    </div>
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium ${active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-700'}">
                        ${active ? 'Actif' : 'Inactif'}
                    </span>
                </div>
                <div class="mt-4 flex items-end justify-between">
                    <div>
                        <p class="text-sm text-gray-600">Total</p>
                        <p class="text-3xl font-bold text-blue-700">${(item.total || 0).toLocaleString('fr-FR')}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-600">Bureaux actifs</p>
                        <p class="text-lg font-semibold text-gray-900">${item.offices_counted}/${item.total_offices}</p>
                        <p class="text-xs text-gray-500 mt-1">Dernier: ${item.last_count_at ? new Date(item.last_count_at).toLocaleTimeString('fr-FR', {hour:'2-digit',minute:'2-digit',second:'2-digit'}) : '—'}</p>
                        <button data-place-id="${item.id}" class="mt-2 inline-flex items-center px-3 py-1.5 bg-white border rounded-lg text-sm hover:bg-gray-50 show-detail">
                            <i class="fas fa-list mr-2"></i>Détails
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
    searchInput.addEventListener('input', () => {
        loadPlaces();
    });

    // Démarrage
    startPolling();

    // Modal handlers
    window.openPlaceModal = function(placeId) {
        const params = new URLSearchParams();
        const startTime = document.getElementById('startTime').value;
        const endTime = document.getElementById('endTime').value;
        if (startTime) params.set('start_time', startTime);
        if (endTime) params.set('end_time', endTime);
        fetch(`/realtime/api/places/${placeId}?${params.toString()}`)
            .then(r => r.json())
            .then(data => {
                document.getElementById('modalPlaceName').textContent = data.place.name;
                document.getElementById('modalPlaceZone').textContent = `${data.place.commune} · ${data.place.sous_prefecture} · ${data.place.department} · ${data.place.region}`;
                const container = document.getElementById('modalOffices');
                container.innerHTML = '';
                if (!data.offices || !data.offices.length) {
                    container.innerHTML = '<div class="text-center text-gray-500">Aucun bureau trouvé</div>';
                } else {
                    data.offices.forEach(of => {
                        const row = document.createElement('div');
                        row.className = 'flex items-center justify-between border rounded-lg p-3';
                        row.innerHTML = `
                            <div>
                                <div class="text-sm font-semibold text-gray-900">${of.name} <span class="text-xs text-gray-500">(${of.code || ''})</span></div>
                                <div class="text-xs text-gray-500">Dernier: ${of.last_count_at ? new Date(of.last_count_at).toLocaleTimeString('fr-FR', {hour:'2-digit',minute:'2-digit',second:'2-digit'}) : '—'}</div>
                            </div>
                            <div class="text-right">
                                <div class="text-xl font-bold text-blue-700">${(of.total||0).toLocaleString('fr-FR')}</div>
                                <div class="text-xs text-gray-500">Total</div>
                            </div>
                        `;
                        container.appendChild(row);
                    });
                }
                const modal = document.getElementById('placeModal');
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            });
    }

    window.closePlaceModal = function() {
        const modal = document.getElementById('placeModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    // Fonction pour appliquer les filtres
    window.applyFilters = function() {
        const startTime = document.getElementById('startTime').value;
        const endTime = document.getElementById('endTime').value;
        const region = document.getElementById('regionFilter').value;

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
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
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
        const startTime = document.getElementById('startTime').value;
        const endTime = document.getElementById('endTime').value;
        const region = document.getElementById('regionFilter').value;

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
