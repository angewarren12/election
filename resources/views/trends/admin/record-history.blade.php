@extends('layouts.dashboard-v2')

@section('title', 'Historique de l\'Enregistrement - ' . $trendRecord->votingOffice->name)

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
                                <i class="fas fa-history text-white text-2xl"></i>
                            </div>
                            <div>
                                <h1 class="text-3xl font-bold text-white mb-2">Historique de l'Enregistrement</h1>
                                <p class="text-blue-100">{{ $trendRecord->votingOffice->name }}</p>
                                <p class="text-blue-100 text-sm">{{ $trendRecord->votingOffice->votingPlace->name }}</p>
                            </div>
                        </div>
                        <div class="flex flex-wrap gap-3">
                            <a href="{{ route('trends.admin.show', $trendRecord->request) }}" 
                               class="px-4 py-2 bg-white bg-opacity-20 hover:bg-opacity-30 text-white rounded-xl font-medium transition-all duration-200 flex items-center">
                                <i class="fas fa-arrow-left mr-2"></i>Retour à la Demande
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Informations du bureau -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="metro-card p-6">
                <p class="text-sm text-gray-600 mb-2">Bureau de Vote</p>
                <p class="text-xl font-bold text-gray-900">{{ $trendRecord->votingOffice->name }}</p>
                <p class="text-sm text-gray-500">{{ $trendRecord->votingOffice->code ?? 'N/A' }}</p>
            </div>

            <div class="metro-card p-6">
                <p class="text-sm text-gray-600 mb-2">Lieu de Vote</p>
                <p class="text-xl font-bold text-gray-900">{{ $trendRecord->votingOffice->votingPlace->name }}</p>
                <p class="text-sm text-gray-500">{{ $trendRecord->votingOffice->votingPlace->commune->name }}</p>
            </div>

            <div class="metro-card p-6">
                <p class="text-sm text-gray-600 mb-2">Demande</p>
                <p class="text-lg font-bold text-gray-900">{{ $trendRecord->request->description }}</p>
                <p class="text-sm text-gray-500">{{ $trendRecord->request->target_date->format('d/m/Y') }} à {{ $trendRecord->request->target_hour->format('H:i') }}</p>
            </div>
        </div>

        <!-- État actuel -->
        <div class="metro-card p-6 mb-8">
            <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-info-circle text-blue-600 mr-3"></i>
                État Actuel
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="bg-blue-50 rounded-lg p-4">
                    <p class="text-sm text-blue-600 mb-1">Votants Actuels</p>
                    <p class="text-3xl font-bold text-blue-800">{{ $trendRecord->voters_count }}</p>
                </div>
                <div class="bg-green-50 rounded-lg p-4">
                    <p class="text-sm text-green-600 mb-1">Enregistré par</p>
                    <p class="text-lg font-bold text-green-800">{{ $trendRecord->recordedBy->name }}</p>
                    <p class="text-xs text-green-600">{{ $trendRecord->recorder_role_name }}</p>
                </div>
                <div class="bg-purple-50 rounded-lg p-4">
                    <p class="text-sm text-purple-600 mb-1">Date d'enregistrement</p>
                    <p class="text-lg font-bold text-purple-800">{{ $trendRecord->recorded_at->format('d/m/Y') }}</p>
                    <p class="text-xs text-purple-600">{{ $trendRecord->recorded_at->format('H:i') }}</p>
                </div>
                <div class="bg-orange-50 rounded-lg p-4">
                    <p class="text-sm text-orange-600 mb-1">Dernière modification</p>
                    @if($trendRecord->last_updated_at)
                        <p class="text-lg font-bold text-orange-800">{{ $trendRecord->last_updated_at->format('d/m/Y') }}</p>
                        <p class="text-xs text-orange-600">par {{ $trendRecord->lastUpdatedBy->name }}</p>
                    @else
                        <p class="text-lg font-bold text-orange-800">Aucune</p>
                    @endif
                </div>
            </div>
            @if($trendRecord->notes)
                <div class="mt-4 p-4 bg-gray-50 rounded-lg">
                    <p class="text-sm text-gray-600 mb-1">Notes actuelles :</p>
                    <p class="text-gray-800">{{ $trendRecord->notes }}</p>
                </div>
            @endif
        </div>

        <!-- Historique des modifications -->
        <div class="metro-card overflow-hidden">
            <div class="bg-gradient-to-r from-purple-50 to-pink-50 px-6 py-4 border-b border-gray-200">
                <h3 class="text-xl font-bold text-gray-900 flex items-center">
                    <i class="fas fa-history text-purple-600 mr-3"></i>
                    Historique des Modifications ({{ $trendRecord->history->count() }})
                </h3>
            </div>

            @if($trendRecord->history->count() > 0)
                <div class="p-6">
                    <div class="space-y-4">
                        @foreach($trendRecord->history->sortByDesc('created_at') as $historyEntry)
                            <div class="flex items-start p-4 rounded-lg {{ $historyEntry->action_type === 'created' ? 'bg-green-50 border border-green-200' : 'bg-yellow-50 border border-yellow-200' }}">
                                <div class="mr-4 text-2xl {{ $historyEntry->action_type === 'created' ? 'text-green-600' : 'text-yellow-600' }}">
                                    <i class="fas fa-{{ $historyEntry->action_type === 'created' ? 'plus-circle' : 'edit' }}"></i>
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center justify-between mb-2">
                                        <h4 class="font-bold text-gray-900">
                                            {{ $historyEntry->action_type === 'created' ? 'Création de l\'enregistrement' : 'Modification de l\'enregistrement' }}
                                        </h4>
                                        <span class="text-sm text-gray-500">{{ $historyEntry->created_at->format('d/m/Y H:i') }}</span>
                                    </div>
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-3">
                                        <div>
                                            <p class="text-sm text-gray-600 mb-1">Modifié par :</p>
                                            <p class="font-semibold text-gray-900">{{ $historyEntry->modifiedBy->name }}</p>
                                            <p class="text-xs text-gray-500">{{ $historyEntry->modifier_role_name }} (Niveau {{ $historyEntry->hierarchy_level }})</p>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-600 mb-1">Date d'enregistrement :</p>
                                            <p class="font-semibold text-gray-900">{{ $historyEntry->recorded_at->format('d/m/Y H:i') }}</p>
                                        </div>
                                    </div>
                                    
                                    <div class="bg-white rounded-lg p-3 mb-3">
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <div>
                                                <p class="text-sm text-gray-600 mb-1">Nombre de votants :</p>
                                                @if($historyEntry->action_type === 'updated' && $historyEntry->previous_voters_count !== null)
                                                    <div class="flex items-center">
                                                        <span class="text-red-600 line-through mr-2">{{ $historyEntry->previous_voters_count }}</span>
                                                        <i class="fas fa-arrow-right text-gray-400 mr-2"></i>
                                                        <span class="text-green-600 font-bold text-xl">{{ $historyEntry->voters_count }}</span>
                                                    </div>
                                                @else
                                                    <span class="text-green-600 font-bold text-xl">{{ $historyEntry->voters_count }}</span>
                                                @endif
                                            </div>
                                            <div>
                                                <p class="text-sm text-gray-600 mb-1">Notes :</p>
                                                @if($historyEntry->action_type === 'updated' && $historyEntry->previous_notes !== $historyEntry->notes)
                                                    <div class="text-xs">
                                                        @if($historyEntry->previous_notes)
                                                            <p class="text-red-600 line-through mb-1">{{ $historyEntry->previous_notes }}</p>
                                                        @endif
                                                        <p class="text-gray-800 font-medium">{{ $historyEntry->notes ?: 'Aucune note' }}</p>
                                                    </div>
                                                @else
                                                    <p class="text-gray-800">{{ $historyEntry->notes ?: 'Aucune note' }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="p-12 text-center">
                    <i class="fas fa-history text-gray-400 text-4xl mb-4"></i>
                    <p class="text-gray-600">Aucun historique disponible pour cet enregistrement</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
