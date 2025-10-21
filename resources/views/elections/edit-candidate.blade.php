@extends('layouts.dashboard-v2')

@section('title', 'Modifier un candidat')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- En-tête -->
    <div class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center mr-4">
                        <i class="fas fa-user-edit text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl sm:text-3xl font-bold">Modifier un candidat</h1>
                        <p class="text-blue-100">{{ $election->name }}</p>
                    </div>
                </div>
                <div class="flex flex-wrap gap-2 sm:gap-3">
                    <a href="{{ route('elections.candidates', $election) }}" 
                       class="px-4 py-2 bg-white bg-opacity-20 hover:bg-opacity-30 text-white rounded-xl font-medium transition-all duration-200 flex items-center">
                        <i class="fas fa-arrow-left mr-1 sm:mr-2"></i>Retour aux candidats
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
                    <a href="{{ route('elections.index') }}" class="text-gray-700 hover:text-blue-600">
                        <i class="fas fa-home mr-1 sm:mr-2"></i>Élections
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                        <a href="{{ route('elections.show', $election) }}" class="text-gray-700 hover:text-blue-600">
                            {{ $election->name }}
                        </a>
                    </div>
                </li>
                <li>
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                        <a href="{{ route('elections.candidates', $election) }}" class="text-gray-700 hover:text-blue-600">
                            Candidats
                        </a>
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

        <!-- Messages d'erreur -->
        @if(session('error'))
        <div class="mb-3 sm:mb-4 sm:mb-6">
            <div class="metro-card bg-red-50 border-l-4 border-red-400">
                <div class="px-4 py-3">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle text-red-400 mr-3"></i>
                        <p class="text-red-700 font-medium">{{ session('error') }}</p>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Formulaire -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-sm sm:text-xl font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-user-edit text-blue-600 mr-3"></i>
                    Informations du candidat
                </h2>
            </div>
            
            <form action="{{ route('elections.candidates.update', [$election, $candidate]) }}" method="POST" enctype="multipart/form-data" class="p-3 sm:p-4 sm:p-6">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 sm:gap-3 sm:p-4 sm:p-6">
                    <!-- Prénom -->
                    <div>
                        <label for="first_name" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-user text-blue-600 mr-1 sm:mr-2"></i>Prénom *
                        </label>
                        <input type="text" 
                               id="first_name" 
                               name="first_name" 
                               value="{{ old('first_name', $candidate->first_name) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 @error('first_name') border-red-500 @enderror"
                               placeholder="Ex: Jean"
                               required>
                        @error('first_name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Nom -->
                    <div>
                        <label for="last_name" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-user text-blue-600 mr-1 sm:mr-2"></i>Nom *
                        </label>
                        <input type="text" 
                               id="last_name" 
                               name="last_name" 
                               value="{{ old('last_name', $candidate->last_name) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 @error('last_name') border-red-500 @enderror"
                               placeholder="Ex: Dupont"
                               required>
                        @error('last_name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Surnom -->
                    <div>
                        <label for="nickname" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-quote-left text-blue-600 mr-1 sm:mr-2"></i>Surnom
                        </label>
                        <input type="text" 
                               id="nickname" 
                               name="nickname" 
                               value="{{ old('nickname', $candidate->nickname) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 @error('nickname') border-red-500 @enderror"
                               placeholder="Ex: Le Lion">
                        @error('nickname')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Genre -->
                    <div>
                        <label for="gender" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-venus-mars text-blue-600 mr-1 sm:mr-2"></i>Genre *
                        </label>
                        <select id="gender" 
                                name="gender"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 @error('gender') border-red-500 @enderror"
                                required>
                            <option value="">Sélectionner le genre</option>
                            <option value="male" {{ old('gender', $candidate->gender) == 'male' ? 'selected' : '' }}>Homme</option>
                            <option value="female" {{ old('gender', $candidate->gender) == 'female' ? 'selected' : '' }}>Femme</option>
                        </select>
                        @error('gender')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Date de naissance -->
                    <div>
                        <label for="birth_date" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-calendar text-blue-600 mr-1 sm:mr-2"></i>Date de naissance
                        </label>
                        <input type="date" 
                               id="birth_date" 
                               name="birth_date" 
                               value="{{ old('birth_date', $candidate->birth_date ? \Carbon\Carbon::parse($candidate->birth_date)->format('Y-m-d') : '') }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 @error('birth_date') border-red-500 @enderror">
                        @error('birth_date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Parti politique -->
                    <div>
                        <label for="political_party" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-flag text-blue-600 mr-1 sm:mr-2"></i>Parti politique
                        </label>
                        <input type="text" 
                               id="political_party" 
                               name="political_party" 
                               value="{{ old('political_party', $candidate->political_party) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 @error('political_party') border-red-500 @enderror"
                               placeholder="Ex: Parti Démocratique">
                        @error('political_party')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Téléphone -->
                    <div>
                        <label for="phone" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-phone text-blue-600 mr-1 sm:mr-2"></i>Téléphone
                        </label>
                        <input type="tel" 
                               id="phone" 
                               name="phone" 
                               value="{{ old('phone', $candidate->phone) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 @error('phone') border-red-500 @enderror"
                               placeholder="Ex: +225 07 12 34 56 78">
                        @error('phone')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-envelope text-blue-600 mr-1 sm:mr-2"></i>Email
                        </label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               value="{{ old('email', $candidate->email) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 @error('email') border-red-500 @enderror"
                               placeholder="Ex: jean.dupont@email.com">
                        @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Adresse -->
                    <div class="md:col-span-2">
                        <label for="address" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-map-marker-alt text-blue-600 mr-1 sm:mr-2"></i>Adresse
                        </label>
                        <textarea id="address" 
                                  name="address" 
                                  rows="3"
                                  class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 @error('address') border-red-500 @enderror"
                                  placeholder="Adresse complète du candidat">{{ old('address', $candidate->address) }}</textarea>
                        @error('address')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Photo -->
                    <div class="md:col-span-2">
                        <label for="photo" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-camera text-blue-600 mr-1 sm:mr-2"></i>Photo du candidat
                        </label>
                        
                        <!-- Photo actuelle -->
                        @if($candidate->photo)
                        <div class="mb-3 sm:mb-4 flex items-center gap-2 sm:gap-3 sm:p-4">
                            <div class="relative">
                                <img src="{{ asset('storage/candidates/' . $candidate->photo) }}" 
                                     alt="{{ $candidate->first_name }} {{ $candidate->last_name }}"
                                     class="w-24 h-24 rounded-full object-cover border-4 border-blue-100 shadow-lg"
                                     id="currentPhoto">
                            </div>
                            <div>
                                <p class="text-xs sm:text-sm font-medium text-gray-700">Photo actuelle</p>
                                <p class="text-xs text-gray-500">Téléchargez une nouvelle photo pour la remplacer</p>
                            </div>
                        </div>
                        @endif
                        
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-xl hover:border-blue-400 transition-colors duration-200">
                            <div class="space-y-1 text-center">
                                <i class="fas fa-cloud-upload-alt text-gray-400 text-3xl"></i>
                                <div class="flex text-xs sm:text-sm text-gray-600">
                                    <label for="photo" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                                        <span>Télécharger une nouvelle photo</span>
                                        <input id="photo" name="photo" type="file" class="sr-only" accept="image/*" onchange="previewPhoto(event)">
                                    </label>
                                    <p class="pl-1">ou glisser-déposer</p>
                                </div>
                                <p class="text-xs text-gray-500">PNG, JPG, GIF jusqu'à 2MB</p>
                            </div>
                        </div>
                        @error('photo')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Biographie -->
                    <div class="md:col-span-2">
                        <label for="biography" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-file-alt text-blue-600 mr-1 sm:mr-2"></i>Biographie
                        </label>
                        <textarea id="biography" 
                                  name="biography" 
                                  rows="4"
                                  class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 @error('biography') border-red-500 @enderror"
                                  placeholder="Biographie du candidat (optionnel)">{{ old('biography', $candidate->biography) }}</textarea>
                        @error('biography')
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
                                   {{ old('is_active', $candidate->is_active) ? 'checked' : '' }}
                                   class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <label for="is_active" class="ml-2 block text-sm text-gray-700">
                                <i class="fas fa-check-circle text-green-600 mr-1 sm:mr-2"></i>Candidat actif
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Boutons d'action -->
                <div class="flex justify-end gap-2 sm:gap-3 sm:p-4 mt-8 pt-6 border-t border-gray-200">
                    <a href="{{ route('elections.candidates', $election) }}" 
                       class="px-6 py-3 text-gray-600 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors duration-200">
                        Annuler
                    </a>
                    <button type="submit" 
                            class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-medium transition-colors duration-200">
                        <i class="fas fa-save mr-1 sm:mr-2"></i>Enregistrer les modifications
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Prévisualisation de la photo
function previewPhoto(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const currentPhoto = document.getElementById('currentPhoto');
            if (currentPhoto) {
                currentPhoto.src = e.target.result;
            }
        };
        reader.readAsDataURL(file);
    }
}
</script>
@endsection
