<!-- Modal de Gestion des Départements -->
<div x-data="departmentModal()" 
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
                <div class="bg-gradient-to-r from-green-600 to-blue-600 px-6 py-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-white bg-opacity-20 rounded-xl flex items-center justify-center mr-3">
                                <i class="fas fa-building text-white text-lg"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-white" x-text="isEdit ? 'Modifier le Département' : 'Nouveau Département'"></h3>
                                <p class="text-green-100 text-sm" x-text="isEdit ? 'Modifier les informations du département' : 'Créer un nouveau département'"></p>
                            </div>
                        </div>
                        <button @click="close()" 
                                class="text-white hover:text-green-200 transition-colors duration-200">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>
                </div>

                <!-- Form -->
                <form @submit.prevent="submitForm()" class="p-6">
                    <div class="space-y-6">
                        <!-- Nom du département -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-building text-green-600 mr-2"></i>Nom du département *
                            </label>
                            <input type="text" 
                                   x-model="form.name"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200"
                                   placeholder="Ex: Abidjan"
                                   required>
                            <div x-show="errors.name" class="mt-1 text-sm text-red-600" x-text="errors.name"></div>
                        </div>

                        <!-- Code du département -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-code text-blue-600 mr-2"></i>Code du département *
                            </label>
                            <input type="text" 
                                   x-model="form.code"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200"
                                   placeholder="Ex: ABJ"
                                   required>
                            <div x-show="errors.code" class="mt-1 text-sm text-red-600" x-text="errors.code"></div>
                        </div>

                        <!-- Région -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-map text-purple-600 mr-2"></i>Région *
                            </label>
                            <select x-model="form.region_id"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200"
                                    required>
                                <option value="">Sélectionner une région</option>
                                @foreach(\App\Models\Region::where('is_active', true)->get() as $region)
                                    <option value="{{ $region->id }}">{{ $region->name }}</option>
                                @endforeach
                            </select>
                            <div x-show="errors.region_id" class="mt-1 text-sm text-red-600" x-text="errors.region_id"></div>
                        </div>

                        <!-- Description -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-align-left text-gray-600 mr-2"></i>Description
                            </label>
                            <textarea x-model="form.description"
                                      rows="3"
                                      class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200"
                                      placeholder="Description du département..."></textarea>
                        </div>

                        <!-- Statut actif -->
                        <div class="flex items-center p-4 bg-gray-50 rounded-xl">
                            <input type="checkbox" 
                                   x-model="form.is_active"
                                   class="h-5 w-5 text-green-600 focus:ring-green-500 border-gray-300 rounded">
                            <label class="ml-3 block text-sm font-medium text-gray-700">
                                <span class="font-semibold">Département actif</span>
                                <span class="block text-xs text-gray-500">Ce département sera visible et utilisable</span>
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
                                class="px-6 py-3 bg-gradient-to-r from-green-600 to-blue-600 text-white rounded-xl font-medium hover:from-green-700 hover:to-blue-700 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-200">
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
// Fonction Alpine.js pour le modal des départements
function departmentModal() {
    return {
        show: false,
        loading: false,
        isEdit: false,
        form: {
            name: '',
            code: '',
            region_id: '',
            description: '',
            is_active: true
        },
        errors: {},
        
        open(isEdit = false, departmentData = null) {
            this.isEdit = isEdit;
            this.show = true;
            this.resetForm();
            
            if (isEdit && departmentData) {
                this.form = { ...departmentData };
            }
        },
        
        close() {
            this.show = false;
            this.resetForm();
        },
        
        resetForm() {
            this.form = {
                name: '',
                code: '',
                region_id: '',
                description: '',
                is_active: true
            };
            this.errors = {};
            this.loading = false;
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
            
            if (!this.form.region_id) {
                this.errors.region_id = 'La région est requise';
                this.loading = false;
                return;
            }
            
            try {
                        const url = this.isEdit 
                            ? `/api/departments/${this.form.id}`
                            : '/api/departments';
                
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
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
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
function openDepartmentCreateModal() {
    const modal = document.querySelector('[x-data*="departmentModal"]');
    if (modal) {
        modal._x_dataStack[0].open(false);
    }
}

function openDepartmentEditModal(id, name, code, regionId, description, isActive) {
    const modal = document.querySelector('[x-data*="departmentModal"]');
    if (modal) {
        modal._x_dataStack[0].open(true, {
            id: id,
            name: name,
            code: code,
            region_id: regionId,
            description: description,
            is_active: isActive
        });
    }
}
</script>
