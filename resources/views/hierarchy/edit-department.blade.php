@extends('layouts.dashboard-v2')

@section('title', 'Modifier le Département - ' . $department->name)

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
                            <li>
                                <div class="flex items-center">
                                    <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                                    <a href="{{ route('hierarchy.regions.show', $department->region) }}" class="text-gray-700 hover:text-blue-600">{{ $department->region->name }}</a>
                                </div>
                            </li>
                            <li>
                                <div class="flex items-center">
                                    <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                                    <a href="{{ route('hierarchy.departments') }}" class="text-gray-700 hover:text-blue-600">Départements</a>
                                </div>
                            </li>
                            <li aria-current="page">
                                <div class="flex items-center">
                                    <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                                    <span class="text-gray-500">Modifier</span>
                                </div>
                            </li>
                        </ol>
                    </nav>

                    <h1 class="text-3xl font-bold text-gray-900">Modifier le Département</h1>
                    <p class="mt-2 text-gray-600">{{ $department->name }}</p>
                    <p class="mt-1 text-gray-500">Région: {{ $department->region->name }}</p>
                </div>

                <div class="mt-4 sm:mt-0">
                    <a href="{{ route('hierarchy.departments') }}"
                       class="flex items-center px-4 py-2 text-gray-600 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors duration-200">
                        <i class="fas fa-arrow-left mr-2"></i>Retour aux départements
                    </a>
                </div>
            </div>

            <!-- Formulaire de modification -->
            <div class="metro-card">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-xl font-semibold text-gray-900 flex items-center">
                        <i class="fas fa-map-marked-alt text-blue-600 mr-3"></i>
                        Informations du département
                    </h2>
                </div>

                <form action="{{ route('hierarchy.departments.update', $department) }}" method="POST" class="p-6">
                    @csrf
                    @method('PUT')
                    @if(request('redirect_to_region'))
                        <input type="hidden" name="redirect_to_region" value="{{ request('redirect_to_region') }}">
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Nom du département -->
                        <div class="md:col-span-2">
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                Nom du département <span class="text-red-500">*</span>
                            </label>
                            <input type="text"
                                   id="name"
                                   name="name"
                                   value="{{ old('name', $department->name) }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 @error('name') border-red-500 @enderror"
                                   placeholder="Ex: Boundiali"
                                   required>
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Code -->
                        <div>
                            <label for="code" class="block text-sm font-medium text-gray-700 mb-2">
                                Code <span class="text-red-500">*</span>
                            </label>
                            <input type="text"
                                   id="code"
                                   name="code"
                                   value="{{ old('code', $department->code) }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 @error('code') border-red-500 @enderror"
                                   placeholder="Ex: BOU"
                                   required>
                            @error('code')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Région -->
                        <div>
                            <label for="region_id" class="block text-sm font-medium text-gray-700 mb-2">
                                Région <span class="text-red-500">*</span>
                            </label>
                            <select id="region_id"
                                    name="region_id"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 @error('region_id') border-red-500 @enderror"
                                    required>
                                <option value="">Sélectionner une région</option>
                                @foreach($regions as $region)
                                    <option value="{{ $region->id }}" {{ old('region_id', $department->region_id) == $region->id ? 'selected' : '' }}>
                                        {{ $region->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('region_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Statut -->
                        <div>
                            <label for="is_active" class="block text-sm font-medium text-gray-700 mb-2">
                                Statut
                            </label>
                            <select id="is_active"
                                    name="is_active"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 @error('is_active') border-red-500 @enderror">
                                <option value="1" {{ old('is_active', $department->is_active) == 1 ? 'selected' : '' }}>Actif</option>
                                <option value="0" {{ old('is_active', $department->is_active) == 0 ? 'selected' : '' }}>Inactif</option>
                            </select>
                            @error('is_active')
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
                                  class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 @error('description') border-red-500 @enderror"
                                  placeholder="Description du département (optionnel)">{{ old('description', $department->description) }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Boutons d'action -->
                    <div class="flex items-center justify-end space-x-4 mt-8 pt-6 border-t border-gray-200">
                        <a href="{{ route('hierarchy.departments') }}"
                           class="px-6 py-3 text-gray-600 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors duration-200">
                            Annuler
                        </a>
                        <button type="submit"
                                class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-xl transition-colors duration-200 flex items-center">
                            <i class="fas fa-save mr-2"></i>Modifier le département
                        </button>
                    </div>
                </form>
            </div>

            <!-- Section de suppression -->
            <div class="metro-card border-red-200">
                <div class="px-6 py-4 border-b border-red-200 bg-red-50">
                    <h3 class="text-lg font-semibold text-red-800 flex items-center">
                        <i class="fas fa-exclamation-triangle mr-3"></i>
                        Zone de danger
                    </h3>
                </div>
                <div class="p-6">
                    <p class="text-red-700 mb-4">
                        <strong>Attention :</strong> La suppression de ce département supprimera également toutes les communes, sous-préfectures et lieux de vote associés. Cette action est irréversible.
                    </p>
                    <form action="{{ route('hierarchy.departments.destroy', $department) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce département ? Cette action supprimera tous les éléments associés et est irréversible.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-xl transition-colors duration-200 flex items-center">
                            <i class="fas fa-trash mr-2"></i>Supprimer le département
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection



