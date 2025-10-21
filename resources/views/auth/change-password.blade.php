@extends('layouts.dashboard-v2')

@section('title', 'Changer mon mot de passe - Election CI')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-blue-50 py-8">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- En-tête -->
        <div class="mb-8">
            <div class="flex items-center mb-4">
                <a href="{{ route('dashboard.v2') }}" 
                   class="text-gray-600 hover:text-gray-900 mr-4">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 flex items-center">
                        <i class="fas fa-key text-blue-600 mr-3"></i>
                        Changer mon mot de passe
                    </h1>
                    <p class="text-gray-600 mt-2">Modifiez votre mot de passe pour sécuriser votre compte</p>
                </div>
            </div>
        </div>

        <!-- Messages de succès -->
        @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-r-lg">
            <div class="flex items-center">
                <i class="fas fa-check-circle mr-3 text-xl"></i>
                <p class="font-semibold">{{ session('success') }}</p>
            </div>
        </div>
        @endif

        <!-- Messages d'erreur -->
        @if($errors->any())
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-r-lg">
            <div class="flex items-start">
                <i class="fas fa-exclamation-circle mr-3 text-xl mt-1"></i>
                <div>
                    <p class="font-semibold mb-2">Une erreur s'est produite :</p>
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        @endif

        <!-- Formulaire de changement de mot de passe -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-6">
                <h2 class="text-xl font-bold text-white flex items-center">
                    <i class="fas fa-lock mr-3"></i>
                    Sécurité du compte
                </h2>
                <p class="text-blue-100 mt-2">Votre mot de passe doit contenir au moins 8 caractères</p>
            </div>

            <form method="POST" action="{{ route('password.update') }}" class="p-6 space-y-6">
                @csrf

                <!-- Informations utilisateur -->
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <div class="flex items-center">
                        <div class="h-12 w-12 rounded-full bg-blue-100 flex items-center justify-center mr-4">
                            <i class="fas fa-user text-blue-600 text-xl"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900">{{ auth()->user()->name }}</p>
                            <p class="text-sm text-gray-600">{{ auth()->user()->email }}</p>
                        </div>
                    </div>
                </div>

                <!-- Mot de passe actuel -->
                <div>
                    <label for="current_password" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-shield-alt mr-2 text-gray-400"></i>
                        Mot de passe actuel
                    </label>
                    <div class="relative">
                        <input type="password" 
                               id="current_password" 
                               name="current_password" 
                               required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('current_password') border-red-500 @enderror"
                               placeholder="Entrez votre mot de passe actuel">
                        <button type="button" 
                                onclick="togglePassword('current_password')"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                            <i class="fas fa-eye" id="current_password-icon"></i>
                        </button>
                    </div>
                    @error('current_password')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Séparateur -->
                <div class="border-t border-gray-200 pt-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Nouveau mot de passe</h3>
                </div>

                <!-- Nouveau mot de passe -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-key mr-2 text-gray-400"></i>
                        Nouveau mot de passe
                    </label>
                    <div class="relative">
                        <input type="password" 
                               id="password" 
                               name="password" 
                               required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('password') border-red-500 @enderror"
                               placeholder="Entrez votre nouveau mot de passe">
                        <button type="button" 
                                onclick="togglePassword('password')"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                            <i class="fas fa-eye" id="password-icon"></i>
                        </button>
                    </div>
                    <p class="mt-2 text-xs text-gray-500">
                        <i class="fas fa-info-circle mr-1"></i>
                        Minimum 8 caractères. Utilisez des lettres, chiffres et caractères spéciaux.
                    </p>
                    @error('password')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Confirmer le nouveau mot de passe -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-check-double mr-2 text-gray-400"></i>
                        Confirmer le nouveau mot de passe
                    </label>
                    <div class="relative">
                        <input type="password" 
                               id="password_confirmation" 
                               name="password_confirmation" 
                               required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Confirmez votre nouveau mot de passe">
                        <button type="button" 
                                onclick="togglePassword('password_confirmation')"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                            <i class="fas fa-eye" id="password_confirmation-icon"></i>
                        </button>
                    </div>
                </div>

                <!-- Conseils de sécurité -->
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                    <h4 class="font-semibold text-yellow-900 mb-2">
                        <i class="fas fa-lightbulb mr-2"></i>
                        Conseils pour un mot de passe sécurisé
                    </h4>
                    <ul class="text-sm text-yellow-800 space-y-1">
                        <li><i class="fas fa-check text-green-600 mr-2"></i>Utilisez au moins 8 caractères</li>
                        <li><i class="fas fa-check text-green-600 mr-2"></i>Mélangez majuscules et minuscules</li>
                        <li><i class="fas fa-check text-green-600 mr-2"></i>Ajoutez des chiffres et des caractères spéciaux</li>
                        <li><i class="fas fa-check text-green-600 mr-2"></i>Évitez les informations personnelles évidentes</li>
                    </ul>
                </div>

                <!-- Boutons d'action -->
                <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                    <a href="{{ route('dashboard.v2') }}" 
                       class="px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl font-medium transition-all duration-200 flex items-center">
                        <i class="fas fa-times mr-2"></i>
                        Annuler
                    </a>
                    
                    <button type="submit" 
                            class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-medium transition-all duration-200 flex items-center">
                        <i class="fas fa-save mr-2"></i>
                        Modifier le mot de passe
                    </button>
                </div>
            </form>
        </div>

        <!-- Informations supplémentaires -->
        <div class="mt-6 bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-semibold text-gray-900 mb-3">
                <i class="fas fa-shield-alt text-blue-600 mr-2"></i>
                Sécurité de votre compte
            </h3>
            <p class="text-sm text-gray-600 mb-3">
                Pour protéger votre compte, nous vous recommandons de :
            </p>
            <ul class="text-sm text-gray-600 space-y-2">
                <li class="flex items-start">
                    <i class="fas fa-circle text-blue-600 text-xs mr-3 mt-1"></i>
                    Changer régulièrement votre mot de passe
                </li>
                <li class="flex items-start">
                    <i class="fas fa-circle text-blue-600 text-xs mr-3 mt-1"></i>
                    Ne jamais partager votre mot de passe avec quelqu'un d'autre
                </li>
                <li class="flex items-start">
                    <i class="fas fa-circle text-blue-600 text-xs mr-3 mt-1"></i>
                    Utiliser un mot de passe unique pour chaque service
                </li>
                <li class="flex items-start">
                    <i class="fas fa-circle text-blue-600 text-xs mr-3 mt-1"></i>
                    Vous déconnecter après chaque session sur un ordinateur partagé
                </li>
            </ul>
        </div>

    </div>
</div>

@push('scripts')
<script>
function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);
    const icon = document.getElementById(fieldId + '-icon');
    
    if (field.type === 'password') {
        field.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        field.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

// Vérification de la force du mot de passe en temps réel
document.getElementById('password')?.addEventListener('input', function(e) {
    const password = e.target.value;
    let strength = 0;
    
    if (password.length >= 8) strength++;
    if (password.match(/[a-z]+/)) strength++;
    if (password.match(/[A-Z]+/)) strength++;
    if (password.match(/[0-9]+/)) strength++;
    if (password.match(/[$@#&!]+/)) strength++;
    
    // Vous pouvez ajouter un indicateur visuel de force ici si nécessaire
});
</script>
@endpush
@endsection

