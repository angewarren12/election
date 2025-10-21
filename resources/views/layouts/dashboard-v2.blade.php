<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="session-lifetime" content="{{ config('session.lifetime') * 60 }}">
    <title>@yield('title', 'Election CI - Plateforme de Gestion des Élections')</title>
    
    @if(app()->environment('local') && file_exists(public_path('build/.vite/manifest.json')))
        <!-- Développement local avec assets compilés -->
        @include('layouts.production-assets')
    @elseif(app()->environment('local'))
        <!-- Développement local avec Vite -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <!-- Production avec assets compilés -->
        @include('layouts.production-assets')
    @endif

    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Gestionnaire de Session -->
    <script src="{{ asset('js/session-manager.js') }}"></script>
    
    <!-- CSS pour corrections tablette -->
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .metro-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
            border: 1px solid #f3f4f6;
        }
        
        .sidebar-transition {
            transition: transform 0.3s ease-in-out;
        }
        
        @media (max-width: 1024px) {
            .sidebar-transition {
                transform: translateX(-100%);
            }
        }
        
        /* Fix spécifique pour tablettes */
        @media (min-width: 768px) and (max-width: 1024px) {
            .sidebar-transition {
                transform: translateX(-100%);
                position: fixed;
                z-index: 50;
            }
            
            .sidebar-transition.open {
                transform: translateX(0);
            }
            
            /* S'assurer que le contenu principal prend toute la largeur sur tablette */
            .main-content {
                width: 100%;
                margin-left: 0 !important;
            }
            
            /* Padding réduit sur mobile et tablette */
            @media (max-width: 1024px) {
                main {
                    padding: 1rem !important;
                }
            }
            
            /* Fix pour les cartes sur tablette */
            .metro-card {
                margin-bottom: 1rem;
                width: 100%;
            }
            
            /* Fix pour les grilles sur tablette */
            .grid {
                grid-template-columns: 1fr !important;
                gap: 1rem;
            }
            
            .grid-cols-2 {
                grid-template-columns: 1fr !important;
            }
            
            .grid-cols-3 {
                grid-template-columns: 1fr !important;
            }
            
            .grid-cols-4 {
                grid-template-columns: repeat(2, 1fr) !important;
            }
            
            /* Fix pour les boutons sur tablette */
            .btn, button {
                width: 100%;
                margin-bottom: 0.5rem;
            }
            
            /* Fix pour les formulaires sur tablette */
            .form-input, input, select, textarea {
                width: 100%;
                box-sizing: border-box;
            }
        }
        
    </style>
</head>
<body class="h-full bg-gray-50">
    <div class="flex h-full">
        <!-- Sidebar - Visible seulement pour les admins -->
        @if(auth()->user()->isAdmin())
            @include('components.sidebar')
        @endif
        
        <!-- Contenu principal -->
        <div class="flex-1 flex flex-col overflow-hidden main-content">
            <!-- Top Navigation -->
            @include('components.top-navbar')
            
            <!-- Contenu de la page -->
            <main class="flex-1 overflow-y-auto p-6">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Scripts -->
    @stack('scripts')
    
    <!-- JavaScript pour détection tablette -->
    
    <script>
        // Gestion de la sidebar
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const sidebarToggle = document.getElementById('sidebarToggle');
            const mobileMenuButton = document.getElementById('mobileMenuButton');
            const sidebarOverlay = document.getElementById('sidebarOverlay');

            // Fonction pour ouvrir la sidebar
            function openSidebar() {
                if (sidebar) {
                    sidebar.classList.remove('-translate-x-full');
                    sidebar.classList.add('translate-x-0');
                    sidebar.classList.add('open');
                }
                if (sidebarOverlay) {
                    sidebarOverlay.classList.remove('hidden');
                    // Forcer le reflow pour l'animation
                    sidebarOverlay.offsetHeight;
                    sidebarOverlay.style.opacity = '1';
                }
                // Empêcher le scroll du body
                document.body.style.overflow = 'hidden';
            }

            // Fonction pour fermer la sidebar
            function closeSidebar() {
                if (sidebar) {
                    sidebar.classList.remove('translate-x-0');
                    sidebar.classList.add('-translate-x-full');
                    sidebar.classList.remove('open');
                }
                if (sidebarOverlay) {
                    sidebarOverlay.style.opacity = '0';
                    setTimeout(() => {
                        sidebarOverlay.classList.add('hidden');
                    }, 300);
                }
                // Restaurer le scroll du body
                document.body.style.overflow = '';
            }

            // Toggle sidebar sur mobile
            function toggleSidebar() {
                if (sidebar && sidebar.classList.contains('-translate-x-full')) {
                    openSidebar();
                } else {
                    closeSidebar();
                }
            }

            // Événements
            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', closeSidebar);
            }
            if (mobileMenuButton) {
                mobileMenuButton.addEventListener('click', function() {
                    // Vérifier si la sidebar existe (seulement pour les admins)
                    if (sidebar) {
                        openSidebar();
                    } else {
                        console.log('Sidebar non disponible pour cet utilisateur');
                    }
                });
            }
            if (sidebarOverlay) {
                sidebarOverlay.addEventListener('click', closeSidebar);
            }

            // Fermer la sidebar avec la touche Escape
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && sidebar && !sidebar.classList.contains('-translate-x-full')) {
                    closeSidebar();
                }
            });

            // Gestion du redimensionnement de la fenêtre
            window.addEventListener('resize', function() {
                if (window.innerWidth >= 1024) {
                    // Sur desktop, s'assurer que la sidebar est visible
                    if (sidebar) {
                        sidebar.classList.remove('-translate-x-full');
                    }
                    if (sidebarOverlay) {
                        sidebarOverlay.classList.add('hidden');
                    }
                    document.body.style.overflow = '';
                }
            });

            // Fermer la sidebar sur mobile quand on clique sur un lien
            if (sidebar) {
                const sidebarLinks = sidebar.querySelectorAll('a');
                sidebarLinks.forEach(link => {
                    link.addEventListener('click', () => {
                        if (window.innerWidth < 1024) {
                            toggleSidebar();
                        }
                    });
                });
            }
            
            // Gestion du redimensionnement de la fenêtre
            window.addEventListener('resize', function() {
                if (window.innerWidth > 1024) {
                    // Sur desktop, fermer la sidebar si elle est ouverte
                    if (sidebar && !sidebar.classList.contains('-translate-x-full')) {
                        closeSidebar();
                    }
                }
            });
        });
    </script>
</body>
</html>
