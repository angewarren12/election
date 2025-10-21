@extends('layouts.dashboard-v2')

@section('title', 'Modifier le Lieu de Vote - ' . $votingPlace->name)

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
                            @if($votingPlace->commune)
                                @if($votingPlace->commune->department)
                                    @if($votingPlace->commune->department->region)
                                    <li>
                                        <div class="flex items-center">
                                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                                            <a href="{{ route('hierarchy.regions.show', $votingPlace->commune->department->region) }}" class="text-gray-700 hover:text-blue-600">{{ $votingPlace->commune->department->region->name }}</a>
                                        </div>
                                    </li>
                                    @endif
                                    <li>
                                        <div class="flex items-center">
                                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                                            <a href="{{ route('hierarchy.departments.show', $votingPlace->commune->department) }}" class="text-gray-700 hover:text-blue-600">{{ $votingPlace->commune->department->name }}</a>
                                        </div>
                                    </li>
                                @endif
                                <li>
                                    <div class="flex items-center">
                                        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                                        <a href="{{ route('hierarchy.communes.show', $votingPlace->commune) }}" class="text-gray-700 hover:text-blue-600">{{ $votingPlace->commune->name }}</a>
                                    </div>
                                </li>
                            @elseif($votingPlace->sousPrefecture)
                                @if($votingPlace->sousPrefecture->department)
                                    @if($votingPlace->sousPrefecture->department->region)
                                    <li>
                                        <div class="flex items-center">
                                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                                            <a href="{{ route('hierarchy.regions.show', $votingPlace->sousPrefecture->department->region) }}" class="text-gray-700 hover:text-blue-600">{{ $votingPlace->sousPrefecture->department->region->name }}</a>
                                        </div>
                                    </li>
                                    @endif
                                    <li>
                                        <div class="flex items-center">
                                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                                            <a href="{{ route('hierarchy.departments.show', $votingPlace->sousPrefecture->department) }}" class="text-gray-700 hover:text-blue-600">{{ $votingPlace->sousPrefecture->department->name }}</a>
                                        </div>
                                    </li>
                                @endif
                                <li>
                                    <div class="flex items-center">
                                        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                                        <a href="{{ route('hierarchy.sous-prefectures.details', $votingPlace->sousPrefecture) }}" class="text-gray-700 hover:text-blue-600">{{ $votingPlace->sousPrefecture->name }}</a>
                                    </div>
                                </li>
                            @endif
                            <li aria-current="page">
                                <div class="flex items-center">
                                    <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                                    <span class="text-gray-500">Modifier lieu de vote</span>
                                </div>
                            </li>
                        </ol>
                    </nav>

                    <h1 class="text-3xl font-bold text-gray-900">Modifier le Lieu de Vote</h1>
                    <p class="mt-2 text-gray-600">{{ $votingPlace->name }}</p>
                    @if($votingPlace->commune)
                        <p class="mt-1 text-gray-500">Commune: {{ $votingPlace->commune->name }}</p>
                    @elseif($votingPlace->sousPrefecture)
                        <p class="mt-1 text-gray-500">Sous-Préfecture: {{ $votingPlace->sousPrefecture->name }}</p>
                    @endif
                </div>

                <div class="mt-4 sm:mt-0">
                    @if($votingPlace->commune)
                        <a href="{{ route('hierarchy.communes.show', $votingPlace->commune) }}"
                           class="flex items-center px-4 py-2 text-gray-600 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors duration-200">
                            <i class="fas fa-arrow-left mr-2"></i>Retour à la commune
                        </a>
                    @elseif($votingPlace->sousPrefecture)
                        <a href="{{ route('hierarchy.sous-prefectures.details', $votingPlace->sousPrefecture) }}"
                           class="flex items-center px-4 py-2 text-gray-600 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors duration-200">
                            <i class="fas fa-arrow-left mr-2"></i>Retour à la sous-préfecture
                        </a>
                    @endif
                </div>
            </div>

            <!-- Formulaire de modification -->
            <div class="metro-card">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-xl font-semibold text-gray-900 flex items-center">
                        <i class="fas fa-map-marker-alt text-blue-600 mr-3"></i>
                        Informations du lieu de vote
                    </h2>
                </div>

                <form action="{{ $votingPlace->commune_id ? route('hierarchy.communes.voting-places.update', [$votingPlace->commune, $votingPlace]) : route('hierarchy.sous-prefectures.voting-places.update', [$votingPlace->sousPrefecture, $votingPlace]) }}" method="POST" class="p-6">
                    @csrf
                    @method('PUT')
                    @if(request('redirect_to_commune'))
                        <input type="hidden" name="redirect_to_commune" value="{{ request('redirect_to_commune') }}">
                    @endif
                    @if(request('redirect_to_sous_prefecture'))
                        <input type="hidden" name="redirect_to_sous_prefecture" value="{{ request('redirect_to_sous_prefecture') }}">
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Nom du lieu de vote -->
                        <div class="md:col-span-2">
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                Nom du lieu de vote <span class="text-red-500">*</span>
                            </label>
                            <input type="text"
                                   id="name"
                                   name="name"
                                   value="{{ old('name', $votingPlace->name) }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 @error('name') border-red-500 @enderror"
                                   placeholder="Ex: École Primaire Boundiali-Centre"
                                   required>
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Adresse -->
                        <div class="md:col-span-2">
                            <label for="address" class="block text-sm font-medium text-gray-700 mb-2">
                                Adresse <span class="text-red-500">*</span>
                            </label>
                            <input type="text"
                                   id="address"
                                   name="address"
                                   value="{{ old('address', $votingPlace->address) }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 @error('address') border-red-500 @enderror"
                                   placeholder="Ex: Quartier Centre, Boundiali"
                                   required>
                            @error('address')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Latitude -->
                        <div>
                            <label for="latitude" class="block text-sm font-medium text-gray-700 mb-2">
                                Latitude
                            </label>
                            <input type="number"
                                   id="latitude"
                                   name="latitude"
                                   value="{{ old('latitude', $votingPlace->latitude) }}"
                                   step="any"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 @error('latitude') border-red-500 @enderror"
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
                                   value="{{ old('longitude', $votingPlace->longitude) }}"
                                   step="any"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 @error('longitude') border-red-500 @enderror"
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
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 @error('election_id') border-red-500 @enderror"
                                    required>
                                <option value="">Sélectionner une élection</option>
                                @foreach($elections as $election)
                                    <option value="{{ $election->id }}" {{ old('election_id', $votingPlace->election_id) == $election->id ? 'selected' : '' }}>
                                        {{ $election->name }} ({{ $election->start_date->format('d/m/Y') }} - {{ $election->end_date->format('d/m/Y') }})
                                    </option>
                                @endforeach
                            </select>
                            @error('election_id')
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
                                <option value="1" {{ old('is_active', $votingPlace->is_active) == 1 ? 'selected' : '' }}>Actif</option>
                                <option value="0" {{ old('is_active', $votingPlace->is_active) == 0 ? 'selected' : '' }}>Inactif</option>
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
                                  placeholder="Description du lieu de vote (optionnel)">{{ old('description', $votingPlace->description) }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Boutons d'action -->
                    <div class="flex items-center justify-end space-x-4 mt-8 pt-6 border-t border-gray-200">
                        @if($votingPlace->commune)
                            <a href="{{ route('hierarchy.communes.show', $votingPlace->commune) }}"
                               class="px-6 py-3 text-gray-600 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors duration-200">
                                Annuler
                            </a>
                        @elseif($votingPlace->sousPrefecture)
                            <a href="{{ route('hierarchy.sous-prefectures.details', $votingPlace->sousPrefecture) }}"
                               class="px-6 py-3 text-gray-600 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors duration-200">
                                Annuler
                            </a>
                        @endif
                        <button type="submit"
                                class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-xl transition-colors duration-200 flex items-center">
                            <i class="fas fa-save mr-2"></i>Modifier le lieu de vote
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
                        <strong>Attention :</strong> La suppression de ce lieu de vote supprimera également tous les bureaux de vote et résultats associés. Cette action est irréversible.
                    </p>
                    <form action="{{ $votingPlace->commune_id ? route('hierarchy.communes.voting-places.destroy', [$votingPlace->commune, $votingPlace]) : route('hierarchy.sous-prefectures.voting-places.destroy', [$votingPlace->sousPrefecture, $votingPlace]) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce lieu de vote ? Cette action supprimera tous les bureaux de vote et résultats associés et est irréversible.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-xl transition-colors duration-200 flex items-center">
                            <i class="fas fa-trash mr-2"></i>Supprimer le lieu de vote
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection



