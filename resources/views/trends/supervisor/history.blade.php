@extends('layouts.dashboard-v2')

@section('title', 'Historique des Tendances')

@section('page-title', 'Historique des Tendances')
@section('page-description', 'Consultez vos enregistrements de tendances d\'affluence')

@section('page-actions')
<a href="{{ route('trends.supervisor.dashboard') }}" 
   class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors duration-200 flex items-center gap-2">
    <i class="fas fa-arrow-left"></i>
    Retour au Dashboard
</a>
@endsection

@section('content')
<div class="container mx-auto px-4">

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    <!-- Statistiques personnelles -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <i class="fas fa-chart-line text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Enregistrements</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $records->total() }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <i class="fas fa-vote-yea text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Votants</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $records->sum('voters_count') }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                    <i class="fas fa-building text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Bureaux Couverts</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $records->pluck('voting_office_id')->unique()->count() }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-orange-100 text-orange-600">
                    <i class="fas fa-calendar text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Demandes Traitées</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $records->pluck('request_id')->unique()->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des enregistrements -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900 flex items-center">
                <i class="fas fa-history text-gray-600 mr-3"></i>
                Mes Enregistrements ({{ $records->total() }})
            </h3>
        </div>
        
        @if($records->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Date/Heure
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Bureau de Vote
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Votants
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Demande
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Notes
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($records as $record)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">
                                {{ $record->recorded_at->format('d/m/Y') }}
                            </div>
                            <div class="text-sm text-gray-500">
                                {{ $record->recorded_at->format('H:i') }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $record->votingOffice->name }}</div>
                            <div class="text-sm text-gray-500">{{ $record->votingOffice->votingPlace->name }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $record->voters_count }} votants</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900 max-w-xs truncate" title="{{ $record->request->description }}">
                                {{ $record->request->description }}
                            </div>
                            <div class="text-xs text-gray-500">
                                {{ $record->request->target_date->format('d/m/Y') }} à {{ $record->request->target_hour->format('H:i') }}
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @if($record->notes)
                            <div class="text-sm text-gray-900 max-w-xs truncate" title="{{ $record->notes }}">
                                {{ $record->notes }}
                            </div>
                            @else
                            <span class="text-sm text-gray-400">Aucune note</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $records->links() }}
        </div>
        @else
        <div class="px-6 py-12 text-center">
            <i class="fas fa-chart-line text-gray-400 text-4xl mb-4"></i>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Aucun enregistrement trouvé</h3>
            <p class="text-gray-500 mb-4">Vous n'avez pas encore enregistré de tendances d'affluence.</p>
            <a href="{{ route('trends.supervisor.dashboard') }}" 
               class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors duration-200">
                Retour au Dashboard
            </a>
        </div>
        @endif
    </div>
</div>
@endsection
















