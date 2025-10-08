@extends('layouts.dashboard-v2')

@section('title', 'Enregistrer les Tendances')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-blue-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- En-tête -->
        <div class="mb-8">
            <div class="metro-card">
                <div class="bg-gradient-to-r from-orange-600 to-red-600 px-6 py-6 rounded-t-xl">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                        <div class="flex items-center mb-4 lg:mb-0">
                            <div class="w-16 h-16 bg-white bg-opacity-20 rounded-2xl flex items-center justify-center mr-4">
                                <i class="fas fa-edit text-white text-2xl"></i>
                            </div>
                            <div>
                                <h1 class="text-3xl font-bold text-white mb-2">Enregistrer les Tendances</h1>
                                <p class="text-orange-100">{{ $supervisorInfo['role'] === 'region_supervisor' ? 'Superviseur Régional' : ($supervisorInfo['role'] === 'department_supervisor' ? 'Superviseur Départemental' : ($supervisorInfo['role'] === 'sous_prefecture_supervisor' ? 'Superviseur de Sous-Préfecture' : ($supervisorInfo['role'] === 'commune_supervisor' ? 'Superviseur Communal' : ($supervisorInfo['role'] === 'voting_place_supervisor' ? 'Superviseur de Lieu de Vote' : 'Superviseur de Bureau de Vote')))) }}</p>
                            </div>
                        </div>
                        <div class="flex flex-wrap gap-3">
                            <a href="{{ route('trends.supervisor.dashboard') }}" 
                               class="px-4 py-2 bg-white bg-opacity-20 hover:bg-opacity-30 text-white rounded-xl font-medium transition-all duration-200 flex items-center">
                                <i class="fas fa-arrow-left mr-2"></i>Retour
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Messages -->
        @if($errors->any())
        <div class="mb-6 metro-card bg-red-50 border-l-4 border-red-400">
            <div class="px-6 py-4">
                <div class="flex items-center mb-3">
                    <i class="fas fa-exclamation-circle text-red-400 mr-3 text-xl"></i>
                    <h3 class="text-lg font-semibold text-red-800">Erreurs de validation</h3>
                </div>
                <ul class="list-disc list-inside text-red-700 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
        @endif

        <!-- Informations de la demande -->
        <div class="mb-8 metro-card overflow-hidden">
            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-6 py-4 border-b border-gray-200">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-blue-500 rounded-xl flex items-center justify-center mr-3">
                        <i class="fas fa-info-circle text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900">Informations de la Demande</h3>
                </div>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white rounded-xl p-4 border border-gray-100">
                        <p class="text-sm text-gray-600 mb-1">Description</p>
                        <p class="font-semibold text-gray-900">{{ $trendRequest->description }}</p>
                    </div>
                    <div class="bg-white rounded-xl p-4 border border-gray-100">
                        <p class="text-sm text-gray-600 mb-1">Date cible</p>
                        <p class="font-semibold text-gray-900">
                            <i class="fas fa-calendar mr-2 text-blue-500"></i>
                            {{ $trendRequest->target_date->format('d/m/Y') }}
                        </p>
                    </div>
                    <div class="bg-white rounded-xl p-4 border border-gray-100">
                        <p class="text-sm text-gray-600 mb-1">Heure cible</p>
                        <p class="font-semibold text-gray-900">
                            <i class="fas fa-clock mr-2 text-blue-500"></i>
                            {{ $trendRequest->target_hour->format('H:i') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Formulaire -->
        <form action="{{ route('trends.supervisor.store-record', $trendRequest) }}" method="POST">
            @csrf

            <!-- Date/Heure d'enregistrement -->
            <div class="mb-8 metro-card overflow-hidden">
                <div class="bg-gradient-to-r from-purple-50 to-pink-50 px-6 py-4 border-b border-gray-200">
                    <h3 class="text-xl font-bold text-gray-900 flex items-center">
                        <i class="fas fa-calendar-alt text-purple-600 mr-3"></i>
                        Date et Heure d'Enregistrement
                    </h3>
                </div>
                <div class="p-6">
                    <div class="max-w-md">
                        <label for="recorded_at" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-clock text-purple-600 mr-2"></i>
                            Date et heure de l'enregistrement *
                        </label>
                        <input type="datetime-local" 
                               id="recorded_at" 
                               name="recorded_at" 
                               value="{{ old('recorded_at', now()->format('Y-m-d\TH:i')) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors duration-200"
                               required>
                    </div>
                </div>
            </div>

            <!-- Liste des bureaux de vote -->
            <div class="metro-card overflow-hidden">
                <div class="bg-gradient-to-r from-green-50 to-emerald-50 px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xl font-bold text-gray-900 flex items-center">
                            <i class="fas fa-building text-green-600 mr-3"></i>
                            Bureaux de Vote - Votre Zone
                        </h3>
                        <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-bold">
                            {{ $votingOffices->count() }} bureaux
                        </span>
                    </div>
                    <p class="text-sm text-gray-600 mt-3 flex items-start">
                        <i class="fas fa-info-circle text-blue-500 mr-2 mt-0.5"></i>
                        <span>Vous pouvez renseigner uniquement les bureaux dont vous disposez des informations. Les bureaux laissés vides pourront être renseignés par d'autres superviseurs de la hiérarchie.</span>
                    </p>
                </div>

                <div class="p-6">
                    @if($votingOffices->count() > 0)
                        <div class="space-y-4">
                            @foreach($votingOffices->groupBy('votingPlace.name') as $placeName => $offices)
                            <div class="bg-gradient-to-r from-gray-50 to-blue-50 rounded-xl p-5 border border-gray-200">
                                <h4 class="font-bold text-gray-900 text-lg mb-4 flex items-center">
                                    <i class="fas fa-map-marker-alt text-blue-600 mr-2"></i>
                                    {{ $placeName }}
                                </h4>
                                
                                <div class="space-y-3">
                                    @foreach($offices as $office)
                                    @php
                                        $existingRecord = $existingRecords->get($office->id);
                                        $canModify = !$existingRecord || auth()->user()->canModifyTrendRecord($existingRecord);
                                    @endphp
                                    
                                    <div class="bg-white rounded-lg p-4 border-2 {{ $existingRecord ? ($canModify ? 'border-yellow-300' : 'border-red-300') : 'border-green-300' }} shadow-sm">
                                        <div class="flex items-start justify-between mb-3">
                                            <div class="flex-1">
                                                <h5 class="font-semibold text-gray-900 flex items-center">
                                                    <span class="w-8 h-8 bg-blue-500 text-white rounded-full flex items-center justify-center text-sm mr-3">
                                                        {{ $loop->iteration }}
                                                    </span>
                                                    {{ $office->name }}
                                                </h5>
                                                <p class="text-sm text-gray-600 ml-11">
                                                    Code: {{ $office->code ?? 'N/A' }} | 
                                                    Inscrits: {{ $office->registered_voters ?? 0 }}
                                                </p>
                                            </div>
                                            
                                            <!-- Badge de statut -->
                                            <div class="ml-4">
                                                @if($existingRecord)
                                                    @if($canModify)
                                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-yellow-100 text-yellow-800">
                                                            <i class="fas fa-edit mr-1"></i> Modifiable
                                                        </span>
                                                    @else
                                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-800">
                                                            <i class="fas fa-lock mr-1"></i> Verrouillé
                                                        </span>
                                                    @endif
                                                @else
                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-800">
                                                        <i class="fas fa-plus-circle mr-1"></i> Nouveau
                                                    </span>
                                                @endif
                                            </div>
                                        </div>

                                        @if($existingRecord)
                                        <!-- Afficher l'enregistrement existant -->
                                        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-lg p-3 mb-3 border border-blue-200">
                                            <p class="text-xs font-semibold text-blue-800 mb-2">
                                                📊 Enregistrement actuel :
                                            </p>
                                            <div class="grid grid-cols-2 gap-2 text-sm">
                                                <div>
                                                    <span class="text-blue-700">Votants:</span>
                                                    <span class="font-bold text-blue-900">{{ $existingRecord->voters_count }}</span>
                                                </div>
                                                <div>
                                                    <span class="text-blue-700">Enregistré le:</span>
                                                    <span class="font-bold text-blue-900">{{ $existingRecord->recorded_at->format('d/m H:i') }}</span>
                                                </div>
                                            </div>
                                            <div class="mt-2 pt-2 border-t border-blue-200">
                                                <p class="text-xs text-blue-700">
                                                    <i class="fas fa-user mr-1"></i>
                                                    Par: <span class="font-semibold">{{ $existingRecord->recordedBy->name }}</span>
                                                    ({{ $existingRecord->recorder_role_name }})
                                                </p>
                                                @if($existingRecord->last_updated_at)
                                                <p class="text-xs text-blue-700 mt-1">
                                                    <i class="fas fa-history mr-1"></i>
                                                    Modifié: {{ $existingRecord->last_updated_at->format('d/m/Y H:i') }}
                                                    par {{ $existingRecord->lastUpdatedBy->name }}
                                                </p>
                                                @endif
                                            </div>
                                        </div>

                                        @if(!$canModify)
                                        <!-- Message de verrouillage -->
                                        <div class="bg-red-50 border border-red-200 rounded-lg p-3 mb-3">
                                            <p class="text-xs text-red-700 flex items-center">
                                                <i class="fas fa-exclamation-triangle mr-2"></i>
                                                <span><strong>Verrouillé :</strong> Ce bureau a été renseigné par un niveau hiérarchique supérieur. Vous ne pouvez pas le modifier.</span>
                                            </p>
                                        </div>
                                        @endif
                                        @endif

                                        <!-- Champs de saisie (désactivés si verrouillé) -->
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 {{ !$canModify ? 'opacity-50 pointer-events-none' : '' }}">
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                                    <i class="fas fa-users text-green-600 mr-1"></i>
                                                    Nombre de votants <span class="text-gray-500 text-xs">(optionnel)</span>
                                                </label>
                                                <input type="number" 
                                                       name="records[{{ $office->id }}][voters_count]" 
                                                       value="{{ old('records.'.$office->id.'.voters_count', $existingRecord?->voters_count) }}"
                                                       min="0"
                                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                                       placeholder="Ex: 150 (laisser vide si non disponible)"
                                                       {{ !$canModify ? 'disabled' : '' }}>
                                                <input type="hidden" name="records[{{ $office->id }}][voting_office_id]" value="{{ $office->id }}">
                                            </div>

                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                                    <i class="fas fa-sticky-note text-blue-600 mr-1"></i>
                                                    Notes <span class="text-gray-500 text-xs">(optionnel)</span>
                                                </label>
                                                <input type="text" 
                                                       name="records[{{ $office->id }}][notes]" 
                                                       value="{{ old('records.'.$office->id.'.notes', $existingRecord?->notes) }}"
                                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                       placeholder="Observations..."
                                                       {{ !$canModify ? 'disabled' : '' }}>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <!-- Note d'information -->
                        <div class="mt-6 bg-blue-50 border-l-4 border-blue-400 p-4 rounded-r-xl">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-info-circle text-blue-400 text-xl"></i>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-blue-800">Règles hiérarchiques</h3>
                                    <div class="mt-2 text-sm text-blue-700 space-y-1">
                                        <p>✅ Vous pouvez renseigner ou modifier les bureaux de votre zone</p>
                                        <p>🔒 Si un niveau supérieur a déjà enregistré, vous ne pouvez pas modifier</p>
                                        <p>📊 Le nombre de votants doit être non-décroissant dans le temps</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Boutons d'action -->
                        <div class="flex justify-end gap-4 mt-8 pt-6 border-t border-gray-200">
                            <a href="{{ route('trends.supervisor.dashboard') }}" 
                               class="px-6 py-3 text-gray-600 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors duration-200">
                                Annuler
                            </a>
                            <button type="submit" 
                                    class="px-6 py-3 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white rounded-xl font-medium transition-all duration-200 shadow-lg flex items-center">
                                <i class="fas fa-save mr-2"></i>
                                Enregistrer les Tendances
                            </button>
                        </div>
                    @else
                        <div class="text-center py-12">
                            <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-inbox text-gray-400 text-3xl"></i>
                            </div>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">Aucun bureau de vote</h3>
                            <p class="text-gray-600">Vous n'avez aucun bureau de vote assigné dans votre zone.</p>
                        </div>
                    @endif
                </div>
            </div>
        </form>
    </div>
</div>
@endsection


