<!-- Modal de Création d'Élection -->
<div x-data="electionCreateModal()" 
     x-show="show" 
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 z-50 overflow-y-auto"
     style="display: none;">
    
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm" @click="show = false"></div>
    
    <!-- Modal Container -->
    <div class="flex min-h-full items-center justify-center p-4">
        <div class="relative w-full max-w-2xl">
            <!-- Modal Content -->
            <div class="metro-card overflow-hidden">
                <!-- Header -->
                <div class="bg-gradient-to-r from-blue-600 to-purple-600 px-6 py-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-white bg-opacity-20 rounded-xl flex items-center justify-center mr-3">
                                <i class="fas fa-plus text-white text-lg"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-white">Nouvelle Élection</h3>
                                <p class="text-blue-100 text-sm">Créer une nouvelle élection</p>
                            </div>
                        </div>
                        <button @click="show = false" 
                                class="text-white hover:text-blue-200 transition-colors duration-200">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>
                </div>

                <!-- Form -->
                <form @submit.prevent="submitForm()" class="p-6">
                    <div class="space-y-6">
                        <!-- Nom de l'élection -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-vote-yea text-blue-600 mr-2"></i>Nom de l'élection *
                            </label>
                            <input type="text" 
                                   x-model="form.name"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200"
                                   placeholder="Ex: Élection Présidentielle 2025"
                                   required>
                            <div x-show="errors.name" class="mt-1 text-sm text-red-600" x-text="errors.name"></div>
                        </div>

                        <!-- Type d'élection -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-tags text-green-600 mr-2"></i>Type d'élection *
                            </label>
                            <select x-model="form.election_type_id"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200"
                                    required>
                                <option value="">Sélectionner un type</option>
                                <template x-for="type in electionTypes" :key="type.id">
                                    <option :value="type.id" x-text="type.name"></option>
                                </template>
                            </select>
                            <div x-show="errors.election_type_id" class="mt-1 text-sm text-red-600" x-text="errors.election_type_id"></div>
                        </div>

                        <!-- Dates -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fas fa-calendar-alt text-purple-600 mr-2"></i>Date de début *
                                </label>
                                <input type="datetime-local" 
                                       x-model="form.start_date"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200"
                                       required>
                                <div x-show="errors.start_date" class="mt-1 text-sm text-red-600" x-text="errors.start_date"></div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fas fa-calendar-check text-orange-600 mr-2"></i>Date de fin *
                                </label>
                                <input type="datetime-local" 
                                       x-model="form.end_date"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200"
                                       required>
                                <div x-show="errors.end_date" class="mt-1 text-sm text-red-600" x-text="errors.end_date"></div>
                            </div>
                        </div>

                        <!-- Statut -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-flag text-indigo-600 mr-2"></i>Statut
                            </label>
                            <select x-model="form.status"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                                <option value="draft">Brouillon</option>
                                <option value="active">Active</option>
                                <option value="completed">Terminée</option>
                            </select>
                        </div>

                        <!-- Description -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-align-left text-gray-600 mr-2"></i>Description
                            </label>
                            <textarea x-model="form.description"
                                      rows="3"
                                      class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200"
                                      placeholder="Description de l'élection..."></textarea>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center justify-end space-x-3 mt-8 pt-6 border-t border-gray-200">
                        <button type="button" 
                                @click="show = false"
                                class="px-6 py-3 text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl font-medium transition-colors duration-200">
                            <i class="fas fa-times mr-2"></i>Annuler
                        </button>
                        <button type="submit" 
                                :disabled="loading"
                                class="px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-xl font-medium hover:from-blue-700 hover:to-purple-700 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-200">
                            <i class="fas fa-save mr-2" x-show="!loading"></i>
                            <i class="fas fa-spinner fa-spin mr-2" x-show="loading"></i>
                            <span x-text="loading ? 'Création...' : 'Créer l\'élection'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Fonction Alpine.js pour le modal
function electionCreateModal() {
    return {
        show: false,
        loading: false,
        electionTypes: [],
        form: {
            name: '',
            election_type_id: '',
            start_date: '',
            end_date: '',
            description: '',
            status: 'draft'
        },
        errors: {},
        
        async open() {
            this.show = true;
            this.resetForm();
            await this.loadElectionTypes();
        },
        
        close() {
            this.show = false;
            this.resetForm();
        },
        
        resetForm() {
            this.form = {
                name: '',
                election_type_id: '',
                start_date: '',
                end_date: '',
                description: '',
                status: 'draft'
            };
            this.errors = {};
            this.loading = false;
        },
        
        async loadElectionTypes() {
            try {
                const response = await fetch('/api/election-types');
                const data = await response.json();
                this.electionTypes = data.electionTypes || [];
            } catch (error) {
                console.error('Erreur lors du chargement des types d\'élection:', error);
                this.electionTypes = [];
            }
        },
        
        async submitForm() {
            this.loading = true;
            this.errors = {};
            
            // Validation côté client
            if (!this.form.name) {
                this.errors.name = 'Le nom est requis';
                this.loading = false;
                return;
            }
            
            if (!this.form.election_type_id) {
                this.errors.election_type_id = 'Le type d\'élection est requis';
                this.loading = false;
                return;
            }
            
            if (!this.form.start_date) {
                this.errors.start_date = 'La date de début est requise';
                this.loading = false;
                return;
            }
            
            if (!this.form.end_date) {
                this.errors.end_date = 'La date de fin est requise';
                this.loading = false;
                return;
            }
            
            try {
                console.log('Envoi de la requête:', this.form);
                
                const response = await fetch('/api/elections', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify(this.form)
                });
                
                console.log('Réponse reçue:', response.status, response.statusText);
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const text = await response.text();
                console.log('Contenu de la réponse:', text);
                
                let data;
                try {
                    data = JSON.parse(text);
                } catch (parseError) {
                    console.error('Erreur de parsing JSON:', parseError);
                    console.error('Contenu reçu:', text);
                    throw new Error('Réponse non-JSON reçue du serveur');
                }
                
                console.log('Données parsées:', data);
                
                if (data.success) {
                    this.close();
                    // Rediriger vers la page de détails de l'élection créée
                    window.location.href = `/elections/${data.election.id}`;
                } else {
                    this.errors = data.errors || {};
                    console.error('Erreurs de validation:', this.errors);
                }
            } catch (error) {
                console.error('Erreur détaillée:', error);
                alert('Une erreur est survenue lors de la création de l\'élection: ' + error.message);
            } finally {
                this.loading = false;
            }
        }
    };
}

// Fonction globale pour ouvrir le modal
function openElectionCreateModal() {
    const modal = document.querySelector('[x-data*="electionCreateModal"]');
    if (modal) {
        modal._x_dataStack[0].open();
    }
}
</script>
