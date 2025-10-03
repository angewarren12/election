<!-- Modal de Création/Édition de Sous-Préfecture -->
<div x-data="sousPrefectureModal()" 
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
    <div class="relative bg-white rounded-2xl shadow-xl max-w-2xl mx-auto my-12 p-8 transform transition-all">
        <!-- Modal Header -->
        <div class="flex items-center justify-between pb-4 border-b border-gray-200 mb-6">
            <h3 class="text-2xl font-bold text-gray-900" x-text="isEdit ? 'Modifier la Sous-Préfecture' : 'Créer une Nouvelle Sous-Préfecture'"></h3>
            <button @click="close()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>

        <!-- Form -->
        <form @submit.prevent="submitForm">
            <div class="space-y-5">
                <!-- Nom de la sous-préfecture -->
                <div>
                    <label for="sous_prefecture_name" class="block text-sm font-medium text-gray-700 mb-1">Nom de la Sous-Préfecture</label>
                    <input type="text" id="sous_prefecture_name" x-model="form.name"
                           class="form-input w-full rounded-lg border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500"
                           :class="{'border-red-500': errors.name}" placeholder="Ex: Anyama">
                    <p x-show="errors.name" class="mt-1 text-sm text-red-600" x-text="errors.name"></p>
                </div>

                <!-- Code de la sous-préfecture -->
                <div>
                    <label for="sous_prefecture_code" class="block text-sm font-medium text-gray-700 mb-1">Code de la Sous-Préfecture</label>
                    <input type="text" id="sous_prefecture_code" x-model="form.code"
                           class="form-input w-full rounded-lg border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500"
                           :class="{'border-red-500': errors.code}" placeholder="Ex: ANY">
                    <p x-show="errors.code" class="mt-1 text-sm text-red-600" x-text="errors.code"></p>
                </div>

                <!-- Département -->
                <div>
                    <label for="sous_prefecture_department_id" class="block text-sm font-medium text-gray-700 mb-1">Département</label>
                    <select id="sous_prefecture_department_id" x-model="form.department_id"
                            class="form-select w-full rounded-lg border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500"
                            :class="{'border-red-500': errors.department_id}">
                        <option value="">Sélectionner un département</option>
                        @foreach($departments as $department)
                            <option value="{{ $department->id }}">{{ $department->name }} ({{ $department->region->name }})</option>
                        @endforeach
                    </select>
                    <p x-show="errors.department_id" class="mt-1 text-sm text-red-600" x-text="errors.department_id"></p>
                </div>

                <!-- Description -->
                <div>
                    <label for="sous_prefecture_description" class="block text-sm font-medium text-gray-700 mb-1">Description (optionnel)</label>
                    <textarea id="sous_prefecture_description" x-model="form.description" rows="3"
                              class="form-textarea w-full rounded-lg border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500"
                              :class="{'border-red-500': errors.description}" placeholder="Détails supplémentaires sur la sous-préfecture..."></textarea>
                    <p x-show="errors.description" class="mt-1 text-sm text-red-600" x-text="errors.description"></p>
                </div>

                <!-- Statut actif -->
                <div class="flex items-center p-4 bg-gray-50 rounded-xl">
                    <input type="checkbox" id="sous_prefecture_is_active" x-model="form.is_active"
                           class="h-5 w-5 text-orange-600 focus:ring-orange-500 border-gray-300 rounded">
                    <label for="sous_prefecture_is_active" class="ml-3 block text-sm font-medium text-gray-700">
                        <span class="font-semibold">Sous-préfecture active</span>
                        <span class="block text-xs text-gray-500">Cette sous-préfecture sera visible et utilisable</span>
                    </label>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="mt-8 flex justify-end space-x-4">
                <button type="button" @click="close()"
                        class="px-6 py-3 border border-gray-300 rounded-xl shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500">
                    Annuler
                </button>
                <button type="submit" :disabled="loading"
                        class="px-6 py-3 bg-gradient-to-r from-orange-600 to-red-600 text-white rounded-xl shadow-lg hover:from-orange-700 hover:to-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 disabled:opacity-50 disabled:cursor-not-allowed">
                    <span x-show="!loading"><i class="fas fa-save mr-2"></i><span x-text="isEdit ? 'Mettre à jour' : 'Créer la Sous-Préfecture'"></span></span>
                    <span x-show="loading"><i class="fas fa-spinner fa-spin mr-2"></i>Chargement...</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function sousPrefectureModal() {
    return {
        show: false,
        loading: false,
        isEdit: false,
        form: {
            id: '',
            name: '',
            code: '',
            department_id: '',
            description: '',
            is_active: true
        },
        errors: {},
        
        openCreate() {
            this.isEdit = false;
            this.resetForm();
            this.show = true;
        },
        
        openEdit(id, name, code, departmentId, description, isActive) {
            this.isEdit = true;
            this.errors = {};
            this.form.id = id;
            this.form.name = name;
            this.form.code = code;
            this.form.department_id = departmentId;
            this.form.description = description;
            this.form.is_active = isActive;
            this.show = true;
        },
        
        close() {
            this.show = false;
            this.resetForm();
        },
        
        resetForm() {
            this.form = {
                id: '',
                name: '',
                code: '',
                department_id: '',
                description: '',
                is_active: true
            };
            this.errors = {};
            this.loading = false;
        },
        
        async submitForm() {
            this.loading = true;
            this.errors = {};
            
            // Client-side validation
            if (!this.form.name) { this.errors.name = 'Le nom est requis'; this.loading = false; return; }
            if (!this.form.code) { this.errors.code = 'Le code est requis'; this.loading = false; return; }
            if (!this.form.department_id) { this.errors.department_id = 'Le département est requis'; this.loading = false; return; }
            
            try {
                const url = this.isEdit 
                    ? `/api/sous-prefectures/${this.form.id}`
                    : '/api/sous-prefectures';
                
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
                    window.location.reload(); // Reload to show new/updated sous-prefecture
                } else {
                    this.errors = data.errors || {};
                    if (data.message && !data.errors) {
                        alert(data.message); // Show general error if no specific validation errors
                    }
                }
            } catch (error) {
                console.error('Erreur:', error);
                alert('Une erreur est survenue lors de l\'enregistrement de la sous-préfecture');
            } finally {
                this.loading = false;
            }
        }
    };
}

function openSousPrefectureCreateModal() {
    const modal = document.querySelector('[x-data*="sousPrefectureModal"]');
    if (modal) {
        modal._x_dataStack[0].openCreate();
    }
}

function openSousPrefectureEditModal(id, name, code, departmentId, description, isActive) {
    const modal = document.querySelector('[x-data*="sousPrefectureModal"]');
    if (modal) {
        modal._x_dataStack[0].openEdit(id, name, code, departmentId, description, isActive);
    }
}
</script>

