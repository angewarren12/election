@extends('layouts.dashboard-v2')

@section('title', 'Créer un Utilisateur')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 sm:px-6 lg:px-8 py-4 sm:py-6">
    <div class="max-w-4xl mx-auto">
        <!-- En-tête -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Créer un Utilisateur</h1>
                    <p class="text-gray-600 mt-2">Assignez des rôles et des zones géographiques à un nouvel utilisateur</p>
                </div>
                <a href="{{ route('admin.users.index') }}" 
                   class="inline-flex items-center px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors">
                    <i class="fas fa-arrow-left mr-1 sm:mr-2"></i>
                    Retour à la liste
                </a>
            </div>
        </div>

        <!-- Formulaire -->
        <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-8" id="userForm">
            @csrf
            
            <!-- Champ caché pour le rôle -->
            <input type="hidden" name="role_id" id="roleIdInput">
            
            <!-- Informations personnelles -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-3 sm:p-4 sm:p-6">
                <h2 class="text-sm sm:text-xl font-semibold text-gray-900 mb-3 sm:mb-4 sm:mb-6 flex items-center">
                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-user text-blue-600"></i>
                    </div>
                    Informations Personnelles
                </h2>
                
                <div class="grid grid-cols-1 gap-2 sm:gap-3 sm:p-4 sm:p-6">
                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                            Nom complet *
                        </label>
                        <input type="text" name="full_name" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                               placeholder="Entrez le nom complet (Prénom Nom)">
                    </div>
                    
                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                            Email *
                        </label>
                        <input type="email" name="email" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                               placeholder="exemple@email.com">
                    </div>
                    
                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                            Téléphone
                        </label>
                        <input type="tel" name="phone"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                               placeholder="+225 XX XX XX XX">
                    </div>
                    
                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                            Mot de passe temporaire
                        </label>
                        <input type="password" name="password" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                               placeholder="Mot de passe temporaire"
                               value="password123">
                        <p class="text-xs text-gray-500 mt-1">L'utilisateur devra changer ce mot de passe lors de sa première connexion</p>
                    </div>
                </div>
            </div>

            <!-- Assignation de rôles -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-3 sm:p-4 sm:p-6">
                <h2 class="text-sm sm:text-xl font-semibold text-gray-900 mb-3 sm:mb-4 sm:mb-6 flex items-center">
                    <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-user-shield text-green-600"></i>
                    </div>
                    Assignation de Rôles
                </h2>

                <!-- Sélection du rôle -->
                <div class="mb-3 sm:mb-4 sm:mb-6">
                    <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-3">
                        Rôle Principal *
                    </label>
                    <select id="roleSelect" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                        <option value="">Sélectionnez un rôle</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}" data-name="{{ $role->name }}">
                                {{ $role->display_name }} - {{ $role->description }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Sélection de l'élection -->
                <div class="mb-3 sm:mb-4 sm:mb-6">
                    <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-3">
                        Élection *
                    </label>
                    <select id="electionSelect" name="election_id" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                        <option value="">Sélectionnez une élection</option>
                        @foreach($elections as $election)
                            <option value="{{ $election->id }}">{{ $election->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Zone géographique dynamique -->
                <div id="geographicSection" class="hidden">
                    <h3 class="text-lg font-medium text-gray-900 mb-3 sm:mb-4 flex items-center">
                        <div class="w-6 h-6 bg-purple-100 rounded-lg flex items-center justify-center mr-1 sm:mr-2">
                            <i class="fas fa-map-marker-alt text-purple-600 text-sm"></i>
                        </div>
                        Zone Géographique
                    </h3>
                    
                    <div id="geographicFields" class="space-y-3 sm:space-y-4">
                        <!-- Les champs seront ajoutés dynamiquement selon le rôle -->
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex justify-end space-x-4">
                <a href="{{ route('admin.users.index') }}" 
                   class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                    Annuler
                </a>
                <button type="submit" 
                        id="submitButton"
                        class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors flex items-center">
                    <i class="fas fa-save mr-1 sm:mr-2"></i>
                    <span id="submitText">Créer l'Utilisateur</span>
                    <span id="loadingText" class="hidden">
                        <i class="fas fa-spinner fa-spin mr-1 sm:mr-2"></i>
                        Création en cours...
                    </span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Toast pour les notifications -->
<div id="toast" class="fixed top-3 sm:p-4 right-4 z-50 hidden">
    <div class="bg-white border-l-4 border-red-500 shadow-lg rounded-lg p-3 sm:p-4 max-w-sm">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <i class="fas fa-exclamation-circle text-red-500"></i>
            </div>
            <div class="ml-3">
                <p class="text-xs sm:text-sm font-medium text-gray-900" id="toast-message"></p>
            </div>
            <div class="ml-auto pl-3">
                <button onclick="hideToast()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Toast de succès -->
<div id="success-toast" class="fixed top-3 sm:p-4 right-4 z-50 hidden">
    <div class="bg-white border-l-4 border-green-500 shadow-lg rounded-lg p-3 sm:p-4 max-w-sm">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <i class="fas fa-check-circle text-green-500"></i>
            </div>
            <div class="ml-3">
                <p class="text-xs sm:text-sm font-medium text-gray-900" id="success-toast-message"></p>
            </div>
            <div class="ml-auto pl-3">
                <button onclick="hideSuccessToast()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Script pour la logique dynamique -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const roleSelect = document.getElementById('roleSelect');
    const geographicSection = document.getElementById('geographicSection');
    const geographicFields = document.getElementById('geographicFields');

    // Configuration des rôles
    const roleConfig = {
        'admin': {
            showGeographic: false,
            description: 'Accès global à toutes les fonctionnalités'
        },
        'region_supervisor': {
            showGeographic: true,
            fields: ['region'],
            description: 'Supervise une région entière'
        },
        'department_supervisor': {
            showGeographic: true,
            fields: ['region', 'department'],
            description: 'Supervise un département spécifique'
        },
        'commune_supervisor': {
            showGeographic: true,
            fields: ['region', 'department', 'commune'],
            description: 'Supervise une commune'
        },
        'sous_prefecture_supervisor': {
            showGeographic: true,
            fields: ['region', 'department', 'sous_prefecture'],
            description: 'Supervise une sous-préfecture'
        },
        'voting_place_supervisor': {
            showGeographic: true,
            fields: ['region', 'department', 'parent_type', 'voting_place'],
            description: 'Supervise un lieu de vote'
        },
        'voting_office_supervisor': {
            showGeographic: true,
            fields: ['region', 'department', 'parent_type', 'voting_place', 'voting_office'],
            description: 'Supervise un bureau de vote'
        }
    };

    // Gérer le changement de rôle
    roleSelect.addEventListener('change', function() {
        const selectedRoleId = this.value;
        const selectedOption = this.options[this.selectedIndex];
        const roleName = selectedOption.getAttribute('data-name');
        
        console.log('Rôle sélectionné:', roleName); // Debug
        
        // Mettre à jour le champ caché du rôle
        document.getElementById('roleIdInput').value = selectedRoleId;
        
        if (roleName && roleConfig[roleName]) {
            updateGeographicSection(roleConfig[roleName]);
        } else {
            hideGeographicSection();
        }
    });

    // Gérer la soumission du formulaire
    document.getElementById('userForm').addEventListener('submit', function(e) {
        console.log('=== DÉBUT DE LA VALIDATION DU FORMULAIRE ===');
        
        // Récupérer tous les champs du formulaire
        const formData = new FormData(this);
        const allFormData = {};
        for (let [key, value] of formData.entries()) {
            allFormData[key] = value;
        }
        
        console.log('📋 Données du formulaire:', allFormData);
        
        const roleId = document.getElementById('roleIdInput').value;
        const roleSelect = document.getElementById('roleSelect');
        const selectedOption = roleSelect.options[roleSelect.selectedIndex];
        const roleName = selectedOption.getAttribute('data-name');
        
        console.log('🎭 Informations du rôle:', { 
            roleId, 
            roleName, 
            roleSelectValue: roleSelect.value,
            selectedOptionText: selectedOption.textContent 
        });
        
        // Vérifier les champs de base
        const basicFields = ['full_name', 'email', 'password', 'election_id'];
        const missingBasicFields = [];
        
        basicFields.forEach(field => {
            const value = allFormData[field];
            console.log(`🔍 Champ ${field}:`, value ? '✓ Présent' : '✗ Manquant');
            if (!value || value.trim() === '') {
                missingBasicFields.push(field);
            }
        });
        
        if (missingBasicFields.length > 0) {
            e.preventDefault();
            console.error('❌ Champs de base manquants:', missingBasicFields);
            showToast(`Champs de base manquants: ${missingBasicFields.join(', ')}`);
            return false;
        }
        
        if (!roleId) {
            e.preventDefault();
            console.error('❌ Aucun rôle sélectionné');
            showToast('Veuillez sélectionner un rôle');
            return false;
        }
        
        // Vérifier les champs géographiques selon le rôle
        if (roleName && roleConfig[roleName] && roleConfig[roleName].showGeographic) {
            const requiredFields = roleConfig[roleName].fields;
            let missingFields = [];
            
            console.log('🗺️ Vérification des champs géographiques pour le rôle:', roleName);
            console.log('📝 Champs requis:', requiredFields);
            
            requiredFields.forEach(field => {
                let fieldElement;
                let fieldName;
                
                switch(field) {
                    case 'region':
                        fieldElement = document.querySelector('select[name="region_id"]');
                        fieldName = 'region_id';
                        break;
                    case 'department':
                        fieldElement = document.querySelector('select[name="department_id"]');
                        fieldName = 'department_id';
                        break;
                    case 'commune':
                        fieldElement = document.querySelector('select[name="commune_id"]');
                        fieldName = 'commune_id';
                        break;
                    case 'sous_prefecture':
                        fieldElement = document.querySelector('select[name="sous_prefecture_id"]');
                        fieldName = 'sous_prefecture_id';
                        break;
                    case 'parent_type':
                        fieldElement = document.querySelector('select[name="parent_type"]');
                        fieldName = 'parent_type';
                        break;
                    case 'voting_place':
                        fieldElement = document.querySelector('select[name="voting_place_id"]');
                        fieldName = 'voting_place_id';
                        break;
                    case 'voting_office':
                        fieldElement = document.querySelector('select[name="voting_office_id"]');
                        fieldName = 'voting_office_id';
                        break;
                }
                
                if (fieldElement) {
                    const value = fieldElement.value;
                    console.log(`🔍 Champ géographique ${field} (${fieldName}):`, value ? `✓ ${value}` : '✗ Vide');
                    
                    if (!value || value === '') {
                        missingFields.push(field);
                    }
                } else {
                    console.log(`❌ Élément DOM non trouvé pour ${field}`);
                    missingFields.push(field);
                }
            });
            
            if (missingFields.length > 0) {
                e.preventDefault();
                console.error('❌ Champs géographiques manquants:', missingFields);
                showToast(`Veuillez remplir tous les champs requis: ${missingFields.join(', ')}`);
                return false;
            }
        }
        
        // Log final des données qui seront envoyées
        console.log('✅ Validation réussie - Données qui seront envoyées:');
        console.log('📤 Données finales:', allFormData);
        
        // Afficher l'indicateur de chargement
        showLoadingState();
        
        console.log('=== FIN DE LA VALIDATION - FORMULAIRE EN COURS DE SOUMISSION ===');
    });
    
    // Fonction pour afficher l'état de chargement
    function showLoadingState() {
        document.getElementById('submitText').classList.add('hidden');
        document.getElementById('loadingText').classList.remove('hidden');
        document.getElementById('submitButton').disabled = true;
    }

    // Fonctions pour gérer les toasts
    function showToast(message) {
        document.getElementById('toast-message').textContent = message;
        document.getElementById('toast').classList.remove('hidden');
        setTimeout(() => hideToast(), 5000);
    }

    function hideToast() {
        document.getElementById('toast').classList.add('hidden');
    }

    function showSuccessToast(message) {
        document.getElementById('success-toast-message').textContent = message;
        document.getElementById('success-toast').classList.remove('hidden');
        setTimeout(() => hideSuccessToast(), 3000);
    }

    function hideSuccessToast() {
        document.getElementById('success-toast').classList.add('hidden');
    }

    // Mettre à jour la section géographique
    function updateGeographicSection(config) {
        console.log('Mise à jour section géographique:', config); // Debug
        
        if (config.showGeographic) {
            geographicSection.classList.remove('hidden');
            renderGeographicFields(config.fields);
        } else {
            hideGeographicSection();
        }
    }

    // Masquer la section géographique
    function hideGeographicSection() {
        geographicSection.classList.add('hidden');
        geographicFields.innerHTML = '';
    }

    // Rendre les champs géographiques
    function renderGeographicFields(fields) {
        geographicFields.innerHTML = '';
        
        fields.forEach((field, index) => {
            const fieldDiv = createFieldElement(field, index);
            geographicFields.appendChild(fieldDiv);
        });
        
        // Charger les régions après avoir créé les champs
        if (fields.includes('region')) {
            loadRegions();
        }
    }

    // Créer un élément de champ
    function createFieldElement(field, index) {
        const div = document.createElement('div');
        div.className = 'field-container';
        
        switch(field) {
            case 'region':
                div.innerHTML = createRegionField();
                break;
            case 'department':
                div.innerHTML = createDepartmentField();
                break;
            case 'commune':
                div.innerHTML = createCommuneField();
                break;
            case 'sous_prefecture':
                div.innerHTML = createSousPrefectureField();
                break;
            case 'parent_type':
                div.innerHTML = createParentTypeField();
                break;
            case 'voting_place':
                div.innerHTML = createVotingPlaceField();
                break;
            case 'voting_office':
                div.innerHTML = createVotingOfficeField();
                break;
        }
        
        return div;
    }

    // Créer le champ région
    function createRegionField() {
        return `
            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                Région *
            </label>
            <select name="region_id" required
                    class="region-select w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                <option value="">Sélectionnez une région</option>
            </select>
        `;
    }

    // Créer le champ département
    function createDepartmentField() {
        return `
            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                Département *
            </label>
            <select name="department_id" required
                    class="department-select w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                <option value="">Sélectionnez un département</option>
            </select>
        `;
    }

    // Créer le champ commune
    function createCommuneField() {
        return `
            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                Commune *
            </label>
            <select name="commune_id" required
                    class="commune-select w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                <option value="">Sélectionnez une commune</option>
            </select>
        `;
    }

    // Créer le champ sous-préfecture
    function createSousPrefectureField() {
        return `
            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                Sous-Préfecture *
            </label>
            <select name="sous_prefecture_id" required
                    class="sous-prefecture-select w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                <option value="">Sélectionnez une sous-préfecture</option>
            </select>
        `;
    }

    // Créer le champ type de parent
    function createParentTypeField() {
        return `
            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                Type de Zone *
            </label>
            <select name="parent_type" required
                    class="parent-type-select w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                <option value="">Sélectionnez le type</option>
                <option value="commune">Commune</option>
                <option value="sous_prefecture">Sous-Préfecture</option>
            </select>
        `;
    }


    // Créer le champ lieu de vote
    function createVotingPlaceField() {
        return `
            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                Lieu de Vote *
            </label>
            <select name="voting_place_id" required
                    class="voting-place-select w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                <option value="">Sélectionnez un lieu de vote</option>
            </select>
        `;
    }

    // Créer le champ bureau de vote
    function createVotingOfficeField() {
        return `
            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2">
                Bureau de Vote *
            </label>
            <select name="voting_office_id" required
                    class="voting-office-select w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                <option value="">Sélectionnez un bureau de vote</option>
            </select>
        `;
    }

    // Charger les régions
    function loadRegions() {
        fetch('/api/regions')
            .then(response => response.json())
            .then(data => {
                const select = document.querySelector('.region-select');
                if (select) {
                    select.innerHTML = '<option value="">Sélectionnez une région</option>';
                    data.forEach(region => {
                        select.innerHTML += `<option value="${region.id}">${region.name}</option>`;
                    });
                }
            })
            .catch(error => console.error('Erreur lors du chargement des régions:', error));
    }

    // Charger les départements par région
    function loadDepartments(regionId) {
        if (!regionId) return;
        
        fetch(`/api/departments/${regionId}`)
            .then(response => response.json())
            .then(data => {
                const select = document.querySelector('.department-select');
                if (select) {
                    select.innerHTML = '<option value="">Sélectionnez un département</option>';
                    data.forEach(department => {
                        select.innerHTML += `<option value="${department.id}">${department.name}</option>`;
                    });
                }
            })
            .catch(error => console.error('Erreur lors du chargement des départements:', error));
    }

    // Charger les communes par département
    function loadCommunes(departmentId) {
        if (!departmentId) return;
        
        fetch(`/api/communes/${departmentId}`)
            .then(response => response.json())
            .then(data => {
                const select = document.querySelector('.commune-select');
                if (select) {
                    select.innerHTML = '<option value="">Sélectionnez une commune</option>';
                    data.forEach(commune => {
                        select.innerHTML += `<option value="${commune.id}">${commune.name}</option>`;
                    });
                }
            })
            .catch(error => console.error('Erreur lors du chargement des communes:', error));
    }

    // Charger les sous-préfectures par département
    function loadSousPrefectures(departmentId) {
        if (!departmentId) return;
        
        fetch(`/api/sous-prefectures/${departmentId}`)
            .then(response => response.json())
            .then(data => {
                const select = document.querySelector('.sous-prefecture-select');
                if (select) {
                    select.innerHTML = '<option value="">Sélectionnez une sous-préfecture</option>';
                    data.forEach(sousPrefecture => {
                        select.innerHTML += `<option value="${sousPrefecture.id}">${sousPrefecture.name}</option>`;
                    });
                }
            })
            .catch(error => console.error('Erreur lors du chargement des sous-préfectures:', error));
    }

    // Charger les lieux de vote par département et type
    function loadVotingPlacesByDepartment(parentType, departmentId) {
        if (!parentType || !departmentId) return;
        
        fetch(`/api/voting-places-by-department/${departmentId}/${parentType}`)
            .then(response => response.json())
            .then(data => {
                const select = document.querySelector('.voting-place-select');
                if (select) {
                    select.innerHTML = '<option value="">Sélectionnez un lieu de vote</option>';
                    data.forEach(votingPlace => {
                        select.innerHTML += `<option value="${votingPlace.id}">${votingPlace.name}</option>`;
                    });
                }
            })
            .catch(error => console.error('Erreur lors du chargement des lieux de vote:', error));
    }

    // Charger les lieux de vote (ancienne fonction gardée pour compatibilité)
    function loadVotingPlaces(parentType, parentId) {
        if (!parentType || !parentId) return;
        
        fetch(`/api/voting-places/${parentId}/${parentType}`)
            .then(response => response.json())
            .then(data => {
                const select = document.querySelector('.voting-place-select');
                if (select) {
                    select.innerHTML = '<option value="">Sélectionnez un lieu de vote</option>';
                    data.forEach(votingPlace => {
                        select.innerHTML += `<option value="${votingPlace.id}">${votingPlace.name}</option>`;
                    });
                }
            })
            .catch(error => console.error('Erreur lors du chargement des lieux de vote:', error));
    }

    // Charger les bureaux de vote
    function loadVotingOffices(votingPlaceId) {
        if (!votingPlaceId) return;
        
        // Récupérer l'ID de l'élection sélectionnée
        const electionId = document.getElementById('electionSelect').value;
        if (!electionId) {
            console.error('Aucune élection sélectionnée');
            return;
        }
        
        fetch(`/api/voting-offices-by-place/${votingPlaceId}?election_id=${electionId}`)
            .then(response => {
                console.log('Response status:', response.status);
                console.log('Response headers:', response.headers);
                return response.json();
            })
            .then(data => {
                console.log('Données bureaux de vote reçues:', data); // Debug
                
                const select = document.querySelector('.voting-office-select');
                if (select) {
                    select.innerHTML = '<option value="">Sélectionnez un bureau de vote</option>';
                    
                    let offices = [];
                    
                    // Gérer différentes structures de données de l'API
                    if (Array.isArray(data)) {
                        // Si l'API retourne directement un tableau
                        offices = data;
                    } else if (data && data.success && data.votingoffice) {
                        // Si l'API retourne { success: true, votingoffice: {...} }
                        offices = [data.votingoffice];
                    } else if (data && data.data && Array.isArray(data.data)) {
                        // Si l'API retourne { data: [...] }
                        offices = data.data;
                    } else if (data && Array.isArray(data.votingoffices)) {
                        // Si l'API retourne { votingoffices: [...] }
                        offices = data.votingoffices;
                    }
                    
                    console.log('Offices extraits:', offices); // Debug
                    
                    if (offices.length === 0) {
                        select.innerHTML += '<option value="" disabled>Aucun bureau de vote trouvé pour ce lieu</option>';
                    } else {
                        offices.forEach(votingOffice => {
                            select.innerHTML += `<option value="${votingOffice.id}">${votingOffice.name}</option>`;
                        });
                    }
                }
            })
            .catch(error => {
                console.error('Erreur lors du chargement des bureaux de vote:', error);
                console.error('Error details:', error.message);
                const select = document.querySelector('.voting-office-select');
                if (select) {
                    select.innerHTML = '<option value="">Erreur de chargement des bureaux</option>';
                }
            });
    }

    // Événements pour les dépendances
    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('region-select')) {
            loadDepartments(e.target.value);
        } else if (e.target.classList.contains('department-select')) {
            loadCommunes(e.target.value);
            loadSousPrefectures(e.target.value);
        } else if (e.target.classList.contains('parent-type-select')) {
            const parentType = e.target.value;
            const departmentId = document.querySelector('.department-select').value;
            
            if (parentType && departmentId) {
                // Charger les lieux de vote selon le type et le département
                loadVotingPlacesByDepartment(parentType, departmentId);
            }
        } else if (e.target.classList.contains('voting-place-select')) {
            loadVotingOffices(e.target.value);
        } else if (e.target.id === 'electionSelect') {
            // Quand l'élection change, recharger les bureaux de vote si un lieu est sélectionné
            const votingPlaceSelect = document.querySelector('.voting-place-select');
            if (votingPlaceSelect && votingPlaceSelect.value) {
                loadVotingOffices(votingPlaceSelect.value);
            }
        }
    });
});
</script>
@endsection