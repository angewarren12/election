// Gestion des modals pour les utilisateurs
class UserManagementModal {
    constructor() {
        this.modal = document.getElementById('userManagementModal');
        this.overlay = document.getElementById('userModalOverlay');
        this.title = document.getElementById('userModalTitle');
        this.content = document.getElementById('userModalContent');
        this.form = document.getElementById('userForm');
        this.saveButton = document.getElementById('saveUserModal');
        this.saveButtonText = document.getElementById('saveButtonText');
        
        this.roleIndex = 0;
        this.roles = [];
        this.elections = [];
        this.geographicData = {};
        
        this.init();
    }

    init() {
        this.bindEvents();
        this.loadInitialData();
    }

    bindEvents() {
        // Fermer le modal
        document.getElementById('closeUserModal').addEventListener('click', () => this.close());
        document.getElementById('cancelUserModal').addEventListener('click', () => this.close());
        this.overlay.addEventListener('click', () => this.close());

        // Échapper pour fermer
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && this.modal.classList.contains('block')) {
                this.close();
            }
        });

        // Soumission du formulaire
        this.form.addEventListener('submit', (e) => this.handleSubmit(e));
    }

    async loadInitialData() {
        try {
            // Utiliser les données de dynamicDropdowns si disponibles
            if (window.dynamicDropdowns) {
                this.roles = window.dynamicDropdowns.roles || [];
                this.elections = window.dynamicDropdowns.elections || [];
            } else {
                this.roles = [];
                this.elections = [];
            }

            console.log('Données chargées:', {
                roles: this.roles,
                elections: this.elections
            });
        } catch (error) {
            console.error('Erreur lors du chargement des données:', error);
            this.showNotification('Erreur lors du chargement des données', 'error');
        }
    }

    open(mode = 'create', userId = null) {
        this.mode = mode;
        this.userId = userId;
        this.roleIndex = 0;

        // Mettre à jour le titre et le bouton
        if (mode === 'create') {
            this.title.textContent = 'Créer un Utilisateur';
            this.saveButtonText.textContent = 'Créer';
            this.form.action = '/admin/users';
            this.form.method = 'POST';
            this.showCreateContent();
        } else if (mode === 'edit') {
            this.title.textContent = 'Modifier l\'Utilisateur';
            this.saveButtonText.textContent = 'Modifier';
            this.form.action = `/admin/users/${userId}`;
            this.form.method = 'POST';
            this.form.innerHTML += '<input type="hidden" name="_method" value="PUT">';
            this.loadUserData(userId);
        } else if (mode === 'view') {
            this.title.textContent = 'Détails de l\'Utilisateur';
            this.saveButton.style.display = 'none';
            this.loadUserData(userId);
        }

        this.modal.classList.remove('hidden');
        this.modal.classList.add('block');
        document.body.classList.add('overflow-hidden');
    }

    close() {
        this.modal.classList.add('hidden');
        this.modal.classList.remove('block');
        document.body.classList.remove('overflow-hidden');
        this.clearForm();
    }

    async showCreateContent() {
        const template = document.getElementById('createUserTemplate');
        this.content.innerHTML = template.innerHTML;
        
        // Attendre un peu pour que le DOM soit prêt
        await new Promise(resolve => setTimeout(resolve, 50));
        
        await this.setupCreateHandlers();
    }

    showViewContent(userData) {
        // Debug: Afficher les données reçues
        console.log('Données utilisateur reçues:', userData);
        console.log('Rôles utilisateur:', userData.geographic_assignments);
        console.log('Assignations géographiques:', userData.geographic_assignments);
        
        const template = document.getElementById('viewUserTemplate');
        this.content.innerHTML = template.innerHTML;
        
        // Remplir les données
        document.getElementById('view_name').textContent = userData.name || '-';
        document.getElementById('view_email').textContent = userData.email || '-';
        document.getElementById('view_phone').textContent = userData.phone || '-';
        document.getElementById('view_address').textContent = userData.address || '-';
        
        // Informations supplémentaires
        const additionalInfo = document.getElementById('view_additional_info');
        if (additionalInfo) {
            additionalInfo.innerHTML = `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                    <div class="bg-gray-50 p-3 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-calendar-plus text-blue-600 mr-2"></i>
                            <span class="text-sm font-medium text-gray-700">Créé le:</span>
                        </div>
                        <p class="text-sm text-gray-600 mt-1">${new Date(userData.created_at).toLocaleDateString('fr-FR', {
                            year: 'numeric',
                            month: 'long',
                            day: 'numeric',
                            hour: '2-digit',
                            minute: '2-digit'
                        })}</p>
                    </div>
                    <div class="bg-gray-50 p-3 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-clock text-green-600 mr-2"></i>
                            <span class="text-sm font-medium text-gray-700">Dernière mise à jour:</span>
                        </div>
                        <p class="text-sm text-gray-600 mt-1">${new Date(userData.updated_at).toLocaleDateString('fr-FR', {
                            year: 'numeric',
                            month: 'long',
                            day: 'numeric',
                            hour: '2-digit',
                            minute: '2-digit'
                        })}</p>
                    </div>
                </div>
            `;
        }
        
        // Statut
        const statusElement = document.getElementById('view_status');
        if (userData.is_active) {
            statusElement.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800';
            statusElement.textContent = 'Actif';
        } else {
            statusElement.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800';
            statusElement.textContent = 'Inactif';
        }

        // Rôles et Assignations Géographiques
        const rolesContainer = document.getElementById('view_roles');
        if (userData.geographic_assignments && userData.geographic_assignments.length > 0) {
            rolesContainer.innerHTML = userData.geographic_assignments.map(geoAssignment => {
                // L'assignation géographique contient déjà le rôle et l'élection
                const role = geoAssignment.role;
                const election = geoAssignment.election;
                
                return `
                    <div class="bg-white border border-gray-200 rounded-lg p-6 mb-4">
                        <div class="flex justify-between items-start mb-4">
                            <div class="flex-1">
                                <h6 class="font-semibold text-gray-900 text-lg">${role ? role.display_name : 'Rôle non défini'}</h6>
                                <p class="text-sm text-gray-600 mt-1">${role ? role.description || '' : ''}</p>
                                <div class="mt-2">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        <i class="fas fa-vote-yea mr-1"></i>
                                        ${election ? election.name : 'Non spécifiée'}
                                    </span>
                                </div>
                            </div>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium ${geoAssignment.is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}">
                                <i class="fas fa-${geoAssignment.is_active ? 'check-circle' : 'times-circle'} mr-1"></i>
                                ${geoAssignment.is_active ? 'Actif' : 'Inactif'}
                            </span>
                        </div>
                        
                        ${geoAssignment ? `
                            <div class="border-t pt-4">
                                <h7 class="font-semibold text-gray-800 mb-3 flex items-center">
                                    <i class="fas fa-sitemap mr-2 text-purple-600"></i>
                                    Hiérarchie d'Assignation
                                </h7>
                                
                                <!-- Affichage de la hiérarchie selon le rôle -->
                                <div class="bg-gradient-to-r from-blue-50 to-purple-50 rounded-lg p-4 mb-4">
                                    <div class="flex items-center justify-center space-x-2 text-sm">
                                        ${this.buildHierarchyDisplay(role ? role.name : 'unknown', geoAssignment, election)}
                                    </div>
                                </div>
                                
                                <!-- Détails géographiques complets -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                    ${geoAssignment.region ? `
                                        <div class="flex items-center p-2 bg-gray-50 rounded">
                                            <i class="fas fa-globe-africa text-blue-600 mr-2"></i>
                                            <span class="text-sm font-medium">Région:</span>
                                            <span class="text-sm text-gray-700 ml-2">${geoAssignment.region.name}</span>
                                        </div>
                                    ` : ''}
                                    ${geoAssignment.department ? `
                                        <div class="flex items-center p-2 bg-gray-50 rounded">
                                            <i class="fas fa-building text-green-600 mr-2"></i>
                                            <span class="text-sm font-medium">Département:</span>
                                            <span class="text-sm text-gray-700 ml-2">${geoAssignment.department.name}</span>
                                        </div>
                                    ` : ''}
                                    ${geoAssignment.commune ? `
                                        <div class="flex items-center p-2 bg-gray-50 rounded">
                                            <i class="fas fa-city text-orange-600 mr-2"></i>
                                            <span class="text-sm font-medium">Commune:</span>
                                            <span class="text-sm text-gray-700 ml-2">${geoAssignment.commune.name}</span>
                                        </div>
                                    ` : ''}
                                    ${geoAssignment.sous_prefecture ? `
                                        <div class="flex items-center p-2 bg-gray-50 rounded">
                                            <i class="fas fa-map-pin text-red-600 mr-2"></i>
                                            <span class="text-sm font-medium">Sous-préfecture:</span>
                                            <span class="text-sm text-gray-700 ml-2">${geoAssignment.sous_prefecture.name}</span>
                                        </div>
                                    ` : ''}
                                    ${geoAssignment.voting_place ? `
                                        <div class="flex items-center p-2 bg-gray-50 rounded">
                                            <i class="fas fa-vote-yea text-purple-600 mr-2"></i>
                                            <span class="text-sm font-medium">Lieu de vote:</span>
                                            <span class="text-sm text-gray-700 ml-2">${geoAssignment.voting_place.name}</span>
                                        </div>
                                    ` : ''}
                                    ${geoAssignment.voting_office ? `
                                        <div class="flex items-center p-2 bg-gray-50 rounded">
                                            <i class="fas fa-landmark text-indigo-600 mr-2"></i>
                                            <span class="text-sm font-medium">Bureau de vote:</span>
                                            <span class="text-sm text-gray-700 ml-2">${geoAssignment.voting_office.name}</span>
                                        </div>
                                    ` : ''}
                                </div>
                                <div class="mt-3 text-xs text-gray-500">
                                    <i class="fas fa-calendar-alt mr-1"></i>
                                    Assigné le: ${new Date(geoAssignment.assigned_at).toLocaleDateString('fr-FR')}
                                </div>
                            </div>
                        ` : `
                            <div class="border-t pt-4">
                                <p class="text-gray-500 text-sm text-center py-2">
                                    <i class="fas fa-exclamation-triangle mr-1"></i>
                                    Aucune assignation géographique
                                </p>
                            </div>
                        `}
                    </div>
                `;
            }).join('');
        } else {
            rolesContainer.innerHTML = `
                <div class="text-center py-8">
                    <i class="fas fa-user-slash text-4xl text-gray-300 mb-4"></i>
                    <p class="text-gray-500 text-lg">Aucun rôle assigné</p>
                    <p class="text-gray-400 text-sm mt-2">Cet utilisateur n'a pas encore de rôles assignés</p>
                </div>
            `;
        }
    }

    buildHierarchyDisplay(roleName, geoAssignment, election) {
        const hierarchy = [];
        
        // Toujours commencer par l'élection
        hierarchy.push(`
            <div class="flex items-center bg-white px-3 py-2 rounded-lg shadow-sm border">
                <i class="fas fa-vote-yea text-blue-600 mr-2"></i>
                <span class="font-medium text-gray-800">${election ? election.name : 'Élection'}</span>
            </div>
        `);
        
        // Ajouter les flèches et les niveaux selon le rôle
        switch (roleName) {
            case 'voting_office_supervisor':
                // Élection → Lieu de vote → Bureau de vote
                // Utiliser le lieu de vote direct ou celui du bureau de vote
                const votingPlace = geoAssignment.voting_place || geoAssignment.voting_office?.voting_place;
                if (votingPlace) {
                    hierarchy.push(`
                        <i class="fas fa-arrow-right text-gray-400"></i>
                        <div class="flex items-center bg-white px-3 py-2 rounded-lg shadow-sm border">
                            <i class="fas fa-vote-yea text-purple-600 mr-2"></i>
                            <span class="font-medium text-gray-800">${votingPlace.name}</span>
                        </div>
                    `);
                }
                if (geoAssignment.voting_office) {
                    hierarchy.push(`
                        <i class="fas fa-arrow-right text-gray-400"></i>
                        <div class="flex items-center bg-white px-3 py-2 rounded-lg shadow-sm border">
                            <i class="fas fa-landmark text-indigo-600 mr-2"></i>
                            <span class="font-medium text-gray-800">${geoAssignment.voting_office.name}</span>
                        </div>
                    `);
                }
                break;
                
            case 'voting_place_supervisor':
                // Élection → Lieu de vote
                if (geoAssignment.voting_place) {
                    hierarchy.push(`
                        <i class="fas fa-arrow-right text-gray-400"></i>
                        <div class="flex items-center bg-white px-3 py-2 rounded-lg shadow-sm border">
                            <i class="fas fa-vote-yea text-purple-600 mr-2"></i>
                            <span class="font-medium text-gray-800">${geoAssignment.voting_place.name}</span>
                        </div>
                    `);
                }
                break;
                
            case 'commune_supervisor':
                // Élection → Commune
                if (geoAssignment.commune) {
                    hierarchy.push(`
                        <i class="fas fa-arrow-right text-gray-400"></i>
                        <div class="flex items-center bg-white px-3 py-2 rounded-lg shadow-sm border">
                            <i class="fas fa-city text-orange-600 mr-2"></i>
                            <span class="font-medium text-gray-800">${geoAssignment.commune.name}</span>
                        </div>
                    `);
                }
                break;
                
            case 'sous_prefecture_supervisor':
                // Élection → Sous-Préfecture
                if (geoAssignment.sous_prefecture) {
                    hierarchy.push(`
                        <i class="fas fa-arrow-right text-gray-400"></i>
                        <div class="flex items-center bg-white px-3 py-2 rounded-lg shadow-sm border">
                            <i class="fas fa-map-pin text-red-600 mr-2"></i>
                            <span class="font-medium text-gray-800">${geoAssignment.sous_prefecture.name}</span>
                        </div>
                    `);
                }
                break;
                
            case 'department_supervisor':
                // Élection → Département
                if (geoAssignment.department) {
                    hierarchy.push(`
                        <i class="fas fa-arrow-right text-gray-400"></i>
                        <div class="flex items-center bg-white px-3 py-2 rounded-lg shadow-sm border">
                            <i class="fas fa-building text-green-600 mr-2"></i>
                            <span class="font-medium text-gray-800">${geoAssignment.department.name}</span>
                        </div>
                    `);
                }
                break;
                
            case 'region_supervisor':
                // Élection → Région
                if (geoAssignment.region) {
                    hierarchy.push(`
                        <i class="fas fa-arrow-right text-gray-400"></i>
                        <div class="flex items-center bg-white px-3 py-2 rounded-lg shadow-sm border">
                            <i class="fas fa-globe-africa text-blue-600 mr-2"></i>
                            <span class="font-medium text-gray-800">${geoAssignment.region.name}</span>
                        </div>
                    `);
                }
                break;
                
            case 'admin':
                // Admin → Accès global
                hierarchy.push(`
                    <i class="fas fa-arrow-right text-gray-400"></i>
                    <div class="flex items-center bg-white px-3 py-2 rounded-lg shadow-sm border">
                        <i class="fas fa-crown text-yellow-600 mr-2"></i>
                        <span class="font-medium text-gray-800">Accès Global</span>
                    </div>
                `);
                break;
                
            default:
                // Rôle non reconnu
                hierarchy.push(`
                    <i class="fas fa-arrow-right text-gray-400"></i>
                    <div class="flex items-center bg-white px-3 py-2 rounded-lg shadow-sm border">
                        <i class="fas fa-question-circle text-gray-600 mr-2"></i>
                        <span class="font-medium text-gray-800">Rôle non défini</span>
                    </div>
                `);
        }
        
        return hierarchy.join('');
    }

    async setupCreateHandlers() {
        // Bouton ajouter rôle
        document.getElementById('addRoleBtn').addEventListener('click', () => this.addRole());

        // Attendre que les données soient chargées avant d'ajouter le premier rôle
        await this.waitForData();
        this.addRole();
    }

    async waitForData() {
        // Charger directement les données si elles ne sont pas disponibles
        if (!window.dynamicDropdowns?.elections || window.dynamicDropdowns.elections.length === 0) {
            console.log('Chargement direct des données...');
            await this.loadDataDirectly();
        } else {
            // Utiliser les données existantes
            this.roles = window.dynamicDropdowns.roles || [];
            this.elections = window.dynamicDropdowns.elections || [];
        }
        
        console.log('Données finales disponibles:', {
            elections: this.elections?.length || 0,
            roles: this.roles?.length || 0
        });
    }

    async loadDataDirectly() {
        try {
            // Charger les élections
            const electionsResponse = await fetch('/admin/api/dropdowns/elections');
            const electionsResult = await electionsResponse.json();
            
            if (electionsResult.success) {
                this.elections = electionsResult.data;
                console.log('Élections chargées directement:', this.elections);
            }

            // Charger les rôles
            const rolesResponse = await fetch('/admin/api/dropdowns/roles');
            const rolesResult = await rolesResponse.json();
            
            if (rolesResult.success) {
                this.roles = rolesResult.data;
                console.log('Rôles chargés directement:', this.roles);
            }
        } catch (error) {
            console.error('Erreur lors du chargement direct:', error);
        }
    }

    addRole() {
        const template = document.getElementById('roleTemplate');
        const roleElement = template.content.cloneNode(true);
        
        // Mettre à jour l'index
        const roleNumber = this.roleIndex + 1;
        roleElement.querySelector('.role-number').textContent = roleNumber;
        
        // Mettre à jour les noms des champs
        const inputs = roleElement.querySelectorAll('select, input');
        inputs.forEach(input => {
            if (input.name) {
                input.name = input.name.replace('INDEX', this.roleIndex);
            }
        });

        // Ajouter au conteneur d'abord
        document.getElementById('rolesContainer').appendChild(roleElement);
        
        // Puis initialiser les dropdowns
        setTimeout(() => {
            this.initRoleDropdowns(roleElement);
        }, 100);

        // Gérer la suppression du rôle
        const removeBtn = roleElement.querySelector('.remove-role');
        if (removeBtn) {
            removeBtn.addEventListener('click', () => {
            // Trouver l'élément parent dans le DOM
            const roleContainer = document.getElementById('rolesContainer');
            const roleItems = roleContainer.querySelectorAll('.role-item');
            const currentIndex = Array.from(roleItems).indexOf(roleElement.querySelector('.role-item'));
            
            if (currentIndex !== -1) {
                roleItems[currentIndex].remove();
            } else {
                // Fallback: supprimer par le parent
                const parentElement = roleElement.parentNode;
                if (parentElement) {
                    parentElement.remove();
                }
            }
            this.updateRoleNumbers();
            });
        }

        this.roleIndex++;
    }


    updateRoleNumbers() {
        const roleItems = document.querySelectorAll('.role-item');
        roleItems.forEach((item, index) => {
            item.querySelector('.role-number').textContent = index + 1;
        });
    }

    async loadUserData(userId) {
        try {
            const response = await fetch(`/admin/users/${userId}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            });
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            const userData = await response.json();
            
            if (this.mode === 'view') {
                this.showViewContent(userData);
            } else {
                this.showEditContent(userData);
            }
        } catch (error) {
            console.error('Erreur lors du chargement des données utilisateur:', error);
            this.showNotification('Erreur lors du chargement des données', 'error');
        }
    }

    showEditContent(userData) {
        // Similaire à showCreateContent mais avec les données pré-remplies
        this.showCreateContent();
        
        // Pré-remplir les champs
        document.getElementById('modal_name').value = userData.name || '';
        document.getElementById('modal_email').value = userData.email || '';
        document.getElementById('modal_phone').value = userData.phone || '';
        document.getElementById('modal_address').value = userData.address || '';
        
        // Les champs de mot de passe ne sont pas pré-remplis pour la sécurité
        document.getElementById('modal_password').required = false;
        document.getElementById('modal_password_confirmation').required = false;
        
        // Stocker l'ID de l'utilisateur pour la mise à jour
        this.editingUserId = userData.id;
        
        // Ajouter les rôles existants
        if (userData.user_roles && userData.user_roles.length > 0) {
            // Vider les rôles existants
            const rolesContainer = document.getElementById('rolesContainer');
            rolesContainer.innerHTML = '';
            
            // Ajouter chaque rôle existant
            userData.user_roles.forEach((userRole, index) => {
                this.addRole();
                
                // Attendre que le DOM soit mis à jour
                setTimeout(() => {
                    const lastRole = document.querySelector('.role-item:last-child');
                    if (lastRole) {
                        // Pré-remplir l'élection
                        const electionSelect = lastRole.querySelector('.election-select');
                        if (electionSelect && userRole.election) {
                            electionSelect.value = userRole.election.id;
                            // Déclencher le changement pour charger les rôles
                            electionSelect.dispatchEvent(new Event('change'));
                        }
                        
                        // Attendre que les rôles soient chargés
                        setTimeout(() => {
                            const roleSelect = lastRole.querySelector('.role-select');
                            if (roleSelect && userRole.role) {
                                roleSelect.value = userRole.role.id;
                                // Déclencher le changement pour charger les types géographiques
                                roleSelect.dispatchEvent(new Event('change'));
                            }
                            
                            // Attendre que les types géographiques soient chargés
                            setTimeout(() => {
                                const geoTypeSelect = lastRole.querySelector('.geographic-type');
                                const geoIdSelect = lastRole.querySelector('.geographic-id');
                                
                                if (geoTypeSelect && geoIdSelect) {
                                    // Trouver l'assignation géographique correspondante
                                    const geoAssignment = userData.geographic_assignments?.find(ga => 
                                        ga.election_id === userRole.election_id
                                    );
                                    
                                    if (geoAssignment) {
                                        // Déterminer le type géographique basé sur les données
                                        let geoType = '';
                                        if (geoAssignment.voting_office_id) {
                                            geoType = 'voting_office';
                                        } else if (geoAssignment.voting_place_id) {
                                            geoType = 'voting_place';
                                        } else if (geoAssignment.commune_id) {
                                            geoType = 'commune';
                                        } else if (geoAssignment.department_id) {
                                            geoType = 'department';
                                        } else if (geoAssignment.region_id) {
                                            geoType = 'region';
                                        }
                                        
                                        if (geoType) {
                                            geoTypeSelect.value = geoType;
                                            geoTypeSelect.dispatchEvent(new Event('change'));
                                            
                                            // Attendre que les entités géographiques soient chargées
                                            setTimeout(() => {
                                                let geoId = '';
                                                if (geoAssignment.voting_office_id) {
                                                    geoId = geoAssignment.voting_office_id;
                                                } else if (geoAssignment.voting_place_id) {
                                                    geoId = geoAssignment.voting_place_id;
                                                } else if (geoAssignment.commune_id) {
                                                    geoId = geoAssignment.commune_id;
                                                } else if (geoAssignment.department_id) {
                                                    geoId = geoAssignment.department_id;
                                                } else if (geoAssignment.region_id) {
                                                    geoId = geoAssignment.region_id;
                                                }
                                                
                                                if (geoId) {
                                                    geoIdSelect.value = geoId;
                                                }
                                            }, 200);
                                        }
                                    }
                                }
                            }, 200);
                        }, 200);
                    }
                }, 100);
            });
        }
    }

    async handleSubmit(e) {
        e.preventDefault();
        
        if (this.mode === 'view') return;

        const formData = new FormData(this.form);
        const submitButton = this.saveButton;
        const originalText = submitButton.innerHTML;
        
        // Désactiver le bouton et afficher le loading
        submitButton.disabled = true;
        submitButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Enregistrement...';

        try {
            // Déterminer l'URL et la méthode selon le mode
            let url = this.form.action;
            let method = this.form.method;
            
            if (this.mode === 'edit' && this.editingUserId) {
                url = `/admin/users/${this.editingUserId}`;
                method = 'PUT';
                formData.append('_method', 'PUT');
            }
            
            const response = await fetch(url, {
                method: method,
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });

            // Vérifier le type de contenu de la réponse
            const contentType = response.headers.get('content-type');
            
            if (response.ok) {
                if (contentType && contentType.includes('application/json')) {
                    // Réponse JSON
                    const result = await response.json();
                    this.showNotification(result.message || 'Utilisateur enregistré avec succès', 'success');
                    this.close();
                    window.location.reload();
                } else {
                    // Réponse HTML (redirection ou page de succès)
                    this.showNotification('Utilisateur enregistré avec succès', 'success');
                    this.close();
                    window.location.reload();
                }
            } else {
                // Gérer les erreurs
                if (contentType && contentType.includes('application/json')) {
                    const result = await response.json();
                    this.showValidationErrors(result.errors || {});
                    this.showNotification(result.message || 'Erreur lors de l\'enregistrement', 'error');
                } else {
                    // Erreur HTML
                    this.showNotification('Erreur lors de l\'enregistrement', 'error');
                }
            }
        } catch (error) {
            console.error('Erreur lors de la soumission:', error);
            // Si c'est une erreur de parsing JSON, c'est probablement un succès avec redirection
            if (error.message.includes('Unexpected token')) {
                this.showNotification('Utilisateur enregistré avec succès', 'success');
                this.close();
                window.location.reload();
            } else {
                this.showNotification('Erreur de connexion', 'error');
            }
        } finally {
            // Réactiver le bouton
            submitButton.disabled = false;
            submitButton.innerHTML = originalText;
        }
    }

    showValidationErrors(errors) {
        // Nettoyer les erreurs précédentes
        document.querySelectorAll('.error-message').forEach(el => {
            el.classList.add('hidden');
            el.textContent = '';
        });

        // Afficher les nouvelles erreurs
        Object.keys(errors).forEach(field => {
            const errorElement = document.querySelector(`[name="${field}"] + .error-message`);
            if (errorElement) {
                errorElement.textContent = errors[field][0];
                errorElement.classList.remove('hidden');
            }
        });
    }

    showNotification(message, type = 'info') {
        // Créer une notification toast
        const notification = document.createElement('div');
        notification.className = `fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg text-white ${
            type === 'success' ? 'bg-green-500' : 
            type === 'error' ? 'bg-red-500' : 'bg-blue-500'
        }`;
        notification.innerHTML = `
            <div class="flex items-center">
                <i class="fas ${type === 'success' ? 'fa-check' : type === 'error' ? 'fa-exclamation-triangle' : 'fa-info'} mr-2"></i>
                <span>${message}</span>
            </div>
        `;
        
        document.body.appendChild(notification);
        
        // Supprimer après 5 secondes
        setTimeout(() => {
            notification.remove();
        }, 5000);
    }

    clearForm() {
        this.form.reset();
        this.content.innerHTML = '';
        this.roleIndex = 0;
        this.saveButton.style.display = 'block';
    }

    // Méthode pour initialiser les dropdowns d'un rôle
    initRoleDropdowns(roleElement) {
        // Chercher les éléments dans le DOM plutôt que dans le fragment
        const roleItems = document.querySelectorAll('.role-item');
        const lastRoleItem = roleItems[roleItems.length - 1];
        
        const electionSelect = lastRoleItem?.querySelector('.election-select');
        const roleSelect = lastRoleItem?.querySelector('.role-select');
        const geographicTypeSelect = lastRoleItem?.querySelector('.geographic-type');
        const geographicIdSelect = lastRoleItem?.querySelector('.geographic-id');

        console.log('Initialisation des dropdowns (user-management):', {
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
            console.log('Remplissage des élections (user-management):', this.elections);
            this.populateSelect(electionSelect, this.elections, 'id', 'title');
            console.log('Élections ajoutées au dropdown (user-management)');
        } else {
            console.error('Aucune élection trouvée (user-management)');
            electionSelect.innerHTML = '<option value="">Aucune élection disponible</option>';
        }

        // Remplir le dropdown des rôles
        if (this.roles && this.roles.length > 0) {
            console.log('Remplissage des rôles (user-management):', this.roles);
            this.populateSelect(roleSelect, this.roles, 'id', 'display_name');
            console.log('Rôles ajoutés au dropdown (user-management)');
            
            // Ajouter l'événement de changement de rôle
            roleSelect.addEventListener('change', (e) => {
                const selectedRole = this.roles.find(role => role.id == e.target.value);
                if (selectedRole) {
                    this.updateGeographicTypes(lastRoleItem, selectedRole.name);
                }
            });
        } else {
            console.error('Aucun rôle trouvé (user-management)');
            roleSelect.innerHTML = '<option value="">Aucun rôle disponible</option>';
        }

        // Réinitialiser les autres dropdowns
        if (geographicTypeSelect) {
            this.resetSelect(geographicTypeSelect, 'Sélectionner d\'abord un rôle');
        }
        if (geographicIdSelect) {
            this.resetSelect(geographicIdSelect, 'Sélectionner d\'abord le type de zone');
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

    resetSelect(selectElement, placeholder) {
        selectElement.innerHTML = `<option value="">${placeholder}</option>`;
        selectElement.disabled = true;
    }

    // Mettre à jour les types géographiques selon le rôle
    updateGeographicTypes(roleItem, roleName) {
        const geographicTypeSelect = roleItem.querySelector('.geographic-type');
        const geographicIdSelect = roleItem.querySelector('.geographic-id');
        
        if (!geographicTypeSelect) return;

        // Types autorisés selon le rôle
        const allowedTypes = this.getAllowedZoneTypes(roleName);
        
        // Remplir le dropdown des types
        geographicTypeSelect.innerHTML = '<option value="">Sélectionner le type de zone</option>';
        allowedTypes.forEach(type => {
            const option = document.createElement('option');
            option.value = type;
            option.textContent = this.getZoneTypeLabel(type);
            geographicTypeSelect.appendChild(option);
        });
        
        geographicTypeSelect.disabled = false;
        
        // Ajouter l'événement de changement de type
        geographicTypeSelect.addEventListener('change', (e) => {
            if (e.target.value) {
                this.loadGeographicEntities(roleItem, e.target.value);
            } else {
                this.resetSelect(geographicIdSelect, 'Sélectionner d\'abord le type de zone');
            }
        });
        
        // Réinitialiser le dropdown des zones
        this.resetSelect(geographicIdSelect, 'Sélectionner d\'abord le type de zone');
    }

    // Obtenir les types de zones autorisés selon le rôle
    getAllowedZoneTypes(roleName) {
        const roleZoneMapping = {
            'admin': ['region', 'department', 'commune', 'sous_prefecture', 'voting_place', 'voting_office'],
            'region_supervisor': ['region'],
            'department_supervisor': ['department'],
            'commune_supervisor': ['commune'],
            'sous_prefecture_supervisor': ['sous_prefecture'],
            'voting_place_supervisor': ['voting_place'],
            'voting_office_supervisor': ['voting_office']
        };
        
        return roleZoneMapping[roleName] || [];
    }

    // Obtenir le label d'un type de zone
    getZoneTypeLabel(type) {
        const labels = {
            'region': 'Région',
            'department': 'Département',
            'commune': 'Commune',
            'sous_prefecture': 'Sous-préfecture',
            'voting_place': 'Lieu de vote',
            'voting_office': 'Bureau de vote'
        };
        return labels[type] || type;
    }

    // Charger les entités géographiques
    async loadGeographicEntities(roleItem, type) {
        const electionSelect = roleItem.querySelector('.election-select');
        const geographicIdSelect = roleItem.querySelector('.geographic-id');
        
        if (!electionSelect.value) {
            console.error('Aucune élection sélectionnée');
            return;
        }

        try {
            console.log(`Chargement des ${type} pour l'élection ${electionSelect.value}...`);
            const response = await fetch(`/admin/api/elections/${electionSelect.value}/geographic-entities/${type}`);
            const entities = await response.json();
            
            this.populateGeographicEntities(geographicIdSelect, entities, type);
            geographicIdSelect.disabled = false;
            
        } catch (error) {
            console.error('Erreur lors du chargement des entités géographiques:', error);
            geographicIdSelect.innerHTML = '<option value="">Erreur de chargement</option>';
        }
    }

    // Remplir le dropdown des entités géographiques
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
        
        console.log(`${entities.length} ${type} chargés`);
    }
}

// Initialiser le modal
let userModal;

document.addEventListener('DOMContentLoaded', function() {
    userModal = new UserManagementModal();
});

// Fonctions globales pour les boutons
function openCreateUserModal() {
    userModal.open('create');
}

function openEditUserModal(userId) {
    userModal.open('edit', userId);
}

function openViewUserModal(userId) {
    userModal.open('view', userId);
}
