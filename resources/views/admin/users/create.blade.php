@extends('layouts.app')

@section('title', 'Créer un Utilisateur')

@section('page-title', 'Créer un Utilisateur')
@section('page-description', 'Créez un nouvel utilisateur et assignez-lui des rôles')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Breadcrumb -->
    <nav class="flex mb-6" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="{{ route('admin.users.index') }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-purple-600">
                    <i class="fas fa-users mr-2"></i>
                    Gestion des Utilisateurs
                </a>
            </li>
            <li>
                <div class="flex items-center">
                    <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                    <span class="text-sm font-medium text-gray-500">Créer un Utilisateur</span>
                </div>
            </li>
        </ol>
    </nav>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.users.store') }}" id="userForm">
        @csrf
        
        <!-- Informations personnelles -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">
                <i class="fas fa-user mr-2"></i>Informations Personnelles
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                        Nom complet *
                    </label>
                    <input type="text" name="name" id="name" required
                           value="{{ old('name') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                    @error('name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                        Email *
                    </label>
                    <input type="email" name="email" id="email" required
                           value="{{ old('email') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                    @error('email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                        Mot de passe *
                    </label>
                    <input type="password" name="password" id="password" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                    @error('password')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                        Confirmer le mot de passe *
                    </label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>

                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                        Téléphone
                    </label>
                    <input type="text" name="phone" id="phone"
                           value="{{ old('phone') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                    @error('phone')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="address" class="block text-sm font-medium text-gray-700 mb-2">
                        Adresse
                    </label>
                    <textarea name="address" id="address" rows="2"
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">{{ old('address') }}</textarea>
                    @error('address')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Assignation des rôles -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-medium text-gray-900">
                    <i class="fas fa-user-shield mr-2"></i>Assignation des Rôles
                </h3>
                <button type="button" id="addRoleBtn" 
                        class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition-colors duration-200">
                    <i class="fas fa-plus mr-2"></i>Ajouter un Rôle
                </button>
            </div>

            <div id="rolesContainer">
                <!-- Les rôles seront ajoutés dynamiquement ici -->
            </div>

            @error('roles')
                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-end space-x-4">
            <a href="{{ route('admin.users.index') }}" 
               class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition-colors duration-200">
                Annuler
            </a>
            <button type="submit" 
                    class="px-6 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700 transition-colors duration-200">
                Créer l'Utilisateur
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    let roleIndex = 0;
    const rolesContainer = document.getElementById('rolesContainer');
    const addRoleBtn = document.getElementById('addRoleBtn');

    // Données des rôles et élections
    const roles = @json($roles);
    const elections = @json($elections);

    // Ajouter le premier rôle
    addRole();

    addRoleBtn.addEventListener('click', addRole);

    function addRole() {
        const roleElement = document.createElement('div');
        roleElement.className = 'role-item border border-gray-200 rounded-lg p-4 mb-4';
        roleElement.innerHTML = `
            <div class="flex justify-between items-center mb-4">
                <h4 class="text-md font-medium text-gray-900">Rôle ${roleIndex + 1}</h4>
                <button type="button" class="remove-role text-red-600 hover:text-red-800">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Rôle *
                    </label>
                    <select name="roles[${roleIndex}][role_id]" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                        <option value="">Sélectionner un rôle</option>
                        ${roles.map(role => `<option value="${role.id}">${role.display_name} - ${role.description}</option>`).join('')}
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Élection *
                    </label>
                    <select name="roles[${roleIndex}][election_id]" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                        <option value="">Sélectionner une élection</option>
                        ${elections.map(election => `<option value="${election.id}">${election.name}</option>`).join('')}
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Zone Géographique *
                    </label>
                    <select name="roles[${roleIndex}][geographic_type]" required
                            class="geographic-type w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                        <option value="">Sélectionner le type</option>
                        <option value="region">Région</option>
                        <option value="department">Département</option>
                        <option value="commune">Commune</option>
                        <option value="sous_prefecture">Sous-préfecture</option>
                        <option value="voting_place">Lieu de vote</option>
                        <option value="voting_office">Bureau de vote</option>
                    </select>
                </div>
            </div>

            <div class="mt-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Sélectionner la zone *
                </label>
                <select name="roles[${roleIndex}][geographic_id]" required
                        class="geographic-id w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500">
                    <option value="">Sélectionner d'abord le type de zone</option>
                </select>
            </div>
        `;
        
        rolesContainer.appendChild(roleElement);
        
        // Ajouter l'événement de suppression
        roleElement.querySelector('.remove-role').addEventListener('click', function() {
            this.closest('.role-item').remove();
            updateRoleNumbers();
        });

        // Ajouter les événements pour le chargement des entités géographiques
        const geographicTypeSelect = roleElement.querySelector('.geographic-type');
        const geographicIdSelect = roleElement.querySelector('.geographic-id');
        const electionSelect = roleElement.querySelector('select[name*="election_id"]');

        geographicTypeSelect.addEventListener('change', () => loadGeographicEntities(geographicTypeSelect, geographicIdSelect, electionSelect));
        electionSelect.addEventListener('change', () => loadGeographicEntities(geographicTypeSelect, geographicIdSelect, electionSelect));

        roleIndex++;
    }

    function updateRoleNumbers() {
        const roleItems = rolesContainer.querySelectorAll('.role-item');
        roleItems.forEach((item, index) => {
            item.querySelector('h4').textContent = `Rôle ${index + 1}`;
        });
    }

    function loadGeographicEntities(typeSelect, idSelect, electionSelect) {
        const type = typeSelect.value;
        const electionId = electionSelect.value;
        
        if (!type || !electionId) {
            idSelect.innerHTML = '<option value="">Sélectionner d\'abord le type de zone et l\'élection</option>';
            return;
        }

        fetch(`/admin/api/geographic-entities-users?type=${type}&election_id=${electionId}`)
            .then(response => response.json())
            .then(data => {
                idSelect.innerHTML = '<option value="">Sélectionner une zone</option>';
                data.forEach(entity => {
                    let name = entity.name;
                    if (entity.commune) {
                        name += ` (${entity.commune.name})`;
                    }
                    if (entity.voting_place) {
                        name += ` - ${entity.voting_place.name}`;
                    }
                    idSelect.innerHTML += `<option value="${entity.id}">${name}</option>`;
                });
            })
            .catch(error => {
                console.error('Erreur:', error);
                idSelect.innerHTML = '<option value="">Erreur lors du chargement</option>';
            });
    }
});
</script>
@endpush
@endsection













