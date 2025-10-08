<!-- Modal de gestion des utilisateurs -->
<div id="userManagementModal" class="fixed inset-0 z-[9999] overflow-y-auto hidden">
    <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <!-- Overlay -->
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" id="userModalOverlay"></div>

        <!-- Centrer le modal -->
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>

        <!-- Modal content -->
        <div class="modal-content inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-6xl sm:w-full relative z-[10000]">
            <!-- Header -->
            <div class="bg-gradient-to-r from-purple-600 to-blue-600 px-6 py-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-xl font-medium text-white" id="userModalTitle">
                        Créer un Utilisateur
                    </h3>
                    <button type="button" class="text-white hover:text-gray-200" id="closeUserModal">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>

            <!-- Body -->
            <div class="bg-white px-6 py-6 max-h-[80vh] overflow-y-auto">
                <form id="userForm" method="POST">
                    @csrf
                    <div id="userModalContent">
                        <!-- Le contenu sera chargé dynamiquement -->
                    </div>
                </form>
            </div>

            <!-- Footer -->
            <div class="bg-gray-50 px-6 py-4 flex justify-end space-x-3">
                <button type="button" id="cancelUserModal" 
                        class="px-6 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500">
                    Annuler
                </button>
                <button type="submit" form="userForm" id="saveUserModal"
                        class="px-6 py-2 bg-purple-600 border border-transparent rounded-md text-sm font-medium text-white hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500">
                    <span id="saveButtonText">Créer</span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Template pour le contenu de création d'utilisateur -->
<template id="createUserTemplate">
    <div class="space-y-8">
        <!-- Informations personnelles -->
        <div class="bg-gray-50 rounded-lg p-6">
            <h4 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-user mr-3 text-purple-600"></i>
                Informations Personnelles
            </h4>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="modal_name" class="block text-sm font-medium text-gray-700 mb-2">
                        Nom complet *
                    </label>
                    <input type="text" name="name" id="modal_name" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>

                <div>
                    <label for="modal_email" class="block text-sm font-medium text-gray-700 mb-2">
                        Email *
                    </label>
                    <input type="email" name="email" id="modal_email" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>

                <div>
                    <label for="modal_password" class="block text-sm font-medium text-gray-700 mb-2">
                        Mot de passe *
                    </label>
                    <input type="password" name="password" id="modal_password" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>

                <div>
                    <label for="modal_password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                        Confirmer le mot de passe *
                    </label>
                    <input type="password" name="password_confirmation" id="modal_password_confirmation" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>

                <div>
                    <label for="modal_phone" class="block text-sm font-medium text-gray-700 mb-2">
                        Téléphone
                    </label>
                    <input type="text" name="phone" id="modal_phone"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>

                <div>
                    <label for="modal_address" class="block text-sm font-medium text-gray-700 mb-2">
                        Adresse
                    </label>
                    <textarea name="address" id="modal_address" rows="2"
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"></textarea>
                    <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                </div>
            </div>
        </div>

        <!-- Assignation des rôles -->
        <div class="bg-gray-50 rounded-lg p-6">
            <div class="flex justify-between items-center mb-6">
                <h4 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-user-shield mr-3 text-purple-600"></i>
                    Assignation des Rôles
                </h4>
                <button type="button" id="addRoleBtn" 
                        class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition-colors duration-200 flex items-center gap-2">
                    <i class="fas fa-plus"></i>
                    Ajouter un Rôle
                </button>
            </div>

            <div id="rolesContainer" class="space-y-4">
                <!-- Les rôles seront ajoutés dynamiquement ici -->
            </div>
        </div>
    </div>
</template>

<!-- Template pour un rôle -->
<template id="roleTemplate">
    <div class="role-item bg-white border border-gray-200 rounded-lg p-4 shadow-sm">
        <div class="flex justify-between items-center mb-4">
            <h5 class="text-md font-semibold text-gray-900 flex items-center">
                <i class="fas fa-user-tag mr-2 text-blue-600"></i>
                Rôle <span class="role-number">1</span>
            </h5>
            <button type="button" class="remove-role text-red-600 hover:text-red-800 p-1 rounded hover:bg-red-50">
                <i class="fas fa-trash"></i>
            </button>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Élection *
                </label>
                <select name="roles[INDEX][election_id]" required
                        class="election-select w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    <option value="">Sélectionner une élection</option>
                    <!-- Les options seront chargées dynamiquement -->
                </select>
                <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Rôle *
                </label>
                <select name="roles[INDEX][role_id]" required
                        class="role-select w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                        disabled>
                    <option value="">Sélectionner d'abord une élection</option>
                    <!-- Les options seront chargées dynamiquement -->
                </select>
                <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Type de Zone *
                </label>
                <select name="roles[INDEX][geographic_type]" required
                        class="geographic-type w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                        disabled>
                    <option value="">Sélectionner d'abord un rôle</option>
                    <!-- Les options seront chargées dynamiquement -->
                </select>
                <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Zone Spécifique *
                </label>
                <select name="roles[INDEX][geographic_id]" required
                        class="geographic-id w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                        disabled>
                    <option value="">Sélectionner d'abord le type de zone</option>
                </select>
                <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
            </div>
        </div>
    </div>
</template>

<!-- Template pour la visualisation d'utilisateur -->
<template id="viewUserTemplate">
    <div class="space-y-6">
        <!-- Informations personnelles -->
        <div class="bg-gray-50 rounded-lg p-6">
            <h4 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-user mr-3 text-purple-600"></i>
                Informations Personnelles
            </h4>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nom complet</label>
                    <p class="text-gray-900 font-medium" id="view_name">-</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <p class="text-gray-900 font-medium" id="view_email">-</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Téléphone</label>
                    <p class="text-gray-900 font-medium" id="view_phone">-</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Statut</label>
                    <span id="view_status" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium">
                        -
                    </span>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Adresse</label>
                    <p class="text-gray-900 font-medium" id="view_address">-</p>
                </div>
            </div>
            
            <!-- Informations supplémentaires -->
            <div id="view_additional_info"></div>
        </div>

        <!-- Rôles assignés -->
        <div class="bg-gray-50 rounded-lg p-6">
            <h4 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-user-shield mr-3 text-purple-600"></i>
                Rôles Assignés
            </h4>
            
            <div id="view_roles" class="space-y-3">
                <!-- Les rôles seront chargés dynamiquement -->
            </div>
        </div>
    </div>
</template>











