{{-- Modal responsive pour les détails utilisateur --}}
<div x-data="{ open: false, user: null }" 
     @open-user-modal.window="user = $event.detail; open = true"
     @close-user-modal.window="open = false"
     x-show="open"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 z-50 overflow-y-auto"
     style="display: none;">
    
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-black bg-opacity-50 transition-opacity duration-300"
         @click="open = false"></div>
    
    <!-- Modal Container -->
    <div class="flex min-h-full items-center justify-center p-4 sm:p-6 lg:p-8">
        <!-- Modal Content -->
        <div class="relative bg-white rounded-xl shadow-xl w-full max-w-4xl mx-auto max-h-[90vh] overflow-hidden"
             @click.stop>
            
            <!-- Header -->
            <div class="bg-gradient-to-r from-purple-600 to-blue-600 px-4 sm:px-6 py-4 sm:py-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 bg-white bg-opacity-20 rounded-lg flex items-center justify-center mr-3 sm:mr-4">
                            <i class="fas fa-user text-white text-lg sm:text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg sm:text-xl font-bold text-white">Détails de l'Utilisateur</h3>
                            <p class="text-purple-100 text-sm" x-text="user?.name || 'Chargement...'"></p>
                        </div>
                    </div>
                    <button @click="open = false" 
                            class="text-white hover:text-purple-200 transition-colors duration-200">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>
            
            <!-- Content -->
            <div class="overflow-y-auto max-h-[calc(90vh-120px)]">
                <div class="p-4 sm:p-6" x-show="user">
                    
                    <!-- Informations de base -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6 mb-6">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Nom complet</label>
                                <p class="text-sm sm:text-base text-gray-900" x-text="user?.name"></p>
                            </div>
                            <div>
                                <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Email</label>
                                <p class="text-sm sm:text-base text-gray-900" x-text="user?.email"></p>
                            </div>
                            <div>
                                <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Téléphone</label>
                                <p class="text-sm sm:text-base text-gray-900" x-text="user?.phone || 'Non renseigné'"></p>
                            </div>
                        </div>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Statut</label>
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium"
                                      :class="user?.is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'"
                                      x-text="user?.is_active ? 'Actif' : 'Inactif'"></span>
                            </div>
                            <div>
                                <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Créé le</label>
                                <p class="text-sm sm:text-base text-gray-900" x-text="user?.created_at"></p>
                            </div>
                            <div>
                                <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Dernière connexion</label>
                                <p class="text-sm sm:text-base text-gray-900" x-text="user?.last_login_at || 'Jamais'"></p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Assignations et Rôles -->
                    <div class="mb-6">
                        <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-3">Assignations et Rôles</label>
                        <div class="space-y-3" x-show="user?.assignments?.length > 0">
                            <template x-for="assignment in user?.assignments" :key="assignment.id">
                                <div class="bg-gradient-to-r from-blue-50 to-purple-50 rounded-lg p-4 border border-blue-100">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <div class="flex items-center space-x-2 mb-2">
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800"
                                                      x-text="assignment.role"></span>
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800"
                                                      x-text="assignment.election"></span>
                                            </div>
                                            
                                            <!-- Informations géographiques spécifiques -->
                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                                                <div x-show="assignment.commune" class="flex items-center">
                                                    <i class="fas fa-map-marker-alt text-gray-500 mr-2"></i>
                                                    <span class="text-gray-600">Commune:</span>
                                                    <span class="ml-1 font-medium text-gray-900" x-text="assignment.commune"></span>
                                                </div>
                                                <div x-show="assignment.sousPrefecture" class="flex items-center">
                                                    <i class="fas fa-building text-gray-500 mr-2"></i>
                                                    <span class="text-gray-600">Sous-Préfecture:</span>
                                                    <span class="ml-1 font-medium text-gray-900" x-text="assignment.sousPrefecture"></span>
                                                </div>
                                                <div x-show="assignment.department" class="flex items-center">
                                                    <i class="fas fa-map text-gray-500 mr-2"></i>
                                                    <span class="text-gray-600">Département:</span>
                                                    <span class="ml-1 font-medium text-gray-900" x-text="assignment.department"></span>
                                                </div>
                                                <div x-show="assignment.region" class="flex items-center">
                                                    <i class="fas fa-globe text-gray-500 mr-2"></i>
                                                    <span class="text-gray-600">Région:</span>
                                                    <span class="ml-1 font-medium text-gray-900" x-text="assignment.region"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800"
                                                  x-text="assignment.status || 'Actif'"></span>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                        <p x-show="!user?.assignments?.length" class="text-sm text-gray-500">Aucune assignation</p>
                    </div>
                </div>
            </div>
            
            <!-- Footer -->
            <div class="bg-gray-50 px-4 sm:px-6 py-3 sm:py-4 flex flex-col sm:flex-row justify-end gap-2 sm:gap-3">
                <button @click="open = false" 
                        class="w-full sm:w-auto px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition-colors duration-200">
                    Fermer
                </button>
                <button @click="open = false" 
                        class="w-full sm:w-auto px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors duration-200">
                    <i class="fas fa-edit mr-2"></i>Modifier
                </button>
            </div>
        </div>
    </div>
</div>






