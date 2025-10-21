/**
 * Gestionnaire de Session Automatique
 * 
 * Ce script détecte automatiquement l'expiration de session
 * et redirige l'utilisateur vers la page de connexion
 */

(function() {
    'use strict';

    // Configuration
    const SESSION_CHECK_INTERVAL = 60000; // Vérifier toutes les 60 secondes
    const SESSION_WARNING_TIME = 300; // Avertir 5 minutes avant expiration
    const SESSION_LIFETIME = parseInt(document.querySelector('meta[name="session-lifetime"]')?.content || '7200') * 1000; // en ms
    
    let lastActivity = Date.now();
    let warningShown = false;
    let checkInterval = null;

    /**
     * Met à jour le timestamp de la dernière activité
     */
    function updateActivity() {
        lastActivity = Date.now();
        warningShown = false;
        
        // Masquer l'avertissement s'il est affiché
        const warningElement = document.getElementById('session-warning');
        if (warningElement) {
            warningElement.remove();
        }
    }

    /**
     * Affiche un avertissement d'expiration imminente
     */
    function showSessionWarning(timeLeft) {
        if (warningShown) return;
        
        warningShown = true;
        const minutes = Math.ceil(timeLeft / 60);
        
        // Créer l'élément d'avertissement
        const warningDiv = document.createElement('div');
        warningDiv.id = 'session-warning';
        warningDiv.className = 'fixed top-4 right-4 bg-yellow-500 text-white px-6 py-4 rounded-lg shadow-lg z-50 animate-slide-in';
        warningDiv.innerHTML = `
            <div class="flex items-center gap-3">
                <svg class="w-6 h-6 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
                <div>
                    <p class="font-bold">⚠️ Session bientôt expirée!</p>
                    <p class="text-sm">Votre session va expirer dans ${minutes} minute${minutes > 1 ? 's' : ''}.</p>
                    <p class="text-sm">Cliquez n'importe où pour prolonger.</p>
                </div>
                <button onclick="this.parentElement.parentElement.remove(); warningShown = false;" class="ml-4 text-white hover:text-gray-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        `;
        
        document.body.appendChild(warningDiv);
        
        // Son de notification (optionnel)
        try {
            const audio = new Audio('data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAACBhYqFbF1fdJivrJBhNjVgodDbq2EcBj+a2/LDciUFLIHO8tiJNwgZaLvt559NEAxQp+PwtmMcBjiR1/LMeSwFJHfH8N2QQAoUXrTp66hVFApGn+DyvmwhBix+zfPTgjMGHm7A7+OZSA0PVK/m77BdGAg+k9n0xnMqBSuAzvLaizsIHW+98N+USQ0PVK/m77BdGAg+k9n0xnMqBSuAzvLaizsIHW+98N+USQ0PVK/m77BdGAg+k9n0xnMqBSuAzvLaizsIHW+98N+USQ0PVK/m77BdGAg+k9n0xnMqBSuAzvLaizsIHW+98N+USQ0PVK/m77BdGAg+k9n0xnMqBSuAzvLaizsIHW+98N+USQ0PVK/m77BdGAg+k9n0xnMqBSuAzvLaizsIHW+98N+USQ0PVK/m77BdGAg+k9n0xnMqBSuAzvLaizsIHW+98N+USQ0PVK/m77BdGAg+k9n0xnMqBSuAzvLaizsIHW+98N+USQ0PVK/m77BdGAg+k9n0xnMqBSuAzvLaizsIHW+98N+USQ0PVK/m77BdGAg+k9n0xnMqBSuAzvLaizsIHW+98N+USQ0PVK/m77BdGAg+k9n0xnMqBSuAzvLaizsIHW+98N+USQ0PVK/m77BdGAg+k9n0xnMqBSuAzvLaizsI');
            audio.play().catch(() => {}); // Ignorer les erreurs si l'autoplay est bloqué
        } catch (e) {
            // Ignorer les erreurs audio
        }
    }

    /**
     * Vérifie l'état de la session
     */
    function checkSession() {
        const timeSinceLastActivity = Date.now() - lastActivity;
        const timeLeft = SESSION_LIFETIME - timeSinceLastActivity;

        // Session expirée
        if (timeLeft <= 0) {
            clearInterval(checkInterval);
            handleSessionExpiration();
            return;
        }

        // Avertissement si proche de l'expiration
        if (timeLeft <= SESSION_WARNING_TIME * 1000 && !warningShown) {
            showSessionWarning(timeLeft / 1000);
        }

        // Ping le serveur pour vérifier la session
        fetch('/api/check-session', {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            credentials: 'same-origin'
        })
        .then(response => {
            if (response.status === 401 || response.status === 419) {
                // Session expirée côté serveur
                handleSessionExpiration();
            }
            return response.json();
        })
        .catch(error => {
            console.error('Erreur lors de la vérification de session:', error);
        });
    }

    /**
     * Gère l'expiration de la session
     */
    function handleSessionExpiration() {
        clearInterval(checkInterval);
        
        // Afficher un message
        showExpirationNotice();
        
        // Rediriger vers la page de connexion après 3 secondes
        setTimeout(() => {
            window.location.href = '/login?session_expired=1';
        }, 3000);
    }

    /**
     * Affiche une notification d'expiration
     */
    function showExpirationNotice() {
        // Supprimer l'avertissement s'il existe
        const warningElement = document.getElementById('session-warning');
        if (warningElement) {
            warningElement.remove();
        }

        // Créer la notification d'expiration
        const noticeDiv = document.createElement('div');
        noticeDiv.className = 'fixed inset-0 bg-black bg-opacity-75 flex items-center justify-center z-50';
        noticeDiv.innerHTML = `
            <div class="bg-white rounded-lg p-8 max-w-md mx-4 text-center animate-scale-in">
                <div class="mb-4">
                    <svg class="w-16 h-16 mx-auto text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-gray-800 mb-4">Session Expirée</h2>
                <p class="text-gray-600 mb-6">
                    Votre session a expiré en raison d'une inactivité prolongée.
                    <br>
                    Vous allez être redirigé vers la page de connexion...
                </p>
                <div class="flex justify-center">
                    <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500"></div>
                </div>
            </div>
        `;
        
        document.body.appendChild(noticeDiv);
    }

    /**
     * Intercepte les requêtes AJAX pour détecter les erreurs de session
     */
    function interceptAjaxRequests() {
        // Intercepter fetch
        const originalFetch = window.fetch;
        window.fetch = function(...args) {
            return originalFetch.apply(this, args)
                .then(response => {
                    if (response.status === 401 || response.status === 419) {
                        // Session expirée
                        response.clone().json().then(data => {
                            if (data.session_expired) {
                                handleSessionExpiration();
                            }
                        }).catch(() => {
                            handleSessionExpiration();
                        });
                    }
                    return response;
                });
        };

        // Intercepter jQuery AJAX si disponible
        if (window.jQuery) {
            jQuery(document).ajaxError(function(event, jqXHR, settings, thrownError) {
                if (jqXHR.status === 401 || jqXHR.status === 419) {
                    try {
                        const response = JSON.parse(jqXHR.responseText);
                        if (response.session_expired) {
                            handleSessionExpiration();
                        }
                    } catch (e) {
                        handleSessionExpiration();
                    }
                }
            });
        }
    }

    /**
     * Enregistre les événements d'activité utilisateur
     */
    function registerActivityEvents() {
        const events = ['mousedown', 'mousemove', 'keypress', 'scroll', 'touchstart', 'click'];
        
        events.forEach(event => {
            document.addEventListener(event, updateActivity, true);
        });
    }

    /**
     * Initialisation
     */
    function init() {
        // Vérifier si l'utilisateur est connecté
        if (!document.querySelector('meta[name="csrf-token"]')) {
            return; // Pas de session active
        }

        // Enregistrer les événements
        registerActivityEvents();

        // Intercepter les requêtes AJAX
        interceptAjaxRequests();

        // Démarrer la vérification périodique
        checkInterval = setInterval(checkSession, SESSION_CHECK_INTERVAL);

        // Vérification initiale
        updateActivity();

        console.log('✅ Gestionnaire de session initialisé');
        console.log(`⏱️ Durée de session: ${SESSION_LIFETIME / 1000 / 60} minutes`);
    }

    // Démarrer quand le DOM est prêt
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

    // Styles CSS pour les animations
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slide-in {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes scale-in {
            from {
                transform: scale(0.8);
                opacity: 0;
            }
            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        .animate-slide-in {
            animation: slide-in 0.3s ease-out;
        }

        .animate-scale-in {
            animation: scale-in 0.3s ease-out;
        }
    `;
    document.head.appendChild(style);

})();


