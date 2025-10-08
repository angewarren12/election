// Gestion des dropdowns dynamiques pour les rôles
class DynamicDropdowns {
    constructor() {
        this.elections = [];
        this.roles = [];
        this.currentElectionId = null;
        this.currentRoleId = null;
        this.currentGeographicType = null;
    }

    async init() {
        await this.loadInitialData();
        this.bindEvents();
    }

    async loadInitialData() {
        try {
            console.log('Chargement des données via API...');
            
            // Charger les élections via API
            const electionsResponse = await fetch('/admin/api/dropdowns/elections');
            const electionsResult = await electionsResponse.json();
            
            if (electionsResult.success) {
                this.elections = electionsResult.data;
                console.log('Élections chargées:', this.elections);
            } else {
                console.error('Erreur élections:', electionsResult.message);
                this.elections = [];
            }

            // Charger les rôles via API
            const rolesResponse = await fetch('/admin/api/dropdowns/roles');
            const rolesResult = await rolesResponse.json();
            
            if (rolesResult.success) {
                this.roles = rolesResult.data;
                console.log('Rôles chargés:', this.roles);
            } else {
                console.error('Erreur rôles:', rolesResult.message);
                this.roles = [];
            }
            
        } catch (error) {
            console.error('Erreur lors du chargement des données:', error);
            this.elections = [];
            this.roles = [];
        }
    }

    bindEvents() {
        // Déléguer les événements pour les éléments dynamiques
        document.addEventListener('change', (e) => {
            if (e.target.classList.contains('election-select')) {
                this.handleElectionChange(e.target);
            } else if (e.target.classList.contains('role-select')) {
                this.handleRoleChange(e.target);
            } else if (e.target.classList.contains('geographic-type')) {
                this.handleGeographicTypeChange(e.target);
            }
        });
    }

    async handleElectionChange(selectElement) {
        const electionId = selectElement.value;
        const roleSelect = selectElement.closest('.role-item').querySelector('.role-select');
        const geographicTypeSelect = selectElement.closest('.role-item').querySelector('.geographic-type');
        const geographicIdSelect = selectElement.closest('.role-item').querySelector('.geographic-id');

        // Réinitialiser les dropdowns suivants
        this.resetSelect(roleSelect, 'Sélectionner d\'abord une élection');
        this.resetSelect(geographicTypeSelect, 'Sélectionner d\'abord un rôle');
        this.resetSelect(geographicIdSelect, 'Sélectionner d\'abord le type de zone');

        if (!electionId) {
            roleSelect.disabled = true;
            geographicTypeSelect.disabled = true;
            geographicIdSelect.disabled = true;
            return;
        }

        this.currentElectionId = electionId;

        try {
            // Charger les rôles pour cette élection
            const response = await fetch(`/admin/api/elections/${electionId}/roles`);
            const roles = await response.json();

            // Remplir le dropdown des rôles
            this.populateSelect(roleSelect, roles, 'id', 'display_name');
            roleSelect.disabled = false;

        } catch (error) {
            console.error('Erreur lors du chargement des rôles:', error);
            this.showError(roleSelect, 'Erreur lors du chargement des rôles');
        }
    }

    async handleRoleChange(selectElement) {
        const roleId = selectElement.value;
        const electionId = selectElement.closest('.role-item').querySelector('.election-select').value;
        const geographicTypeSelect = selectElement.closest('.role-item').querySelector('.geographic-type');
        const geographicIdSelect = selectElement.closest('.role-item').querySelector('.geographic-id');

        // Réinitialiser les dropdowns suivants
        this.resetSelect(geographicTypeSelect, 'Sélectionner d\'abord un rôle');
        this.resetSelect(geographicIdSelect, 'Sélectionner d\'abord le type de zone');

        if (!roleId || !electionId) {
            geographicTypeSelect.disabled = true;
            geographicIdSelect.disabled = true;
            return;
        }

        this.currentRoleId = roleId;

        try {
            // Trouver le nom du rôle
            const role = this.roles.find(r => r.id == roleId);
            const roleName = role ? role.name : roleId;

            // Charger les types géographiques pour ce rôle
            const response = await fetch(`/admin/api/elections/${electionId}/geographic-types/${roleName}`);
            const types = await response.json();

            // Remplir le dropdown des types géographiques
            this.populateGeographicTypes(geographicTypeSelect, types);
            geographicTypeSelect.disabled = false;

        } catch (error) {
            console.error('Erreur lors du chargement des types géographiques:', error);
            this.showError(geographicTypeSelect, 'Erreur lors du chargement des types');
        }
    }

    async handleGeographicTypeChange(selectElement) {
        const geographicType = selectElement.value;
        const electionId = selectElement.closest('.role-item').querySelector('.election-select').value;
        const geographicIdSelect = selectElement.closest('.role-item').querySelector('.geographic-id');

        // Réinitialiser le dropdown suivant
        this.resetSelect(geographicIdSelect, 'Sélectionner d\'abord le type de zone');

        if (!geographicType || !electionId) {
            geographicIdSelect.disabled = true;
            return;
        }

        this.currentGeographicType = geographicType;

        try {
            // Charger les entités géographiques
            const response = await fetch(`/admin/api/elections/${electionId}/geographic-entities/${geographicType}`);
            const entities = await response.json();

            // Remplir le dropdown des entités géographiques
            this.populateGeographicEntities(geographicIdSelect, entities, geographicType);
            geographicIdSelect.disabled = false;

        } catch (error) {
            console.error('Erreur lors du chargement des entités géographiques:', error);
            this.showError(geographicIdSelect, 'Erreur lors du chargement des zones');
        }
    }

    populateSelect(selectElement, data, valueField, textField) {
        selectElement.innerHTML = '<option value="">Sélectionner...</option>';
        
        data.forEach(item => {
            const option = document.createElement('option');
            option.value = item[valueField];
            option.textContent = item[textField];
            selectElement.appendChild(option);
        });
    }

    populateGeographicTypes(selectElement, types) {
        selectElement.innerHTML = '<option value="">Sélectionner le type de zone</option>';
        
        const typeLabels = {
            'region': 'Région',
            'department': 'Département',
            'commune': 'Commune',
            'sous_prefecture': 'Sous-préfecture',
            'voting_place': 'Lieu de vote',
            'voting_office': 'Bureau de vote'
        };

        types.forEach(type => {
            const option = document.createElement('option');
            option.value = type;
            option.textContent = typeLabels[type] || type;
            selectElement.appendChild(option);
        });
    }

    populateGeographicEntities(selectElement, entities, type) {
        selectElement.innerHTML = '<option value="">Sélectionner une zone</option>';
        
        if (entities.length === 0) {
            const option = document.createElement('option');
            option.value = '';
            option.textContent = 'Aucune zone disponible pour cette élection';
            option.disabled = true;
            selectElement.appendChild(option);
            return;
        }

        entities.forEach(entity => {
            const option = document.createElement('option');
            option.value = entity.id;
            
            // Formater le texte selon le type
            let displayText = entity.name;
            if (type === 'voting_place' && entity.commune) {
                displayText = `${entity.name} (${entity.commune.name})`;
            } else if (type === 'voting_office' && entity.voting_place) {
                displayText = `${entity.name} - ${entity.voting_place.name}`;
            }
            
            option.textContent = displayText;
            selectElement.appendChild(option);
        });
    }

    resetSelect(selectElement, placeholder) {
        selectElement.innerHTML = `<option value="">${placeholder}</option>`;
        selectElement.disabled = true;
    }

    showError(selectElement, message) {
        selectElement.innerHTML = `<option value="">${message}</option>`;
        selectElement.disabled = true;
    }

    // Méthode pour initialiser un nouveau rôle
    initRoleDropdowns(roleElement) {
        const electionSelect = roleElement.querySelector('.election-select');
        const roleSelect = roleElement.querySelector('.role-select');
        const geographicTypeSelect = roleElement.querySelector('.geographic-type');
        const geographicIdSelect = roleElement.querySelector('.geographic-id');

        console.log('Initialisation des dropdowns:', {
            electionSelect: electionSelect ? 'Trouvé' : 'NON TROUVÉ',
            roleSelect: roleSelect ? 'Trouvé' : 'NON TROUVÉ',
            elections: this.elections?.length || 0,
            roles: this.roles?.length || 0
        });

        // Vérifier que les éléments existent
        if (!electionSelect || !roleSelect) {
            console.error('Éléments dropdown non trouvés!');
            return;
        }

        // Remplir le dropdown des élections
        if (this.elections && this.elections.length > 0) {
            console.log('Remplissage des élections:', this.elections);
            this.populateSelect(electionSelect, this.elections, 'id', 'title');
            console.log('Élections ajoutées au dropdown');
        } else {
            console.error('Aucune élection trouvée');
            electionSelect.innerHTML = '<option value="">Aucune élection disponible</option>';
        }

        // Remplir le dropdown des rôles
        if (this.roles && this.roles.length > 0) {
            console.log('Remplissage des rôles:', this.roles);
            this.populateSelect(roleSelect, this.roles, 'id', 'display_name');
            console.log('Rôles ajoutés au dropdown');
        } else {
            console.error('Aucun rôle trouvé');
            roleSelect.innerHTML = '<option value="">Aucun rôle disponible</option>';
        }

        // Réinitialiser les autres dropdowns
        if (geographicTypeSelect) {
            this.resetSelect(geographicTypeSelect, 'Sélectionner d\'abord un rôle');
        }
        if (geographicIdSelect) {
            this.resetSelect(geographicIdSelect, 'Sélectionner d\'abord le type de zone');
        }
        
        console.log('Dropdowns initialisés pour le rôle:', roleElement);
    }
}

// Initialiser le système de dropdowns dynamiques
let dynamicDropdowns;

document.addEventListener('DOMContentLoaded', function() {
    dynamicDropdowns = new DynamicDropdowns();
    dynamicDropdowns.init();
});










