<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trop de requêtes - Election CI</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
        }
        .floating {
            animation: floating 3s ease-in-out infinite;
        }
        @keyframes floating {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        .pulse-slow {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="min-h-screen flex items-center justify-center px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full text-center">
            <!-- Logo et titre -->
            <div class="mb-8">
                <div class="mx-auto h-20 w-20 bg-gradient-to-r from-orange-600 to-red-600 rounded-full flex items-center justify-center mb-6 floating">
                    <i class="fas fa-tachometer-alt text-white text-3xl"></i>
                </div>
                <h1 class="text-6xl font-bold text-gray-900 mb-4">429</h1>
                <h2 class="text-2xl font-semibold text-gray-700 mb-2">Trop de requêtes</h2>
                <p class="text-gray-600">Vous avez effectué trop de requêtes. Veuillez patienter avant de réessayer.</p>
            </div>

            <!-- Illustration -->
            <div class="mb-8">
                <div class="relative">
                    <div class="w-32 h-32 mx-auto bg-gradient-to-r from-orange-100 to-red-100 rounded-full flex items-center justify-center pulse-slow">
                        <i class="fas fa-stopwatch text-4xl text-orange-500"></i>
                    </div>
                    <div class="absolute -top-2 -right-2 w-8 h-8 bg-red-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-pause text-white text-sm"></i>
                    </div>
                </div>
            </div>

            <!-- Message d'aide -->
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-8">
                <div class="flex items-center justify-center mb-4">
                    <i class="fas fa-info-circle text-blue-500 text-xl mr-2"></i>
                    <h3 class="text-lg font-semibold text-gray-800">Pourquoi cette erreur ?</h3>
                </div>
                <ul class="text-left text-gray-600 space-y-2">
                    <li class="flex items-center">
                        <i class="fas fa-check-circle text-green-500 mr-3"></i>
                        Vous avez cliqué trop rapidement
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check-circle text-green-500 mr-3"></i>
                        Attendez quelques secondes
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check-circle text-green-500 mr-3"></i>
                        Réessayez ensuite votre action
                    </li>
                </ul>
            </div>

            <!-- Compteur de retour -->
            <div class="bg-orange-50 border border-orange-200 rounded-xl p-4 mb-8">
                <div class="flex items-center justify-center mb-2">
                    <i class="fas fa-clock text-orange-500 mr-2"></i>
                    <span class="text-orange-800 font-medium">Retry-After</span>
                </div>
                <div class="text-3xl font-bold text-orange-600" id="countdown">60</div>
                <div class="text-sm text-orange-600">secondes</div>
            </div>

            <!-- Boutons d'action -->
            <div class="space-y-4">
                <button onclick="window.location.reload()" 
                        class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-orange-600 to-red-600 hover:from-orange-700 hover:to-red-700 text-white font-medium rounded-xl transition-all duration-200 transform hover:scale-105 disabled:opacity-50 disabled:cursor-not-allowed"
                        id="retryBtn" disabled>
                    <i class="fas fa-redo mr-2"></i>
                    Réessayer
                </button>
                
                <div class="flex justify-center space-x-4">
                    <a href="{{ route('dashboard') }}" 
                       class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium rounded-lg transition-colors duration-200">
                        <i class="fas fa-home mr-2"></i>
                        Accueil
                    </a>
                    
                    <a href="javascript:history.back()" 
                       class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium rounded-lg transition-colors duration-200">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Retour
                    </a>
                </div>
            </div>

            <!-- Informations de contact -->
            <div class="mt-8 pt-6 border-t border-gray-200">
                <p class="text-sm text-gray-500 mb-2">
                    Besoin d'aide ? Contactez le support
                </p>
                <div class="flex justify-center space-x-4 text-sm text-gray-400">
                    <span class="flex items-center">
                        <i class="fas fa-envelope mr-1"></i>
                        support@election-ci.ci
                    </span>
                    <span class="flex items-center">
                        <i class="fas fa-phone mr-1"></i>
                        +225 XX XX XX XX
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Éléments décoratifs -->
    <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-orange-100 rounded-full opacity-20"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-red-100 rounded-full opacity-20"></div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-gradient-to-r from-orange-50 to-red-50 rounded-full opacity-30"></div>
    </div>

    <script>
        // Animation d'entrée
        document.addEventListener('DOMContentLoaded', function() {
            const elements = document.querySelectorAll('.floating, .pulse-slow');
            elements.forEach((element, index) => {
                element.style.animationDelay = `${index * 0.2}s`;
            });

            // Compteur de retour
            let countdown = 60;
            const countdownElement = document.getElementById('countdown');
            const retryBtn = document.getElementById('retryBtn');

            const countdownInterval = setInterval(() => {
                countdown--;
                countdownElement.textContent = countdown;

                if (countdown <= 0) {
                    clearInterval(countdownInterval);
                    retryBtn.disabled = false;
                    retryBtn.classList.remove('disabled:opacity-50', 'disabled:cursor-not-allowed');
                    retryBtn.innerHTML = '<i class="fas fa-redo mr-2"></i>Réessayer maintenant';
                }
            }, 1000);
        });
    </script>
</body>
</html>
