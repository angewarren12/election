<!-- Confirmation Modal -->
<div id="confirmationModal" 
     class="fixed inset-0 z-50 hidden overflow-y-auto" 
     x-data="{ 
         show: false, 
         title: '', 
         message: '', 
         confirmText: 'Confirmer', 
         cancelText: 'Annuler',
         confirmAction: null,
         confirmClass: 'bg-red-600 hover:bg-red-700'
     }"
     x-show="show"
     x-transition:enter="ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0">
    
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" 
         @click="show = false"></div>

    <!-- Modal Container -->
    <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
        <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-md"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
            
            <!-- Header -->
            <div class="bg-gradient-to-r from-red-500 to-pink-500 px-6 py-4">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                            <i class="fas fa-exclamation-triangle text-white text-lg"></i>
                        </div>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-lg font-semibold text-white" x-text="title"></h3>
                    </div>
                </div>
            </div>

            <!-- Body -->
            <div class="px-6 py-6">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-question text-red-600"></i>
                        </div>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-gray-700" x-text="message"></p>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="bg-gray-50 px-6 py-3 flex justify-end space-x-3">
                <button @click="show = false" 
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors duration-200">
                    <i class="fas fa-times mr-2"></i>
                    <span x-text="cancelText"></span>
                </button>
                <button @click="if(confirmAction) confirmAction(); show = false" 
                        :class="confirmClass"
                        class="px-4 py-2 text-sm font-medium text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-colors duration-200">
                    <i class="fas fa-check mr-2"></i>
                    <span x-text="confirmText"></span>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // Global function to show confirmation modal
    window.showConfirmation = function(options) {
        const modal = document.getElementById('confirmationModal');
        const alpine = modal.__x;
        
        if (alpine) {
            alpine.$data.title = options.title || 'Confirmation';
            alpine.$data.message = options.message || 'Êtes-vous sûr de vouloir continuer ?';
            alpine.$data.confirmText = options.confirmText || 'Confirmer';
            alpine.$data.cancelText = options.cancelText || 'Annuler';
            alpine.$data.confirmClass = options.confirmClass || 'bg-red-600 hover:bg-red-700';
            alpine.$data.confirmAction = options.onConfirm || null;
            alpine.$data.show = true;
            
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }
    };
</script>


