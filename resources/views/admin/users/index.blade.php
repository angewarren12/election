@extends('layouts.dashboard-v2')

@section('title', 'Gestion des Utilisateurs')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8">

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            {{ session('error') }}
        </div>
    @endif

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Gestion des Utilisateurs</h1>
            <p class="mt-2 text-gray-600">Gérez les utilisateurs et leurs rôles dans le système</p>
        </div>
        @if(auth()->user()->isAdmin())
        <div class="mt-4 sm:mt-0">
            <a href="{{ route('admin.users.create') }}" 
               class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition-colors duration-200 flex items-center gap-2">
                <i class="fas fa-plus"></i>
                Nouvel Utilisateur
            </a>
        </div>
        @endif
    </div>

    <!-- Statistiques -->
    <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-4 sm:p-6">
            <div class="flex items-center">
                <div class="p-2 sm:p-3 rounded-full bg-blue-100 text-blue-600">
                    <i class="fas fa-users text-sm sm:text-xl"></i>
                </div>
                <div class="ml-2 sm:ml-4">
                    <p class="text-xs sm:text-sm font-medium text-gray-600">Total Utilisateurs</p>
                    <p class="text-lg sm:text-2xl font-bold text-gray-900">{{ $users->total() }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-4 sm:p-6">
            <div class="flex items-center">
                <div class="p-2 sm:p-3 rounded-full bg-green-100 text-green-600">
                    <i class="fas fa-user-check text-sm sm:text-xl"></i>
                </div>
                <div class="ml-2 sm:ml-4">
                    <p class="text-xs sm:text-sm font-medium text-gray-600">Utilisateurs Actifs</p>
                    <p class="text-lg sm:text-2xl font-bold text-gray-900">{{ $users->where('is_active', true)->count() }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-4 sm:p-6">
            <div class="flex items-center">
                <div class="p-2 sm:p-3 rounded-full bg-purple-100 text-purple-600">
                    <i class="fas fa-user-shield text-sm sm:text-xl"></i>
                </div>
                <div class="ml-2 sm:ml-4">
                    <p class="text-xs sm:text-sm font-medium text-gray-600">Administrateurs</p>
                    <p class="text-lg sm:text-2xl font-bold text-gray-900">{{ $users->filter(function($user) { return $user->isAdmin(); })->count() }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-4 sm:p-6">
            <div class="flex items-center">
                <div class="p-2 sm:p-3 rounded-full bg-orange-100 text-orange-600">
                    <i class="fas fa-user-tie text-sm sm:text-xl"></i>
                </div>
                <div class="ml-2 sm:ml-4">
                    <p class="text-xs sm:text-sm font-medium text-gray-600">Superviseurs</p>
                    <p class="text-lg sm:text-2xl font-bold text-gray-900">{{ $users->filter(function($user) { return $user->geographicAssignments->where('role.name', 'like', '%supervisor%')->count() > 0; })->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tableau des utilisateurs -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="px-3 sm:px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Liste des Utilisateurs</h3>
        </div>
        
        <div class="overflow-x-auto -mx-4 sm:mx-0">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Utilisateur
                        </th>
                        <th class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Rôles
                        </th>
                        <th class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Élections
                        </th>
                        <th class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Statut
                        </th>
                        <th class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($users as $user)
                        <tr class="hover:bg-gray-50" data-user-id="{{ $user->id }}">
                            <td class="px-3 sm:px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <div class="h-10 w-10 rounded-full bg-purple-100 flex items-center justify-center">
                                            <i class="fas fa-user text-purple-600"></i>
                                        </div>
                                    </div>
                                    <div class="ml-2 sm:ml-4">
                                        <div class="text-xs sm:text-sm font-medium text-gray-900" data-user-name>{{ $user->name }}</div>
                                        <div class="text-sm text-gray-500" data-user-email>{{ $user->email }}</div>
                                        @if($user->phone)
                                            <div class="text-xs text-gray-400" data-user-phone>{{ $user->phone }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-3 sm:px-6 py-4">
                                <div class="flex flex-wrap gap-1">
                                    @forelse($user->geographicAssignments as $assignment)
                                        <span class="role-item inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                            {{ $assignment->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}"
                                            data-role-id="{{ $assignment->id }}">
                                            {{ $assignment->role->display_name }}
                                        </span>
                                    @empty
                                        <span class="text-gray-500 text-sm">Aucun rôle</span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="px-3 sm:px-6 py-4">
                                @if($user->geographicAssignments->count() > 0)
                                    <div class="flex flex-wrap gap-1">
                                        @foreach($user->geographicAssignments as $assignment)
                                            @if($assignment->election)
                                                <span class="election-item inline-flex items-center px-2 py-1 rounded text-xs bg-blue-100 text-blue-800"
                                                      data-election-id="{{ $assignment->election->id }}">
                                                    {{ $assignment->election->name }}
                                                </span>
                                            @endif
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-gray-500">Aucune élection</span>
                                @endif
                            </td>
                            <td class="px-3 sm:px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    {{ $user->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}" data-user-active>
                                    {{ $user->is_active ? 'Actif' : 'Inactif' }}
                                </span>
                            </td>
                            <td class="px-3 sm:px-6 py-4 whitespace-nowrap text-xs sm:text-sm font-medium">
                                <div class="flex space-x-2">
                                    <button onclick="openViewUserModal({{ $user->id }})" 
                                            class="text-indigo-600 hover:text-indigo-900" title="Voir détails">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button onclick="openEditUserModal({{ $user->id }})" 
                                            class="text-blue-600 hover:text-blue-900" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    @if($user->id !== auth()->id())
                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="text-red-600 hover:text-red-900"
                                                    onclick="return confirm('Désactiver cet utilisateur ?')"
                                                    title="Désactiver">
                                                <i class="fas fa-ban"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-3 sm:px-6 py-4 text-center text-gray-500">
                                Aucun utilisateur trouvé
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($users->hasPages())
            <div class="px-3 sm:px-6 py-4 border-t border-gray-200">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modal de détail utilisateur -->
@include('components.modals.user-detail-modal')

@endsection

@push('styles')
<style>
    .role-item {
        transition: all 0.3s ease;
    }
    .role-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    
    /* S'assurer que le modal passe au-dessus de la sidebar */
    #userManagementModal {
        z-index: 9999 !important;
    }
    
    #userManagementModal .modal-content {
        z-index: 10000 !important;
    }
</style>
@endpush

@push('scripts')
<script src="{{ asset('js/dynamic-dropdowns.js') }}"></script>
<script src="{{ asset('js/user-management.js') }}"></script>
<script>
// Fonction pour ouvrir le modal de détails utilisateur
function openViewUserModal(userId) {
    // Récupérer les données utilisateur depuis le DOM
    const userRow = document.querySelector(`[data-user-id="${userId}"]`);
    if (!userRow) {
        console.error('Utilisateur non trouvé:', userId);
        return;
    }
    
    // Extraire les données utilisateur
    const userData = {
        id: userId,
        name: userRow.querySelector('[data-user-name]')?.textContent || 'N/A',
        email: userRow.querySelector('[data-user-email]')?.textContent || 'N/A',
        phone: userRow.querySelector('[data-user-phone]')?.textContent || 'Non renseigné',
        is_active: userRow.querySelector('[data-user-active]')?.textContent?.includes('Actif') || false,
        roles: extractRolesFromRow(userRow),
        elections: extractElectionsFromRow(userRow),
        assignments: extractGeographicAssignmentsFromRow(userRow)
    };
    
    // Déclencher l'événement pour ouvrir le modal
    window.dispatchEvent(new CustomEvent('open-user-modal', {
        detail: userData
    }));
}

// Fonction pour extraire les rôles depuis le DOM
function extractRolesFromRow(userRow) {
    const roles = [];
    const roleElements = userRow.querySelectorAll('.role-item');
    roleElements.forEach(element => {
        roles.push({
            id: element.dataset.roleId || Math.random(),
            name: element.textContent.trim()
        });
    });
    return roles;
}

// Fonction pour extraire les élections depuis le DOM
function extractElectionsFromRow(userRow) {
    const elections = [];
    const electionElements = userRow.querySelectorAll('.election-item');
    electionElements.forEach(element => {
        elections.push({
            id: element.dataset.electionId || Math.random(),
            name: element.textContent.trim()
        });
    });
    return elections;
}

// Fonction pour extraire les assignations géographiques depuis le DOM
function extractGeographicAssignmentsFromRow(userRow) {
    const assignments = [];
    
    // Récupérer les rôles et élections de manière structurée
    const roleElements = userRow.querySelectorAll('.role-item');
    const electionElements = userRow.querySelectorAll('.election-item');
    
    // Si aucun rôle trouvé, essayer une approche alternative
    if (roleElements.length === 0) {
        // Chercher dans toutes les colonnes pour les rôles
        const allRoleSpans = userRow.querySelectorAll('span[class*="bg-green-100"], span[class*="bg-red-100"]');
        allRoleSpans.forEach(span => {
            const text = span.textContent.trim();
            if (text !== 'Actif' && text !== 'Inactif' && !text.includes('Élection')) {
                roleElements.push(span);
            }
        });
    }
    
    // Si aucune élection trouvée, essayer une approche alternative
    if (electionElements.length === 0) {
        const allElectionSpans = userRow.querySelectorAll('span[class*="bg-blue-100"]');
        allElectionSpans.forEach(span => {
            const text = span.textContent.trim();
            if (text.includes('Élection')) {
                electionElements.push(span);
            }
        });
    }
    
    // Créer une assignation unique par rôle
    roleElements.forEach(roleElement => {
        const roleName = roleElement.textContent.trim();
        const electionName = electionElements.length > 0 ? electionElements[0].textContent.trim() : '';
        
        // Extraire les informations géographiques du nom de l'utilisateur
        let commune = '', sousPrefecture = '', department = '', region = '';
        
        if (roleName.includes('Communal') || roleName.includes('Commune')) {
            // Extraire le nom de la commune du nom d'utilisateur
            const userName = userRow.querySelector('[data-user-name]')?.textContent.trim() || '';
            if (userName.includes('Boundiali')) {
                commune = 'Boundiali';
                department = 'Boundiali';
                region = 'Bagoué';
            }
        }
        
        assignments.push({
            id: Math.random(),
            role: roleName,
            election: electionName,
            commune: commune,
            sousPrefecture: sousPrefecture,
            department: department,
            region: region,
            status: 'Actif'
        });
    });
    
    return assignments;
}

// Fonction pour ouvrir le modal d'édition utilisateur
function openEditUserModal(userId) {
    // Rediriger vers la page d'édition
    window.location.href = `/admin/users/${userId}/edit`;
}
</script>
@endpush

@include('components.modals.user-management-modal')









