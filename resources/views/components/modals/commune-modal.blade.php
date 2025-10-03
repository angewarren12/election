<!-- Modal de Gestion des Communes -->
<div id="communeModal"
     x-data="communeModal()" 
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
    <div class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm" @click="close()"></div>
    
    <!-- Modal Container -->
    <div class="flex min-h-full items-center justify-center p-4">
        <div class="relative w-full max-w-lg">
            <!-- Modal Content -->
            <div class="metro-card overflow-hidden">
                <!-- Header -->
                <div class="bg-gradient-to-r from-purple-600 to-pink-600 px-6 py-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-white bg-opacity-20 rounded-xl flex items-center justify-center mr-3">
                                <i class="fas fa-city text-white text-lg"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-white" x-text="isEdit ? 'Modifier la Commune' : 'Nouvelle Commune'"></h3>
                                <p class="text-purple-100 text-sm" x-text="isEdit ? 'Modifier les informations de la commune' : 'Créer une nouvelle commune'"></p>
                            </div>
                        </div>
                        <button @click="close()" 
                                class="text-white hover:text-purple-200 transition-colors duration-200">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>
                </div>

                <!-- Form -->
                <form @submit.prevent="submitForm()" class="p-6" id="communeForm">
                    <input type="hidden" name="_token" :value="csrfToken">
                    <input type="hidden" name="_method" :value="isEdit ? 'PUT' : 'POST'">
                    <div class="space-y-6">
                        <!-- Nom de la commune -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-city text-purple-600 mr-2"></i>Nom de la commune *
                            </label>
                            <input type="text" 
                                   x-model="form.name"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200"
                                   placeholder="Ex: Cocody"
                                   required>
                            <div x-show="errors.name" class="mt-1 text-sm text-red-600" x-text="errors.name"></div>
                        </div>

                        <!-- Code de la commune -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-code text-blue-600 mr-2"></i>Code de la commune *
                            </label>
                            <input type="text" 
                                   x-model="form.code"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200"
                                   placeholder="Ex: COC"
                                   required>
                            <div x-show="errors.code" class="mt-1 text-sm text-red-600" x-text="errors.code"></div>
                        </div>

                        <!-- Département -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-building text-green-600 mr-2"></i>Département *
                            </label>
                            <select x-model="form.department_id"
                                    @change="loadSousPrefectures()"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200"
                                    required>
                                <option value="">Sélectionner un département</option>
                                @foreach(\App\Models\Department::where('is_active', true)->with('region')->get() as $department)
                                    <option value="{{ $department->id }}">{{ $department->name }} ({{ $department->region->name }})</option>
                                @endforeach
                            </select>
                            <div x-show="errors.department_id" class="mt-1 text-sm text-red-600" x-text="errors.department_id"></div>
                        </div>

                        <!-- Sous-préfecture -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-landmark text-orange-600 mr-2"></i>Sous-préfecture *
                            </label>
                            <select x-model="form.sous_prefecture_id"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200"
                                    required>
                                <option value="">Sélectionner une sous-préfecture</option>
                                <template x-for="sousPrefecture in sousPrefectures" :key="sousPrefecture.id">
                                    <option :value="sousPrefecture.id" x-text="sousPrefecture.name"></option>
                                </template>
                            </select>
                            <div x-show="errors.sous_prefecture_id" class="mt-1 text-sm text-red-600" x-text="errors.sous_prefecture_id"></div>
                        </div>

                        <!-- Description -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-align-left text-gray-600 mr-2"></i>Description
                            </label>
                            <textarea x-model="form.description"
                                      rows="3"
                                      class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200"
                                      placeholder="Description de la commune..."></textarea>
                        </div>

                        <!-- Statut actif -->
                        <div class="flex items-center p-4 bg-gray-50 rounded-xl">
                            <input type="checkbox" 
                                   x-model="form.is_active"
                                   class="h-5 w-5 text-purple-600 focus:ring-purple-500 border-gray-300 rounded">
                            <label class="ml-3 block text-sm font-medium text-gray-700">
                                <span class="font-semibold">Commune active</span>
                                <span class="block text-xs text-gray-500">Cette commune sera visible et utilisable</span>
                            </label>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center justify-end space-x-3 mt-8 pt-6 border-t border-gray-200">
                        <button type="button" 
                                @click="close()"
                                class="px-6 py-3 text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl font-medium transition-colors duration-200">
                            <i class="fas fa-times mr-2"></i>Annuler
                        </button>
                        <button type="submit" 
                                :disabled="loading"
                                class="px-6 py-3 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-xl font-medium hover:from-purple-700 hover:to-pink-700 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-200">
                            <i class="fas fa-save mr-2" x-show="!loading"></i>
                            <i class="fas fa-spinner fa-spin mr-2" x-show="loading"></i>
                            <span x-text="loading ? 'Enregistrement...' : (isEdit ? 'Modifier' : 'Créer')"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Fonction Alpine.js pour le modal des communes
function communeModal() {
    return {
        show: false,
        loading: false,
        isEdit: false,
        form: {
            name: '',
            code: '',
            department_id: '',
            sous_prefecture_id: '',
            description: '',
            is_active: true
        },
        errors: {},
        sousPrefectures: [],
        csrfToken: document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        
        open(isEdit = false, communeData = null) {
            this.isEdit = isEdit;
            this.show = true;
            this.resetForm();
            
            if (isEdit && communeData) {
                this.form = { ...communeData };
                // Charger les sous-préfectures pour le département sélectionné
                this.loadSousPrefectures();
            }
        },
        
        close() {
            this.show = false;
            this.resetForm();
        },
        
        // Fonction pour ouvrir le modal avec des données pré-remplies
        openWithData(departmentId, sousPrefectureId) {
            console.log('openWithData appelé avec:', { departmentId, sousPrefectureId });
            this.form.department_id = departmentId;
            
            // Charger les sous-préfectures d'abord
            this.loadSousPrefectures().then(() => {
                console.log('Sous-préfectures chargées:', this.sousPrefectures);
                // Attendre un peu pour que le DOM soit mis à jour
                setTimeout(() => {
                    this.form.sous_prefecture_id = sousPrefectureId;
                    console.log('Sous-préfecture définie:', this.form.sous_prefecture_id);
                }, 100);
            });
            
            // Ouvrir le modal
            this.show = true;
        },
        
        resetForm() {
            this.form = {
                name: '',
                code: '',
                department_id: '',
                sous_prefecture_id: '',
                description: '',
                is_active: true
            };
            this.errors = {};
            this.loading = false;
            this.sousPrefectures = [];
        },
        
        loadSousPrefectures() {
            if (this.form.department_id) {
                return fetch(`/api/sous-prefectures?department_id=${this.form.department_id}`)
                    .then(response => response.json())
                    .then(data => {
                        this.sousPrefectures = data;
                        return data;
                    })
                    .catch(error => {
                        console.error('Erreur lors du chargement des sous-préfectures:', error);
                        return [];
                    });
            } else {
                this.sousPrefectures = [];
                this.form.sous_prefecture_id = '';
                return Promise.resolve([]);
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
            
            if (!this.form.code) {
                this.errors.code = 'Le code est requis';
                this.loading = false;
                return;
            }
            
            if (!this.form.department_id) {
                this.errors.department_id = 'Le département est requis';
                this.loading = false;
                return;
            }
            
            if (!this.form.sous_prefecture_id) {
                this.errors.sous_prefecture_id = 'La sous-préfecture est requise';
                this.loading = false;
                return;
            }
            
            try {
                const url = this.isEdit 
                    ? `/api/communes-public/${this.form.id}`
                    : '/api/communes-public';
                
                const method = this.isEdit ? 'PUT' : 'POST';
                
                // Convertir is_active en boolean
                const formData = {
                    ...this.form,
                    is_active: Boolean(this.form.is_active)
                };
                
                const response = await fetch(url, {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(formData)
                });
                
                const data = await response.json();
                
                if (data.success) {
                    this.close();
                    window.location.reload();
                } else {
                    this.errors = data.errors || {};
                }
            } catch (error) {
                console.error('Erreur:', error);
                alert('Une erreur est survenue lors de l\'enregistrement');
            } finally {
                this.loading = false;
            }
        }
    };
}

// Fonctions globales pour ouvrir les modals
function openCommuneCreateModal() {
    const modal = document.querySelector('[x-data*="communeModal"]');
    if (modal) {
        modal._x_dataStack[0].open(false);
    }
}

function openCommuneEditModal(id, name, code, departmentId, sousPrefectureId, description, isActive) {
    const modal = document.querySelector('[x-data*="communeModal"]');
    if (modal) {
        modal._x_dataStack[0].open(true, {
            id: id,
            name: name,
            code: code,
            department_id: departmentId,
            sous_prefecture_id: sousPrefectureId,
            description: description,
            is_active: isActive
        });
    }
}

// Fonction globale pour ouvrir le modal avec des données pré-remplies
window.openCommuneCreateModal = function(departmentId, sousPrefectureId) {
    const modal = document.getElementById('communeModal');
    if (modal && modal._x_dataStack) {
        const modalData = modal._x_dataStack[0];
        modalData.openWithData(departmentId, sousPrefectureId);
    } else {
        console.error('Modal de commune non trouvé ou Alpine.js non initialisé');
    }
};
</script>
