@extends('layouts.dashboard-v2')

@section('title', 'Créer un lieu de vote')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- En-tête -->
    <div class="bg-gradient-to-r from-red-600 to-orange-600 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center mr-4">
                        <i class="fas fa-map-marker-alt text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl sm:text-3xl font-bold">Créer un lieu de vote</h1>
                        <p class="text-red-100">{{ $election->name }}</p>
                    </div>
                </div>
                <div class="flex flex-wrap gap-2 sm:gap-3">
                    <a href="{{ route('elections.voting-places', $election) }}" 
                       class="px-4 py-2 bg-white bg-opacity-20 hover:bg-opacity-30 text-white rounded-xl font-medium transition-all duration-200 flex items-center">
                        <i class="fas fa-arrow-left mr-1 sm:mr-2"></i>Retour aux lieux de vote
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Contenu principal -->
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Breadcrumb -->
        <nav class="flex mb-8" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="{{ route('elections.index') }}" class="text-gray-700 hover:text-red-600">
                        <i class="fas fa-home mr-1 sm:mr-2"></i>Élections
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                        <a href="{{ route('elections.show', $election) }}" class="text-gray-700 hover:text-red-600">
                            {{ $election->name }}
                        </a>
                    </div>
                </li>
                <li>
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                        <a href="{{ route('elections.voting-places', $election) }}" class="text-gray-700 hover:text-red-600">
                            Lieux de vote
                        </a>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                        <span class="text-gray-500">Créer</span>
                    </div>
                </li>
            </ol>
        </nav>

        <!-- Formulaire -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-sm sm:text-xl font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-map-marker-alt text-red-600 mr-3"></i>
                    Informations du lieu de vote
                </h2>
            </div>
            
            <form action="{{ route('elections.voting-places.store', $election) }}" method="POST" class="p-3 sm:p-4 sm:p-6">
                @csrf
                
                <!-- Champ caché pour l'élection -->
                <input type="hidden" name="election_id" value="{{ $election->id }}">
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 sm:gap-3 sm:p-4 sm:p-6">
                    <!-- Nom du lieu de vote -->
                    <div class="md:col-span-2">
                        <label for="name" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-map-marker-alt text-red-600 mr-1 sm:mr-2"></i>Nom du lieu de vote *
                        </label>
                        <input type="text" 
                               id="name" 
                               name="name" 
                               value="{{ old('name') }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors duration-200 @error('name') border-red-500 @enderror"
                               placeholder="Ex: EPP GANAONI 2"
                               required>
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Adresse -->
                    <div class="md:col-span-2">
                        <label for="address" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-map-marker-alt text-red-600 mr-1 sm:mr-2"></i>Adresse *
                        </label>
                        <textarea id="address" 
                                  name="address" 
                                  rows="3"
                                  class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors duration-200 @error('address') border-red-500 @enderror"
                                  placeholder="Adresse complète du lieu de vote"
                                  required>{{ old('address') }}</textarea>
                        @error('address')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Commune -->
                    <div>
                        <label for="commune_id" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-city text-red-600 mr-1 sm:mr-2"></i>Commune *
                        </label>
                        <select id="commune_id" 
                                name="commune_id"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors duration-200 @error('commune_id') border-red-500 @enderror"
                                required>
                            <option value="">Sélectionner une commune</option>
                            @foreach($communes as $commune)
                                <option value="{{ $commune->id }}" {{ old('commune_id') == $commune->id ? 'selected' : '' }}>
                                    {{ $commune->name }}
                                    @if($commune->sousPrefecture && $commune->sousPrefecture->department)
                                        - {{ $commune->sousPrefecture->department->name }}
                                    @endif
                                </option>
                            @endforeach
                        </select>
                        @error('commune_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Sous-préfecture -->
                    <div>
                        <label for="sous_prefecture_id" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-landmark text-red-600 mr-1 sm:mr-2"></i>Sous-préfecture
                        </label>
                        <select id="sous_prefecture_id" 
                                name="sous_prefecture_id"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors duration-200 @error('sous_prefecture_id') border-red-500 @enderror">
                            <option value="">Sélectionner une sous-préfecture</option>
                            @foreach($sousPrefectures as $sousPrefecture)
                                <option value="{{ $sousPrefecture->id }}" {{ old('sous_prefecture_id') == $sousPrefecture->id ? 'selected' : '' }}>
                                    {{ $sousPrefecture->name }} - {{ $sousPrefecture->department->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('sous_prefecture_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Latitude -->
                    <div>
                        <label for="latitude" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-map-pin text-red-600 mr-1 sm:mr-2"></i>Latitude
                        </label>
                        <input type="number" 
                               id="latitude" 
                               name="latitude" 
                               value="{{ old('latitude') }}"
                               step="any"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors duration-200 @error('latitude') border-red-500 @enderror"
                               placeholder="Ex: 8.0000">
                        @error('latitude')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Longitude -->
                    <div>
                        <label for="longitude" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-map-pin text-red-600 mr-1 sm:mr-2"></i>Longitude
                        </label>
                        <input type="number" 
                               id="longitude" 
                               name="longitude" 
                               value="{{ old('longitude') }}"
                               step="any"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors duration-200 @error('longitude') border-red-500 @enderror"
                               placeholder="Ex: -5.0000">
                        @error('longitude')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="md:col-span-2">
                        <label for="description" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-info-circle text-red-600 mr-1 sm:mr-2"></i>Description
                        </label>
                        <textarea id="description" 
                                  name="description" 
                                  rows="3"
                                  class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors duration-200 @error('description') border-red-500 @enderror"
                                  placeholder="Description du lieu de vote (optionnel)">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Statut actif -->
                    <div class="md:col-span-2">
                        <div class="flex items-center">
                            <input type="checkbox" 
                                   id="is_active" 
                                   name="is_active" 
                                   value="1"
                                   {{ old('is_active', true) ? 'checked' : '' }}
                                   class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300 rounded">
                            <label for="is_active" class="ml-2 block text-sm text-gray-700">
                                <i class="fas fa-check-circle text-green-600 mr-1 sm:mr-2"></i>Lieu de vote actif
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Boutons d'action -->
                <div class="flex justify-end gap-2 sm:gap-3 sm:p-4 mt-8 pt-6 border-t border-gray-200">
                    <a href="{{ route('elections.voting-places', $election) }}" 
                       class="px-6 py-3 text-gray-600 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors duration-200">
                        Annuler
                    </a>
                    <button type="submit" 
                            class="px-6 py-3 bg-red-600 hover:bg-red-700 text-white rounded-xl font-medium transition-colors duration-200">
                        <i class="fas fa-save mr-1 sm:mr-2"></i>Créer le lieu de vote
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
