@extends('layouts.dashboard-v2')

@section('title', 'Créer une commune - ' . $sousPrefecture->name)

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- En-tête avec breadcrumb -->
    <div class="mb-8">
        <nav class="flex mb-3 sm:mb-4" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="{{ route('hierarchy.index') }}" class="text-gray-700 hover:text-blue-600">
                        <i class="fas fa-home mr-1 sm:mr-2"></i>Hiérarchie
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                        <a href="{{ route('hierarchy.regions.show', $sousPrefecture->department->region) }}" class="text-gray-700 hover:text-blue-600">{{ $sousPrefecture->department->region->name }}</a>
                    </div>
                </li>
                <li>
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                        <a href="{{ route('hierarchy.departments.show', $sousPrefecture->department) }}" class="text-gray-700 hover:text-blue-600">{{ $sousPrefecture->department->name }}</a>
                    </div>
                </li>
                <li>
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                        <a href="{{ route('hierarchy.sous-prefectures.show', $sousPrefecture) }}" class="text-gray-700 hover:text-blue-600">{{ $sousPrefecture->name }}</a>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                        <span class="text-gray-500">Créer une commune</span>
                    </div>
                </li>
            </ol>
        </nav>
        
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Créer une commune</h1>
                <p class="mt-2 text-gray-600">Sous-préfecture: {{ $sousPrefecture->name }} - Département: {{ $sousPrefecture->department->name }} - Région: {{ $sousPrefecture->department->region->name }}</p>
            </div>
            
            <a href="{{ route('hierarchy.sous-prefectures.show', $sousPrefecture) }}" 
               class="flex items-center px-4 py-2 text-gray-600 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors duration-200">
                <i class="fas fa-arrow-left mr-1 sm:mr-2"></i>Retour à la sous-préfecture
            </a>
        </div>
    </div>

    <!-- Formulaire de création -->
    <div class="metro-card">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-sm sm:text-xl font-semibold text-gray-900 flex items-center">
                <i class="fas fa-city text-purple-600 mr-3"></i>
                Informations de la commune
            </h2>
        </div>
        
        <form action="{{ route('hierarchy.communes.store') }}" method="POST" class="p-3 sm:p-4 sm:p-6">
            @csrf
            
            <!-- Champs cachés pour le département et la sous-préfecture -->
            <input type="hidden" name="department_id" value="{{ $sousPrefecture->department_id }}">
            <input type="hidden" name="sous_prefecture_id" value="{{ $sousPrefecture->id }}">
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 sm:gap-3 sm:p-4 sm:p-6">
                <!-- Nom de la commune -->
                <div class="md:col-span-2">
                    <label for="name" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-city text-purple-600 mr-1 sm:mr-2"></i>Nom de la commune *
                    </label>
                    <input type="text" 
                           id="name" 
                           name="name" 
                           value="{{ old('name') }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors duration-200 @error('name') border-red-500 @enderror"
                           placeholder="Ex: Commune de..."
                           required>
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Code de la commune -->
                <div>
                    <label for="code" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-code text-purple-600 mr-1 sm:mr-2"></i>Code *
                    </label>
                    <input type="text" 
                           id="code" 
                           name="code" 
                           value="{{ old('code') }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors duration-200 @error('code') border-red-500 @enderror"
                           placeholder="Ex: COM001"
                           required>
                    @error('code')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Statut -->
                <div>
                    <label for="is_active" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-toggle-on text-purple-600 mr-1 sm:mr-2"></i>Statut
                    </label>
                    <select id="is_active" 
                            name="is_active"
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors duration-200 @error('is_active') border-red-500 @enderror">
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
                        <i class="fas fa-align-left text-purple-600 mr-1 sm:mr-2"></i>Description
                    </label>
                    <textarea id="description" 
                              name="description" 
                              rows="4"
                              class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors duration-200 @error('description') border-red-500 @enderror"
                              placeholder="Description de la commune...">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <!-- Informations contextuelles -->
            <div class="mt-6 p-3 sm:p-4 bg-gray-50 rounded-xl">
                <h3 class="text-xs sm:text-sm font-medium text-gray-700 mb-2">Informations contextuelles</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2 sm:gap-3 sm:p-4 text-xs sm:text-sm text-gray-600">
                    <div>
                        <span class="font-medium">Région:</span> {{ $sousPrefecture->department->region->name }}
                    </div>
                    <div>
                        <span class="font-medium">Département:</span> {{ $sousPrefecture->department->name }}
                    </div>
                    <div>
                        <span class="font-medium">Sous-préfecture:</span> {{ $sousPrefecture->name }}
                    </div>
                </div>
            </div>
            
            <!-- Boutons d'action -->
            <div class="flex items-center justify-end space-x-4 mt-8 pt-6 border-t border-gray-200">
                <a href="{{ route('hierarchy.sous-prefectures.show', $sousPrefecture) }}" 
                   class="px-6 py-3 text-gray-600 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors duration-200">
                    Annuler
                </a>
                <button type="submit" 
                        class="px-6 py-3 bg-purple-600 hover:bg-purple-700 text-white font-medium rounded-xl transition-colors duration-200 flex items-center">
                    <i class="fas fa-save mr-1 sm:mr-2"></i>Créer la commune
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
