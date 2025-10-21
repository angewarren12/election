<!-- Overlay pour mobile -->
<div id="sidebarOverlay" class="fixed inset-0 z-40 bg-black bg-opacity-50 lg:hidden hidden transition-opacity duration-300"></div>

<!-- Sidebar -->
<aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-gray-200 transform transition-transform duration-300 ease-in-out -translate-x-full lg:translate-x-0 lg:static lg:inset-0 sidebar-transition">
    <div class="flex flex-col h-full">
        <!-- Logo / Header -->
        <div class="flex items-center justify-between h-16 px-6 border-b border-gray-200">
            <div class="flex items-center space-x-3">
                <div class="w-8 h-8 bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg flex items-center justify-center">
                    <i class="fas fa-vote-yea text-white"></i>
                </div>
                <span class="text-lg font-bold text-gray-900">Election CI</span>
            </div>
            <button id="sidebarToggle" class="lg:hidden text-gray-500 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 overflow-y-auto px-4 py-4">
            <div class="space-y-1">
                <!-- Dashboard -->
                <a href="{{ route('dashboard.v2') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg {{ request()->routeIs('dashboard.v2') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-50' }}">
                    <i class="fas fa-tachometer-alt mr-3 {{ request()->routeIs('dashboard.v2') ? 'text-blue-600' : 'text-gray-400' }}"></i>
                    Dashboard
                </a>

                <!-- Élections -->
                <a href="{{ route('elections.index') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg {{ request()->routeIs('elections.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-50' }}">
                    <i class="fas fa-vote-yea mr-3 {{ request()->routeIs('elections.*') ? 'text-blue-600' : 'text-gray-400' }}"></i>
                    Élections
                </a>

                <!-- Utilisateurs -->
                <a href="{{ route('admin.users.index') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg {{ request()->routeIs('admin.users.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-50' }}">
                    <i class="fas fa-users mr-3 {{ request()->routeIs('admin.users.*') ? 'text-blue-600' : 'text-gray-400' }}"></i>
                    Utilisateurs
                </a>

                <!-- Analytics -->
                <a href="{{ route('analytics.dashboard', 1) }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg {{ request()->routeIs('analytics.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-50' }}">
                    <i class="fas fa-chart-bar mr-3 {{ request()->routeIs('analytics.*') ? 'text-blue-600' : 'text-gray-400' }}"></i>
                    Analytics
                </a>

                <!-- Monitoring Temps Réel -->
                <a href="{{ route('realtime.index') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg {{ request()->routeIs('realtime.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-50' }}">
                    <i class="fas fa-chart-line mr-3 {{ request()->routeIs('realtime.*') ? 'text-blue-600' : 'text-gray-400' }}"></i>
                    Monitoring Temps Réel
                </a>

                <!-- Comptage -->
                <a href="{{ route('counting.index') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg {{ request()->routeIs('counting.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-50' }}">
                    <i class="fas fa-calculator mr-3 {{ request()->routeIs('counting.*') ? 'text-blue-600' : 'text-gray-400' }}"></i>
                    Comptage
                </a>

                <!-- Gestion des Rôles -->
                <a href="{{ route('admin.role-management') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg {{ request()->routeIs('admin.role-management') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-50' }}">
                    <i class="fas fa-user-shield mr-3 {{ request()->routeIs('admin.role-management') ? 'text-blue-600' : 'text-gray-400' }}"></i>
                    Gestion des Rôles
                </a>
            </div>

            <!-- Divider -->
            <div class="my-4 border-t border-gray-200"></div>

            <!-- Section Hiérarchie -->
            <div class="space-y-1">
                <p class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">
                    Hiérarchie
                </p>

                <a href="{{ route('hierarchy.index') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg {{ request()->routeIs('hierarchy.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-50' }}">
                    <i class="fas fa-sitemap mr-3 {{ request()->routeIs('hierarchy.*') ? 'text-blue-600' : 'text-gray-400' }}"></i>
                    Gestion de la Hiérarchie
                </a>
            </div>
        </nav>

        <!-- Footer -->
        <div class="border-t border-gray-200 p-4">
            <div class="flex items-center space-x-3">
                <div class="w-8 h-8 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center">
                    <i class="fas fa-user text-white text-xs"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-900 truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-500 truncate">Administrateur</p>
                </div>
            </div>
        </div>
    </div>
</aside>

