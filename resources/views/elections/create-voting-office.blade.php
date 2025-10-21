@extends('layouts.dashboard-v2')

@section('title', 'Créer un bureau de vote - ' . $votingPlace->name)

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- En-tête avec breadcrumb -->
    <div class="mb-8">
        <nav class="flex mb-3 sm:mb-4" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="{{ route('dashboard') }}" class="text-gray-700 hover:text-blue-600">
                        <i class="fas fa-home mr-1 sm:mr-2"></i>Tableau de bord
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                        <a href="{{ route('elections.show', $election) }}" class="text-gray-700 hover:text-blue-600">{{ $election->name }}</a>
                    </div>
                </li>
                <li>
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                        <a href="{{ route('elections.voting-places', $election) }}" class="text-gray-700 hover:text-blue-600">Lieux de vote</a>
                    </div>
                </li>
                <li>
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                        <a href="{{ route('elections.voting-offices', $election, ['voting_place_id' => $votingPlace->id]) }}" class="text-gray-700 hover:text-blue-600">{{ $votingPlace->name }}</a>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                        <span class="text-gray-500">Créer un bureau</span>
                    </div>
                </li>
            </ol>
        </nav>
        
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Créer un bureau de vote</h1>
                <p class="mt-2 text-gray-600">Lieu de vote: {{ $votingPlace->name }} - Élection: {{ $election->name }}</p>
            </div>
            
            <a href="{{ route('elections.voting-offices', $election, ['voting_place_id' => $votingPlace->id]) }}" 
               class="flex items-center px-4 py-2 text-gray-600 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors duration-200">
                <i class="fas fa-arrow-left mr-1 sm:mr-2"></i>Retour aux bureaux
            </a>
        </div>
    </div>

    <!-- Formulaire de création -->
    <div class="metro-card">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-sm sm:text-xl font-semibold text-gray-900 flex items-center">
                <i class="fas fa-vote-yea text-blue-600 mr-3"></i>
                Informations du bureau de vote
            </h2>
        </div>
        
        <form action="{{ route('elections.voting-offices.store', $election) }}" method="POST" class="p-3 sm:p-4 sm:p-6">
            @csrf
            
            <!-- Champ caché pour le lieu de vote -->
            <input type="hidden" name="voting_place_id" value="{{ $votingPlace->id }}">
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 sm:gap-3 sm:p-4 sm:p-6">
                <!-- Nom du bureau -->
                <div class="md:col-span-2">
                    <label for="name" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-vote-yea text-blue-600 mr-1 sm:mr-2"></i>Nom du bureau de vote *
                    </label>
                    <input type="text" 
                           id="name" 
                           name="name" 
                           value="{{ old('name') }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 @error('name') border-red-500 @enderror"
                           placeholder="Ex: Bureau 1, Bureau A..."
                           required>
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Code du bureau -->
                <div>
                    <label for="code" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-hashtag text-blue-600 mr-1 sm:mr-2"></i>Code du bureau
                    </label>
                    <input type="text" 
                           id="code" 
                           name="code" 
                           value="{{ old('code') }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 @error('code') border-red-500 @enderror"
                           placeholder="Ex: B001, A, 001...">
                    @error('code')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Nombre maximum d'électeurs -->
                <div>
                    <label for="max_voters" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-users text-blue-600 mr-1 sm:mr-2"></i>Capacité maximale (électeurs)
                    </label>
                    <input type="number" 
                           id="max_voters" 
                           name="max_voters" 
                           value="{{ old('max_voters') }}"
                           min="1"
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 @error('max_voters') border-red-500 @enderror"
                           placeholder="Ex: 500">
                    @error('max_voters')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Nombre d'électeurs inscrits -->
                <div>
                    <label for="registered_voters" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-user-check text-blue-600 mr-1 sm:mr-2"></i>Électeurs inscrits
                    </label>
                    <input type="number" 
                           id="registered_voters" 
                           name="registered_voters" 
                           value="{{ old('registered_voters') }}"
                           min="0"
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 @error('registered_voters') border-red-500 @enderror"
                           placeholder="Ex: 450">
                    @error('registered_voters')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Statut -->
                <div>
                    <label for="is_active" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-toggle-on text-blue-600 mr-1 sm:mr-2"></i>Statut
                    </label>
                    <select id="is_active" 
                            name="is_active"
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 @error('is_active') border-red-500 @enderror">
                        <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>Actif</option>
                        <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Inactif</option>
                    </select>
                    @error('is_active')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Description -->
                <div class="md:col-span-2">
                    <label for="description" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-align-left text-blue-600 mr-1 sm:mr-2"></i>Description
                    </label>
                    <textarea id="description" 
                              name="description" 
                              rows="4"
                              class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 @error('description') border-red-500 @enderror"
                              placeholder="Description du bureau de vote...">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <!-- Informations contextuelles -->
            <div class="mt-6 p-3 sm:p-4 bg-gray-50 rounded-xl">
                <h3 class="text-xs sm:text-sm font-medium text-gray-700 mb-2">Informations contextuelles</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 sm:gap-3 sm:p-4 text-xs sm:text-sm text-gray-600">
                    <div>
                        <span class="font-medium">Élection:</span> {{ $election->name }}
                    </div>
                    <div>
                        <span class="font-medium">Lieu de vote:</span> {{ $votingPlace->name }}
                    </div>
                    <div>
                        <span class="font-medium">Commune:</span> {{ $votingPlace->commune ? $votingPlace->commune->name : 'N/A' }}
                    </div>
                    <div>
                        <span class="font-medium">Sous-préfecture:</span> 
                        @if($votingPlace->sousPrefecture)
                            {{ $votingPlace->sousPrefecture->name }}
                        @elseif($votingPlace->commune && $votingPlace->commune->sousPrefecture)
                            {{ $votingPlace->commune->sousPrefecture->name }}
                        @else
                            N/A
                        @endif
                    </div>
                </div>
            </div>
            
            <!-- Boutons d'action -->
            <div class="flex items-center justify-end space-x-4 mt-8 pt-6 border-t border-gray-200">
                <a href="{{ route('elections.voting-offices', $election, ['voting_place_id' => $votingPlace->id]) }}" 
                   class="px-6 py-3 text-gray-600 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors duration-200">
                    Annuler
                </a>
                <button type="submit" 
                        class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-xl transition-colors duration-200 flex items-center">
                    <i class="fas fa-save mr-1 sm:mr-2"></i>Créer le bureau
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
