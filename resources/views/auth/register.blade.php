<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Election CI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-blue-900 via-blue-800 to-blue-700 min-h-screen py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- En-tête -->
        <div class="text-center mb-8">
            <div class="mx-auto h-16 w-16 bg-white rounded-full flex items-center justify-center shadow-lg">
                <i class="fas fa-vote-yea text-3xl text-blue-600"></i>
            </div>
            <h2 class="mt-6 text-2xl sm:text-3xl font-bold text-white">Election CI</h2>
            <p class="mt-2 text-sm text-blue-200">Créer un nouveau compte</p>
        </div>

        <!-- Formulaire d'inscription -->
        <div class="bg-white rounded-lg shadow-xl p-8">
            <h3 class="text-xl sm:text-2xl font-bold text-gray-900 text-center mb-3 sm:mb-4 sm:mb-6">Inscription</h3>
            
            @if ($errors->any())
                <div class="mb-3 sm:mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-3 sm:space-y-4 sm:space-y-6">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-2 sm:gap-3 sm:p-4 sm:p-6">
                    <!-- Nom complet -->
                    <div class="md:col-span-2">
                        <label for="name" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-user mr-1 sm:mr-2"></i>Nom complet
                        </label>
                        <input id="name" 
                               name="name" 
                               type="text" 
                               required 
                               value="{{ old('name') }}"
                               class="appearance-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('name') border-red-500 @enderror">
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-envelope mr-1 sm:mr-2"></i>Adresse Email
                        </label>
                        <input id="email" 
                               name="email" 
                               type="email" 
                               required 
                               value="{{ old('email') }}"
                               class="appearance-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('email') border-red-500 @enderror">
                        @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Téléphone -->
                    <div>
                        <label for="phone" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-phone mr-1 sm:mr-2"></i>Téléphone
                        </label>
                        <input id="phone" 
                               name="phone" 
                               type="tel" 
                               value="{{ old('phone') }}"
                               class="appearance-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('phone') border-red-500 @enderror">
                        @error('phone')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Mot de passe -->
                    <div>
                        <label for="password" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-lock mr-1 sm:mr-2"></i>Mot de passe
                        </label>
                        <input id="password" 
                               name="password" 
                               type="password" 
                               required 
                               class="appearance-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('password') border-red-500 @enderror">
                        @error('password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Confirmation mot de passe -->
                    <div>
                        <label for="password_confirmation" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-lock mr-1 sm:mr-2"></i>Confirmer le mot de passe
                        </label>
                        <input id="password_confirmation" 
                               name="password_confirmation" 
                               type="password" 
                               required 
                               class="appearance-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <!-- Rôle -->
                    <div>
                        <label for="role" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-user-tag mr-1 sm:mr-2"></i>Rôle
                        </label>
                        <select id="role" 
                                name="role" 
                                required 
                                class="appearance-none relative block w-full px-3 py-3 border border-gray-300 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('role') border-red-500 @enderror">
                            <option value="">Sélectionner un rôle</option>
                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Administrateur</option>
                            <option value="superviseur" {{ old('role') == 'superviseur' ? 'selected' : '' }}>Superviseur</option>
                            <option value="agent" {{ old('role') == 'agent' ? 'selected' : '' }}>Agent</option>
                            <option value="observateur" {{ old('role') == 'observateur' ? 'selected' : '' }}>Observateur</option>
                        </select>
                        @error('role')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Région -->
                    <div>
                        <label for="region_id" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-map-marker-alt mr-1 sm:mr-2"></i>Région
                        </label>
                        <select id="region_id" 
                                name="region_id" 
                                class="appearance-none relative block w-full px-3 py-3 border border-gray-300 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('region_id') border-red-500 @enderror">
                            <option value="">Sélectionner une région</option>
                            @foreach($regions as $region)
                                <option value="{{ $region->id }}" {{ old('region_id') == $region->id ? 'selected' : '' }}>
                                    {{ $region->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('region_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Département -->
                    <div>
                        <label for="department_id" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-map mr-1 sm:mr-2"></i>Département
                        </label>
                        <select id="department_id" 
                                name="department_id" 
                                class="appearance-none relative block w-full px-3 py-3 border border-gray-300 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('department_id') border-red-500 @enderror">
                            <option value="">Sélectionner un département</option>
                            @foreach($departments as $department)
                                <option value="{{ $department->id }}" {{ old('department_id') == $department->id ? 'selected' : '' }}>
                                    {{ $department->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('department_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Commune -->
                    <div>
                        <label for="commune_id" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-building mr-1 sm:mr-2"></i>Commune
                        </label>
                        <select id="commune_id" 
                                name="commune_id" 
                                class="appearance-none relative block w-full px-3 py-3 border border-gray-300 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('commune_id') border-red-500 @enderror">
                            <option value="">Sélectionner une commune</option>
                            @foreach($communes as $commune)
                                <option value="{{ $commune->id }}" {{ old('commune_id') == $commune->id ? 'selected' : '' }}>
                                    {{ $commune->name }}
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
                            <i class="fas fa-landmark mr-1 sm:mr-2"></i>Sous-préfecture
                        </label>
                        <select id="sous_prefecture_id" 
                                name="sous_prefecture_id" 
                                class="appearance-none relative block w-full px-3 py-3 border border-gray-300 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('sous_prefecture_id') border-red-500 @enderror">
                            <option value="">Sélectionner une sous-préfecture</option>
                            @foreach($sousPrefectures as $sousPrefecture)
                                <option value="{{ $sousPrefecture->id }}" {{ old('sous_prefecture_id') == $sousPrefecture->id ? 'selected' : '' }}>
                                    {{ $sousPrefecture->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('sous_prefecture_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Adresse -->
                    <div class="md:col-span-2">
                        <label for="address" class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-home mr-1 sm:mr-2"></i>Adresse
                        </label>
                        <textarea id="address" 
                                  name="address" 
                                  rows="3" 
                                  class="appearance-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('address') border-red-500 @enderror">{{ old('address') }}</textarea>
                        @error('address')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Bouton d'inscription -->
                <div class="flex items-center justify-between">
                    <a href="{{ route('login') }}" 
                       class="text-sm text-blue-600 hover:text-blue-500 transition duration-150 ease-in-out">
                        <i class="fas fa-arrow-left mr-1 sm:mr-2"></i>Retour à la connexion
                    </a>
                    
                    <button type="submit" 
                            class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 sm:py-3 px-4 sm:px-6 rounded-lg transition duration-150 ease-in-out">
                        <i class="fas fa-user-plus mr-1 sm:mr-2"></i>S'inscrire
                    </button>
                </div>
            </form>
        </div>

        <!-- Footer -->
        <div class="text-center mt-8">
            <p class="text-sm text-blue-200">
                &copy; 2025 Election CI - Côte d'Ivoire
            </p>
        </div>
    </div>

    <script>
        // Gestion des sélections en cascade
        document.getElementById('region_id').addEventListener('change', function() {
            const regionId = this.value;
            const departmentSelect = document.getElementById('department_id');
            
            // Vider les options
            departmentSelect.innerHTML = '<option value="">Sélectionner un département</option>';
            
            if (regionId) {
                fetch(`/api/departments?region_id=${regionId}`)
                    .then(response => response.json())
                    .then(departments => {
                        departments.forEach(department => {
                            const option = document.createElement('option');
                            option.value = department.id;
                            option.textContent = department.name;
                            departmentSelect.appendChild(option);
                        });
                    });
            }
        });

        document.getElementById('department_id').addEventListener('change', function() {
            const departmentId = this.value;
                const communeSelect = document.getElementById('commune_id');
                const sousPrefectureSelect = document.getElementById('sous_prefecture_id');
                
                // Vider les options
                communeSelect.innerHTML = '<option value="">Sélectionner une commune</option>';
                sousPrefectureSelect.innerHTML = '<option value="">Sélectionner une sous-préfecture</option>';
                
                if (departmentId) {
                    // Charger les communes
                    fetch(`/api/communes?department_id=${departmentId}`)
                        .then(response => response.json())
                        .then(communes => {
                            communes.forEach(commune => {
                                const option = document.createElement('option');
                                option.value = commune.id;
                                option.textContent = commune.name;
                                communeSelect.appendChild(option);
                            });
                        });
                    
                    // Charger les sous-préfectures
                    fetch(`/api/sous-prefectures?department_id=${departmentId}`)
                        .then(response => response.json())
                        .then(sousPrefectures => {
                            sousPrefectures.forEach(sousPrefecture => {
                                const option = document.createElement('option');
                                option.value = sousPrefecture.id;
                                option.textContent = sousPrefecture.name;
                                sousPrefectureSelect.appendChild(option);
                            });
                        });
                }
        });
    </script>
</body>
</html>
