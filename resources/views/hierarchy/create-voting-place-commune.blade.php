@extends('layouts.dashboard-v2')

@section('title', 'Créer un Lieu de Vote - ' . $commune->name)

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="max-w-2xl mx-auto">
        <div class="space-y-6">
    <!-- En-tête avec breadcrumb -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <nav class="flex mb-4" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="{{ route('hierarchy.index') }}" class="text-gray-700 hover:text-blue-600">
                            <i class="fas fa-home mr-2"></i>Hiérarchie
                        </a>
                    </li>
                    @if($commune->department)
                        @if($commune->department->region)
                        <li>
                            <div class="flex items-center">
                                <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                                <a href="{{ route('hierarchy.regions.show', $commune->department->region) }}" class="text-gray-700 hover:text-blue-600">{{ $commune->department->region->name }}</a>
                            </div>
                        </li>
                        @endif
                        <li>
                            <div class="flex items-center">
                                <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                                <a href="{{ route('hierarchy.departments.show', $commune->department) }}" class="text-gray-700 hover:text-blue-600">{{ $commune->department->name }}</a>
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
                            <span class="text-gray-500">Créer Lieu de Vote</span>
                        </div>
                    </li>
                </ol>
            </nav>
            
            <h1 class="text-3xl font-bold text-gray-900">Créer un Lieu de Vote</h1>
            <p class="mt-2 text-gray-600">Commune: {{ $commune->name }}</p>
            @if($commune->department)
                <p class="mt-1 text-gray-600">Département: {{ $commune->department->name }}</p>
            @endif
            @if($commune->department && $commune->department->region)
                <p class="mt-1 text-gray-600">Région: {{ $commune->department->region->name }}</p>
            @endif
        </div>
        
        <div class="mt-4 sm:mt-0">
            <a href="{{ route('hierarchy.communes.show', $commune) }}" 
               class="flex items-center px-4 py-2 text-gray-600 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors duration-200">
                <i class="fas fa-arrow-left mr-2"></i>Retour à la commune
            </a>
        </div>
    </div>

    <!-- Formulaire de création -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <form action="{{ route('hierarchy.communes.voting-places.store', $commune) }}" method="POST">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Nom du lieu de vote -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                        Nom du lieu de vote <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           id="name" 
                           name="name" 
                           value="{{ old('name') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('name') border-red-500 @enderror"
                           placeholder="Ex: École Primaire Boundiali-Centre"
                           required>
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Adresse -->
                <div>
                    <label for="address" class="block text-sm font-medium text-gray-700 mb-2">
                        Adresse <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           id="address" 
                           name="address" 
                           value="{{ old('address') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('address') border-red-500 @enderror"
                           placeholder="Ex: Quartier Centre, Boundiali"
                           required>
                    @error('address')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
                <!-- Latitude -->
                <div>
                    <label for="latitude" class="block text-sm font-medium text-gray-700 mb-2">
                        Latitude
                    </label>
                    <input type="number" 
                           id="latitude" 
                           name="latitude" 
                           value="{{ old('latitude') }}"
                           step="any"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('latitude') border-red-500 @enderror"
                           placeholder="Ex: 9.5218">
                    @error('latitude')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Longitude -->
                <div>
                    <label for="longitude" class="block text-sm font-medium text-gray-700 mb-2">
                        Longitude
                    </label>
                    <input type="number" 
                           id="longitude" 
                           name="longitude" 
                           value="{{ old('longitude') }}"
                           step="any"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('longitude') border-red-500 @enderror"
                           placeholder="Ex: -2.9400">
                    @error('longitude')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Élection -->
                <div>
                    <label for="election_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Élection <span class="text-red-500">*</span>
                    </label>
                    <select id="election_id" 
                            name="election_id" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('election_id') border-red-500 @enderror"
                            required>
                        <option value="">Sélectionner une élection</option>
                        @foreach($elections as $election)
                        <option value="{{ $election->id }}" {{ old('election_id') == $election->id ? 'selected' : '' }}>
                            {{ $election->name }} ({{ $election->start_date->format('d/m/Y') }} - {{ $election->end_date->format('d/m/Y') }})
                        </option>
                        @endforeach
                    </select>
                    @error('election_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Description -->
            <div class="mt-6">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                    Description
                </label>
                <textarea id="description" 
                          name="description" 
                          rows="4"
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('description') border-red-500 @enderror"
                          placeholder="Description du lieu de vote (optionnel)">{{ old('description') }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Statut actif -->
            <div class="mt-6">
                <div class="flex items-center">
                    <input type="checkbox" 
                           id="is_active" 
                           name="is_active" 
                           value="1"
                           {{ old('is_active', true) ? 'checked' : '' }}
                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                    <label for="is_active" class="ml-2 block text-sm text-gray-900">
                        Lieu de vote actif
                    </label>
                </div>
                <p class="mt-1 text-sm text-gray-500">
                    Un lieu de vote actif peut recevoir des bureaux de vote et participer aux élections.
                </p>
            </div>

            <!-- Boutons d'action -->
            <div class="mt-8 flex justify-end space-x-3">
                <a href="{{ route('hierarchy.communes.show', $commune) }}" 
                   class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors duration-200">
                    Annuler
                </a>
                <button type="submit" 
                        class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors duration-200">
                    <i class="fas fa-save mr-2"></i>Créer le lieu de vote
                </button>
            </div>
        </form>
    </div>
        </div>
    </div>
</div>
@endsection
