@extends('layouts.dashboard-v2')

@section('title', 'Modifier la Sous-Préfecture - ' . $sousPrefecture->name)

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
                            @if($sousPrefecture->department)
                                @if($sousPrefecture->department->region)
                                <li>
                                    <div class="flex items-center">
                                        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                                        <a href="{{ route('hierarchy.regions.show', $sousPrefecture->department->region) }}" class="text-gray-700 hover:text-blue-600">{{ $sousPrefecture->department->region->name }}</a>
                                    </div>
                                </li>
                                @endif
                                <li>
                                    <div class="flex items-center">
                                        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                                        <a href="{{ route('hierarchy.departments.show', $sousPrefecture->department) }}" class="text-gray-700 hover:text-blue-600">{{ $sousPrefecture->department->name }}</a>
                                    </div>
                                </li>
                            @endif
                            <li>
                                <div class="flex items-center">
                                    <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                                    <a href="{{ route('hierarchy.sous-prefectures') }}" class="text-gray-700 hover:text-blue-600">Sous-Préfectures</a>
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

                    <h1 class="text-3xl font-bold text-gray-900">Modifier la Sous-Préfecture</h1>
                    <p class="mt-2 text-gray-600">{{ $sousPrefecture->name }}</p>
                    @if($sousPrefecture->department)
                        <p class="mt-1 text-gray-500">Département: {{ $sousPrefecture->department->name }}</p>
                    @endif
                </div>

                <div class="mt-4 sm:mt-0">
                    <a href="{{ route('hierarchy.sous-prefectures') }}"
                       class="flex items-center px-4 py-2 text-gray-600 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors duration-200">
                        <i class="fas fa-arrow-left mr-2"></i>Retour aux sous-préfectures
                    </a>
                </div>
            </div>

            <!-- Formulaire de modification -->
            <div class="metro-card">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-xl font-semibold text-gray-900 flex items-center">
                        <i class="fas fa-building text-blue-600 mr-3"></i>
                        Informations de la sous-préfecture
                    </h2>
                </div>

                <form action="{{ route('hierarchy.sous-prefectures.update', $sousPrefecture) }}" method="POST" class="p-6">
                    @csrf
                    @method('PUT')
                    @if(request('redirect_to_department'))
                        <input type="hidden" name="redirect_to_department" value="{{ request('redirect_to_department') }}">
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Nom de la sous-préfecture -->
                        <div class="md:col-span-2">
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                Nom de la sous-préfecture <span class="text-red-500">*</span>
                            </label>
                            <input type="text"
                                   id="name"
                                   name="name"
                                   value="{{ old('name', $sousPrefecture->name) }}"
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
                                   value="{{ old('code', $sousPrefecture->code) }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 @error('code') border-red-500 @enderror"
                                   placeholder="Ex: BOU"
                                   required>
                            @error('code')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Département -->
                        <div>
                            <label for="department_id" class="block text-sm font-medium text-gray-700 mb-2">
                                Département <span class="text-red-500">*</span>
                            </label>
                            <select id="department_id"
                                    name="department_id"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 @error('department_id') border-red-500 @enderror"
                                    required>
                                <option value="">Sélectionner un département</option>
                                @foreach($departments as $department)
                                    <option value="{{ $department->id }}" {{ old('department_id', $sousPrefecture->department_id) == $department->id ? 'selected' : '' }}>
                                        {{ $department->name }} ({{ $department->region->name }})
                                    </option>
                                @endforeach
                            </select>
                            @error('department_id')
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
                                <option value="1" {{ old('is_active', $sousPrefecture->is_active) == 1 ? 'selected' : '' }}>Actif</option>
                                <option value="0" {{ old('is_active', $sousPrefecture->is_active) == 0 ? 'selected' : '' }}>Inactif</option>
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
                                  placeholder="Description de la sous-préfecture (optionnel)">{{ old('description', $sousPrefecture->description) }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Boutons d'action -->
                    <div class="flex items-center justify-end space-x-4 mt-8 pt-6 border-t border-gray-200">
                        <a href="{{ route('hierarchy.sous-prefectures') }}"
                           class="px-6 py-3 text-gray-600 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors duration-200">
                            Annuler
                        </a>
                        <button type="submit"
                                class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-xl transition-colors duration-200 flex items-center">
                            <i class="fas fa-save mr-2"></i>Modifier la sous-préfecture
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
                        <strong>Attention :</strong> La suppression de cette sous-préfecture supprimera également tous les lieux de vote associés. Cette action est irréversible.
                    </p>
                    <form action="{{ route('hierarchy.sous-prefectures.destroy', $sousPrefecture) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette sous-préfecture ? Cette action supprimera tous les lieux de vote associés et est irréversible.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-xl transition-colors duration-200 flex items-center">
                            <i class="fas fa-trash mr-2"></i>Supprimer la sous-préfecture
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection



