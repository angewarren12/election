<!-- Top Navigation Bar -->
<nav class="bg-white shadow-sm border-b border-gray-200">
    <div class="flex items-center justify-between h-16 px-4">
        <!-- Bouton menu et titre de page -->
        <div class="flex items-center">
            @if(auth()->user()->isAdmin())
                <button id="mobileMenuButton" class="lg:hidden text-gray-500 hover:text-gray-600 focus:outline-none focus:text-gray-600">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            @endif
            
            <div class="ml-4 lg:ml-0">
                <h1 class="text-xl font-semibold text-gray-900">
                    @yield('page-title', 'Dashboard')
                </h1>
                @hasSection('page-description')
                    <p class="text-sm text-gray-600">@yield('page-description')</p>
                @endif
            </div>
        </div>

        <!-- Actions de la page -->
        <div class="flex items-center space-x-4">
            @hasSection('page-actions')
                @yield('page-actions')
            @endif

            <!-- Notifications -->
            <div class="relative">
                <button class="text-gray-500 hover:text-gray-600 focus:outline-none focus:text-gray-600">
                    <i class="fas fa-bell text-xl"></i>
                    <span class="absolute -top-1 -right-1 h-4 w-4 bg-red-500 text-white text-xs rounded-full flex items-center justify-center">3</span>
                </button>
            </div>

            <!-- Menu utilisateur -->
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open" class="flex items-center space-x-3 hover:bg-gray-50 rounded-lg p-2 transition-colors">
                    <div class="text-right">
                        <p class="text-sm font-medium text-gray-700">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-500">
                            @if(auth()->user()->isAdmin())
                                Administrateur
                            @else
                                {{ auth()->user()->getPrimaryRole()?->display_name ?? 'Utilisateur' }}
                            @endif
                        </p>
                    </div>
                    <div class="h-8 w-8 rounded-full bg-purple-100 flex items-center justify-center">
                        <i class="fas fa-user text-purple-600"></i>
                    </div>
                    <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                </button>

                <!-- Dropdown menu -->
                <div x-show="open" 
                     @click.away="open = false"
                     x-transition:enter="transition ease-out duration-100"
                     x-transition:enter-start="transform opacity-0 scale-95"
                     x-transition:enter-end="transform opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-75"
                     x-transition:leave-start="transform opacity-100 scale-100"
                     x-transition:leave-end="transform opacity-0 scale-95"
                     class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 py-1 z-50">
                    
                    <!-- Dashboard V2 -->
                    <a href="{{ route('dashboard.v2') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                        <i class="fas fa-tachometer-alt mr-3 text-gray-400"></i>
                        Dashboard V2
                    </a>
                    
                    <!-- Profil -->
                    <a href="#" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                        <i class="fas fa-user mr-3 text-gray-400"></i>
                        Mon Profil
                    </a>
                    
                    <!-- Changer mot de passe -->
                    <a href="{{ route('password.change') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                        <i class="fas fa-key mr-3 text-gray-400"></i>
                        Changer mot de passe
                    </a>
                    
                    <!-- Tendances -->
                    @if(auth()->user()->isAdmin())
                    <a href="{{ route('realtime.index') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                        <i class="fas fa-chart-line mr-3 text-gray-400"></i>
                        Monitoring Temps Réel
                    </a>
                    @else
                    <a href="{{ route('counting.index') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                        <i class="fas fa-calculator mr-3 text-gray-400"></i>
                        Comptage des Votants
                    </a>
                    @endif
                    
                    <!-- Paramètres -->
                    <a href="#" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                        <i class="fas fa-cog mr-3 text-gray-400"></i>
                        Paramètres
                    </a>
                    
                    <!-- Séparateur -->
                    <div class="border-t border-gray-100 my-1"></div>
                    
                    <!-- Déconnexion -->
                    <form method="POST" action="{{ route('logout') }}" class="block">
                        @csrf
                        <button type="submit" class="flex items-center w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                            <i class="fas fa-sign-out-alt mr-3"></i>
                            Se déconnecter
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</nav>














