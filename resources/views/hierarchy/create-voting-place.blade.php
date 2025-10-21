@extends('layouts.dashboard-v2')

@section('title', 'Créer un lieu de vote - ' . $commune->name)

@section('content')
<div class="space-y-3 sm:space-y-4 sm:space-y-6">
    <!-- En-tête avec breadcrumb -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <nav class="flex mb-3 sm:mb-4" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="{{ route('hierarchy.index') }}" class="text-gray-700 hover:text-blue-600">
                            <i class="fas fa-home mr-1 sm:mr-2"></i>Hiérarchie
                        </a>
                    </li>
                    @if($commune->sousPrefecture)
                        @if($commune->sousPrefecture->department)
                            @if($commune->sousPrefecture->department->region)
                            <li>
                                <div class="flex items-center">
                                    <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                                    <a href="{{ route('hierarchy.regions.show', $commune->sousPrefecture->department->region) }}" class="text-gray-700 hover:text-blue-600">{{ $commune->sousPrefecture->department->region->name }}</a>
                                </div>
                            </li>
                            @endif
                            <li>
                                <div class="flex items-center">
                                    <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                                    <a href="{{ route('hierarchy.departments.show', $commune->sousPrefecture->department) }}" class="text-gray-700 hover:text-blue-600">{{ $commune->sousPrefecture->department->name }}</a>
                                </div>
                            </li>
                        @endif
                        <li>
                            <div class="flex items-center">
                                <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                                <a href="{{ route('hierarchy.sous-prefectures.show', $commune->sousPrefecture) }}" class="text-gray-700 hover:text-blue-600">{{ $commune->sousPrefecture->name }}</a>
                            </div>
                        </li>
                    @endif
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <a href="{{ route('hierarchy.communes.show', $commune) }}" class="text-gray-700 hover:text-blue-600">{{ $commune->name }}</a>
                        </div>
                    </li>
                    <li aria-current="page">
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <span class="text-gray-500">Nouveau lieu de vote</span>
                        </div>
                    </li>
                </ol>
            </nav>
            
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Créer un lieu de vote</h1>
            <p class="mt-2 text-gray-600">
                Commune: {{ $commune->name }}
                @if($commune->sousPrefecture && $commune->sousPrefecture->department)
                    - {{ $commune->sousPrefecture->department->name }}
                @endif
            </p>
        </div>
        
        <div class="mt-4 sm:mt-0 flex flex-wrap gap-2 sm:gap-3">
            <a href="{{ route('hierarchy.communes.show', $commune) }}" 
               class="flex items-center px-4 py-2 text-gray-600 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors duration-200">
                <i class="fas fa-arrow-left mr-1 sm:mr-2"></i>Retour à la commune
            </a>
        </div>
    </div>

    <!-- Formulaire de création -->
    <div class="metro-card">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-sm sm:text-xl font-semibold text-gray-900 flex items-center">
                <i class="fas fa-map-marker-alt text-red-600 mr-3"></i>
                Informations du lieu de vote
            </h2>
        </div>
        
        <form action="{{ route('hierarchy.communes.voting-places.store', $commune) }}" method="POST" class="p-3 sm:p-4 sm:p-6">
            @csrf
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 sm:gap-3 sm:p-4 sm:p-6">
                <!-- Nom du lieu de vote -->
                <div class="md:col-span-2">
                    <label for="name" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                        Nom du lieu de vote <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           id="name" 
                           name="name" 
                           value="{{ old('name') }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors duration-200 @error('name') border-red-500 @enderror"
                           placeholder="Ex: École Primaire Centrale"
                           required>
                    @error('name')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Adresse -->
                <div class="md:col-span-2">
                    <label for="address" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                        Adresse complète <span class="text-red-500">*</span>
                    </label>
                    <textarea id="address" 
                              name="address" 
                              rows="3"
                              class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors duration-200 @error('address') border-red-500 @enderror"
                              placeholder="Ex: Rue de la Paix, Quartier Centre"
                              required>{{ old('address') }}</textarea>
                    @error('address')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Élection -->
                <div class="md:col-span-2">
                    <label for="election_id" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                        Élection <span class="text-red-500">*</span>
                    </label>
                    <select id="election_id" 
                            name="election_id"
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors duration-200 @error('election_id') border-red-500 @enderror"
                            required>
                        <option value="">Sélectionner une élection</option>
                        @foreach($elections as $election)
                            <option value="{{ $election->id }}" {{ old('election_id') == $election->id ? 'selected' : '' }}>
                                {{ $election->name }} ({{ $election->start_date->format('d/m/Y') }} - {{ $election->end_date->format('d/m/Y') }})
                            </option>
                        @endforeach
                    </select>
                    @error('election_id')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Latitude -->
                <div>
                    <label for="latitude" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                        Latitude
                    </label>
                    <input type="number" 
                           id="latitude" 
                           name="latitude" 
                           value="{{ old('latitude') }}"
                           step="any"
                           min="-90"
                           max="90"
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors duration-200 @error('latitude') border-red-500 @enderror"
                           placeholder="Ex: 5.3599">
                    @error('latitude')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Longitude -->
                <div>
                    <label for="longitude" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                        Longitude
                    </label>
                    <input type="number" 
                           id="longitude" 
                           name="longitude" 
                           value="{{ old('longitude') }}"
                           step="any"
                           min="-180"
                           max="180"
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors duration-200 @error('longitude') border-red-500 @enderror"
                           placeholder="Ex: -4.0083">
                    @error('longitude')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Description -->
                <div class="md:col-span-2">
                    <label for="description" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                        Description (optionnel)
                    </label>
                    <textarea id="description" 
                              name="description" 
                              rows="3"
                              class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors duration-200 @error('description') border-red-500 @enderror"
                              placeholder="Informations supplémentaires sur le lieu de vote">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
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
                            Lieu de vote actif
                        </label>
                    </div>
                </div>
            </div>

            <!-- Boutons d'action -->
            <div class="flex justify-end space-x-4 mt-8 pt-6 border-t border-gray-200">
                <a href="{{ route('hierarchy.communes.show', $commune) }}" 
                   class="px-6 py-3 border border-gray-300 rounded-xl text-gray-700 hover:bg-gray-50 transition-colors duration-200">
                    Annuler
                </a>
                <button type="submit" 
                        class="px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-medium rounded-xl transition-colors duration-200">
                    <i class="fas fa-save mr-1 sm:mr-2"></i>Créer le lieu de vote
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
