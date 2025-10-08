@extends('layouts.dashboard-v2')

@section('title', 'Historique Complet - Tendances')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-indigo-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- En-tête -->
        <div class="mb-8">
            <div class="metro-card">
                <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-6 rounded-t-xl">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                        <div class="flex items-center mb-4 lg:mb-0">
                            <div class="w-16 h-16 bg-white bg-opacity-20 rounded-2xl flex items-center justify-center mr-4">
                                <i class="fas fa-history text-white text-2xl"></i>
                            </div>
                            <div>
                                <h1 class="text-3xl font-bold text-white mb-2">Historique Complet</h1>
                                <p class="text-indigo-100">Traçabilité complète des modifications</p>
                            </div>
                        </div>
                        <div class="flex flex-wrap gap-3">
                            <a href="{{ route('trends.admin.show', $trendRequest) }}" 
                               class="px-4 py-2 bg-white bg-opacity-20 hover:bg-opacity-30 text-white rounded-xl font-medium transition-all duration-200 flex items-center">
                                <i class="fas fa-arrow-left mr-2"></i>Retour aux détails
                            </a>
                            <a href="{{ route('trends.admin.index') }}" 
                               class="px-4 py-2 bg-white text-indigo-600 hover:bg-indigo-50 rounded-xl font-medium transition-all duration-200 flex items-center">
                                <i class="fas fa-list mr-2"></i>Liste des demandes
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Informations de la demande -->
        <div class="mb-8 metro-card overflow-hidden">
            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-6 py-4 border-b border-gray-200">
                <h3 class="text-xl font-bold text-gray-900 flex items-center">
                    <i class="fas fa-info-circle text-blue-600 mr-3"></i>
                    Informations de la Demande
                </h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div class="bg-white rounded-xl p-4 border border-gray-100">
                        <p class="text-sm text-gray-600 mb-1">Description</p>
                        <p class="font-semibold text-gray-900">{{ $trendRequest->description }}</p>
                    </div>
                    <div class="bg-white rounded-xl p-4 border border-gray-100">
                        <p class="text-sm text-gray-600 mb-1">Date/Heure cible</p>
                        <p class="font-semibold text-gray-900">
                            {{ $trendRequest->target_date->format('d/m/Y') }} à {{ $trendRequest->target_hour->format('H:i') }}
                        </p>
                    </div>
                    <div class="bg-white rounded-xl p-4 border border-gray-100">
                        <p class="text-sm text-gray-600 mb-1">Demandé par</p>
                        <p class="font-semibold text-gray-900">{{ $trendRequest->requestedBy->name }}</p>
                    </div>
                    <div class="bg-white rounded-xl p-4 border border-gray-100">
                        <p class="text-sm text-gray-600 mb-1">Statut</p>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold
                            {{ $trendRequest->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                            {{ ucfirst($trendRequest->status) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistiques -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="metro-card overflow-hidden">
                <div class="bg-gradient-to-br from-green-500 to-emerald-500 px-6 py-8 text-white">
                    <div class="flex items-center justify-between mb-4">
                        <i class="fas fa-building text-4xl"></i>
                    </div>
                    <p class="text-white text-opacity-90 text-sm font-medium mb-2">Bureaux Renseignés</p>
                    <p class="text-4xl font-bold">{{ $totalOffices }}</p>
                </div>
            </div>

            <div class="metro-card overflow-hidden">
                <div class="bg-gradient-to-br from-blue-500 to-indigo-500 px-6 py-8 text-white">
                    <div class="flex items-center justify-between mb-4">
                        <i class="fas fa-users text-4xl"></i>
                    </div>
                    <p class="text-white text-opacity-90 text-sm font-medium mb-2">Total Votants</p>
                    <p class="text-4xl font-bold">{{ number_format($totalVoters) }}</p>
                </div>
            </div>

            <div class="metro-card overflow-hidden">
                <div class="bg-gradient-to-br from-purple-500 to-pink-500 px-6 py-8 text-white">
                    <div class="flex items-center justify-between mb-4">
                        <i class="fas fa-user-edit text-4xl"></i>
                    </div>
                    <p class="text-white text-opacity-90 text-sm font-medium mb-2">Superviseurs Actifs</p>
                    <p class="text-4xl font-bold">{{ $uniqueModifiers }}</p>
                </div>
            </div>
        </div>

        <!-- Liste des enregistrements -->
        <div class="metro-card overflow-hidden">
            <div class="bg-gradient-to-r from-purple-50 to-pink-50 px-6 py-4 border-b border-gray-200">
                <h3 class="text-xl font-bold text-gray-900 flex items-center">
                    <i class="fas fa-list text-purple-600 mr-3"></i>
                    Enregistrements par Bureau
                </h3>
            </div>

            <div class="p-6">
                @if($records->count() > 0)
                    <div class="space-y-6">
                        @foreach($records as $record)
                        <div class="bg-white rounded-xl border-2 border-gray-200 overflow-hidden hover:shadow-lg transition-all duration-200">
                            <!-- En-tête du bureau -->
                            <div class="bg-gradient-to-r from-gray-50 to-blue-50 px-6 py-4 border-b border-gray-200">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h4 class="font-bold text-gray-900 text-lg flex items-center">
                                            <i class="fas fa-building text-blue-600 mr-2"></i>
                                            {{ $record->votingOffice->name }}
                                        </h4>
                                        <p class="text-sm text-gray-600 mt-1">
                                            <i class="fas fa-map-marker-alt mr-1"></i>
                                            {{ $record->votingOffice->votingPlace->name }}
                                            @if($record->votingOffice->votingPlace->commune)
                                                - {{ $record->votingOffice->votingPlace->commune->name }}
                                                @if($record->votingOffice->votingPlace->commune->sousPrefecture)
                                                    - {{ $record->votingOffice->votingPlace->commune->sousPrefecture->name }}
                                                    @if($record->votingOffice->votingPlace->commune->sousPrefecture->department)
                                                        - {{ $record->votingOffice->votingPlace->commune->sousPrefecture->department->name }}
                                                    @endif
                                                @endif
                                            @endif
                                        </p>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-3xl font-bold text-blue-600">{{ $record->voters_count }}</div>
                                        <p class="text-xs text-gray-600">votants</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Version actuelle -->
                            <div class="p-6 bg-blue-50 border-b-2 border-blue-200">
                                <div class="flex items-center mb-3">
                                    <span class="bg-blue-600 text-white px-3 py-1 rounded-full text-xs font-bold mr-3">
                                        VERSION ACTUELLE
                                    </span>
                                    <span class="text-sm text-blue-700">
                                        <i class="fas fa-clock mr-1"></i>
                                        {{ $record->recorded_at->format('d/m/Y à H:i') }}
                                    </span>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div class="bg-white rounded-lg p-3 border border-blue-200">
                                        <p class="text-xs text-gray-600 mb-1">Nombre de votants</p>
                                        <p class="text-2xl font-bold text-gray-900">{{ $record->voters_count }}</p>
                                    </div>
                                    <div class="bg-white rounded-lg p-3 border border-blue-200">
                                        <p class="text-xs text-gray-600 mb-1">Enregistré par</p>
                                        <p class="font-semibold text-gray-900">{{ $record->recordedBy->name }}</p>
                                        <p class="text-xs text-blue-700">{{ $record->recorder_role_name }}</p>
                                    </div>
                                    @if($record->last_updated_at)
                                    <div class="bg-white rounded-lg p-3 border border-yellow-200">
                                        <p class="text-xs text-gray-600 mb-1">Dernière modification</p>
                                        <p class="font-semibold text-gray-900">{{ $record->lastUpdatedBy->name }}</p>
                                        <p class="text-xs text-yellow-700">{{ $record->last_updater_role_name }}</p>
                                        <p class="text-xs text-gray-500 mt-1">{{ $record->last_updated_at->format('d/m H:i') }}</p>
                                    </div>
                                    @endif
                                </div>

                                @if($record->notes)
                                <div class="mt-3 bg-white rounded-lg p-3 border border-blue-200">
                                    <p class="text-xs text-gray-600 mb-1">Notes</p>
                                    <p class="text-sm text-gray-900">{{ $record->notes }}</p>
                                </div>
                                @endif
                            </div>

                            <!-- Historique -->
                            @if($record->history->count() > 0)
                            <div class="p-6">
                                <h5 class="font-bold text-gray-900 mb-4 flex items-center">
                                    <i class="fas fa-history text-gray-600 mr-2"></i>
                                    Historique des Modifications ({{ $record->history->count() }})
                                </h5>

                                <div class="space-y-3">
                                    @foreach($record->history->sortByDesc('created_at') as $historyEntry)
                                    <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                                        <div class="flex items-start justify-between mb-3">
                                            <div class="flex-1">
                                                <div class="flex items-center gap-2 mb-2">
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-bold
                                                        {{ $historyEntry->action_type === 'created' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                                        <i class="fas fa-{{ $historyEntry->action_type === 'created' ? 'plus' : 'edit' }} mr-1"></i>
                                                        {{ $historyEntry->action_type === 'created' ? 'Création' : 'Modification' }}
                                                    </span>
                                                    <span class="text-xs text-gray-600">
                                                        <i class="fas fa-clock mr-1"></i>
                                                        {{ $historyEntry->created_at->format('d/m/Y à H:i:s') }}
                                                    </span>
                                                </div>

                                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
                                                    <div>
                                                        <p class="text-gray-600">Modifié par:</p>
                                                        <p class="font-semibold text-gray-900">{{ $historyEntry->modifiedBy->name }}</p>
                                                        <p class="text-xs text-gray-600">{{ $historyEntry->modifier_role_name }}</p>
                                                    </div>

                                                    @if($historyEntry->action_type === 'updated')
                                                    <div>
                                                        <p class="text-gray-600">Changement:</p>
                                                        <p class="font-semibold">
                                                            <span class="text-red-600">{{ $historyEntry->previous_voters_count }}</span>
                                                            <i class="fas fa-arrow-right mx-2 text-gray-400"></i>
                                                            <span class="text-green-600">{{ $historyEntry->voters_count }}</span>
                                                            votants
                                                        </p>
                                                    </div>
                                                    @else
                                                    <div>
                                                        <p class="text-gray-600">Valeur initiale:</p>
                                                        <p class="font-semibold text-green-600">{{ $historyEntry->voters_count }} votants</p>
                                                    </div>
                                                    @endif
                                                </div>

                                                @if($historyEntry->notes)
                                                <div class="mt-2 pt-2 border-t border-gray-200">
                                                    <p class="text-xs text-gray-600">Notes: {{ $historyEntry->notes }}</p>
                                                </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            @else
                            <div class="p-6 text-center text-gray-500">
                                <i class="fas fa-info-circle mr-2"></i>
                                Aucune modification historique
                            </div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12">
                        <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-inbox text-gray-400 text-3xl"></i>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Aucun enregistrement</h3>
                        <p class="text-gray-600">Aucune tendance n'a encore été enregistrée pour cette demande.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

