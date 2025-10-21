@extends('layouts.dashboard-v2')

@section('title', 'Historique des Comptages - Election CI')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-blue-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- En-tête -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 flex items-center">
                        <i class="fas fa-history text-blue-600 mr-3"></i>
                        Historique des Comptages
                    </h1>
                    <p class="text-gray-600 mt-2">Consultez l'historique de vos comptages</p>
                </div>
                <div class="flex gap-2 sm:gap-3">
                    <a href="{{ route('counting.index') }}" 
                       class="px-4 py-2 bg-white bg-opacity-20 hover:bg-opacity-30 text-gray-700 rounded-xl font-medium transition-all duration-200 flex items-center">
                        <i class="fas fa-calculator mr-1 sm:mr-2"></i>Retour au Comptage
                    </a>
                </div>
            </div>
        </div>

        <!-- Filtres -->
        <div class="bg-white rounded-xl shadow-sm p-3 sm:p-4 sm:p-6 border border-gray-100 mb-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-3 sm:mb-4">Filtres</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2 sm:gap-3 sm:gap-2 sm:gap-3 sm:p-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Date</label>
                    <input type="date" id="filterDate" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Bureau de Vote</label>
                    <select id="filterOffice" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Tous les bureaux</option>
                        @php
                            $uniqueOffices = $votingCounts->whereNotNull('voting_office_id')->unique('voting_office_id');
                        @endphp
                        @foreach($uniqueOffices as $count)
                            @if($count && $count->votingOffice)
                                <option value="{{ $count->voting_office_id }}">{{ $count->votingOffice->name }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end">
                    <button onclick="applyFilters()" 
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-1 sm:py-2 px-3 sm:px-4 rounded-lg transition-colors duration-200">
                        <i class="fas fa-filter mr-1 sm:mr-2"></i>Appliquer
                    </button>
                </div>
            </div>
        </div>

        <!-- Tableau des comptages -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="px-3 sm:px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-table text-gray-600 mr-1 sm:mr-2"></i>
                    Comptages ({{ $votingCounts->total() }})
                </h3>
            </div>
            <div class="overflow-x-auto -mx-4 sm:mx-0">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date/Heure</th>
                            <th class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bureau de Vote</th>
                            <th class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lieu de Vote</th>
                            <th class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Valeur</th>
                            <th class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Session</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200" id="countsTableBody">
                        @forelse($votingCounts as $count)
                        <tr class="hover:bg-gray-50">
                            <td class="px-3 sm:px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $count->counted_at ? $count->counted_at->format('d/m/Y H:i:s') : 'N/A' }}
                            </td>
                            <td class="px-3 sm:px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $count->votingOffice ? $count->votingOffice->name : 'N/A' }}
                            </td>
                            <td class="px-3 sm:px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $count->votingOffice && $count->votingOffice->votingPlace ? $count->votingOffice->votingPlace->name : 'N/A' }}
                            </td>
                            <td class="px-3 sm:px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    +{{ $count->count_value ?? 0 }}
                                </span>
                            </td>
                            <td class="px-3 sm:px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $count->countSession ? $count->countSession->session_name : 'N/A' }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-3 sm:px-6 py-4 text-center text-gray-500">
                                <i class="fas fa-inbox text-4xl mb-3"></i>
                                <p>Aucun comptage trouvé</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($votingCounts->hasPages())
            <div class="px-3 sm:px-6 py-4 border-t border-gray-200">
                {{ $votingCounts->links() }}
            </div>
            @endif
        </div>

    </div>
</div>

@push('scripts')
<script>
function applyFilters() {
    const date = document.getElementById('filterDate').value;
    const office = document.getElementById('filterOffice').value;
    
    // Construire l'URL avec les filtres
    let url = new URL(window.location);
    url.searchParams.delete('page'); // Reset pagination
    
    if (date) {
        url.searchParams.set('date', date);
    } else {
        url.searchParams.delete('date');
    }
    
    if (office) {
        url.searchParams.set('office', office);
    } else {
        url.searchParams.delete('office');
    }
    
    // Rediriger avec les filtres
    window.location.href = url.toString();
}

// Appliquer les filtres actuels depuis l'URL
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    
    if (urlParams.get('date')) {
        document.getElementById('filterDate').value = urlParams.get('date');
    }
    
    if (urlParams.get('office')) {
        document.getElementById('filterOffice').value = urlParams.get('office');
    }
});
</script>
@endpush
@endsection
