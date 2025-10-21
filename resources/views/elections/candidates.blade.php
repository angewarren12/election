@extends('layouts.dashboard-v2')

@section('title', 'Candidats - ' . $election->name)

@section('content')
<!-- En-tête -->
<div class="mb-8">
    <div class="metro-card">
        <div class="bg-gradient-to-r from-blue-600 to-purple-600 px-6 py-6 rounded-t-xl">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                <div class="flex items-center mb-4 lg:mb-0">
                    <div class="w-16 h-16 bg-white bg-opacity-20 rounded-2xl flex items-center justify-center mr-4">
                        <i class="fas fa-users text-white text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-white mb-2">Candidats</h1>
                        <p class="text-blue-100">{{ $election->name }}</p>
                    </div>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('elections.show', $election) }}" 
                       class="px-4 py-2 bg-white bg-opacity-20 hover:bg-opacity-30 text-white rounded-xl font-medium transition-all duration-200 flex items-center">
                        <i class="fas fa-arrow-left mr-2"></i>Retour à l'élection
                    </a>
                    @if(auth()->user()->canCreateCandidates($election))
                        <a href="{{ route('elections.candidates.create', $election) }}" 
                           class="px-4 py-2 bg-white text-blue-600 hover:bg-blue-50 rounded-xl font-medium transition-all duration-200 flex items-center">
                            <i class="fas fa-plus mr-2"></i>Nouveau candidat
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Messages de succès/erreur -->
@if(session('success'))
<div class="mb-6">
    <div class="metro-card bg-green-50 border-l-4 border-green-400">
        <div class="px-4 py-3">
            <div class="flex items-center">
                <i class="fas fa-check-circle text-green-400 mr-3"></i>
                <p class="text-green-700 font-medium">{{ session('success') }}</p>
            </div>
        </div>
    </div>
</div>
@endif

@if(session('error'))
<div class="mb-6">
    <div class="metro-card bg-red-50 border-l-4 border-red-400">
        <div class="px-4 py-3">
            <div class="flex items-center">
                <i class="fas fa-exclamation-circle text-red-400 mr-3"></i>
                <p class="text-red-700 font-medium">{{ session('error') }}</p>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Statistiques -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="metro-card">
        <div class="p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mr-4">
                    <i class="fas fa-users text-blue-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-gray-600 text-sm font-medium">Total candidats</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $candidates->total() }}</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="metro-card">
        <div class="p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center mr-4">
                    <i class="fas fa-user-check text-green-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-gray-600 text-sm font-medium">Candidats actifs</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $candidates->where('is_active', true)->count() }}</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="metro-card">
        <div class="p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center mr-4">
                    <i class="fas fa-flag text-purple-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-gray-600 text-sm font-medium">Partis politiques</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $candidates->pluck('political_party')->filter()->unique()->count() }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Liste des candidats -->
<div class="metro-card overflow-hidden" x-data="{ viewMode: 'list' }">
    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-6 py-4 border-b border-gray-200">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-900 flex items-center">
                <i class="fas fa-users text-blue-600 mr-3"></i>
                Liste des candidats
            </h2>
            <div class="flex items-center gap-4">
                <div class="text-sm text-gray-600">
                    {{ $candidates->count() }} candidat{{ $candidates->count() > 1 ? 's' : '' }}
                </div>
                <!-- Boutons de bascule de vue -->
                <div class="flex bg-white rounded-lg p-1 shadow-sm border border-gray-200">
                    <button @click="viewMode = 'list'" 
                            :class="viewMode === 'list' ? 'bg-blue-600 text-white' : 'text-gray-600 hover:text-gray-900'"
                            class="px-3 py-1.5 rounded-md transition-all duration-200 flex items-center text-sm font-medium">
                        <i class="fas fa-list mr-2"></i>Liste
                    </button>
                    <button @click="viewMode = 'grid'" 
                            :class="viewMode === 'grid' ? 'bg-blue-600 text-white' : 'text-gray-600 hover:text-gray-900'"
                            class="px-3 py-1.5 rounded-md transition-all duration-200 flex items-center text-sm font-medium">
                        <i class="fas fa-th-large mr-2"></i>Cartes
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    @if($candidates->count() > 0)
    
    <!-- Vue Liste -->
    <div x-show="viewMode === 'list'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
        <!-- Version desktop -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        <i class="fas fa-user mr-2"></i>Candidat
                    </th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        <i class="fas fa-flag mr-2"></i>Parti politique
                    </th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        <i class="fas fa-phone mr-2"></i>Contact
                    </th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        <i class="fas fa-info-circle mr-2"></i>Statut
                    </th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        <i class="fas fa-cog mr-2"></i>Actions
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @foreach($candidates as $candidate)
                <tr class="hover:bg-gradient-to-r hover:from-blue-50 hover:to-indigo-50 transition-all duration-300 group">
                    <td class="px-6 py-5 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="relative">
                                @if($candidate->photo)
                                    <img src="/storage/candidates/{{ $candidate->photo }}" 
                                         alt="{{ $candidate->first_name }} {{ $candidate->last_name }}"
                                         class="w-12 h-12 rounded-full object-cover mr-4 border-2 border-white shadow-md">
                                @else
                                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 via-purple-500 to-indigo-600 rounded-full flex items-center justify-center mr-4 border-2 border-white shadow-md">
                                        <span class="text-white font-bold text-sm">
                                            {{ strtoupper(substr($candidate->first_name, 0, 1) . substr($candidate->last_name, 0, 1)) }}
                                        </span>
                                    </div>
                                @endif
                                @if($candidate->is_active)
                                    <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-green-400 border-2 border-white rounded-full"></div>
                                @endif
                            </div>
                            <div>
                                <div class="text-sm font-semibold text-gray-900 group-hover:text-blue-700 transition-colors">
                                    {{ $candidate->first_name }} {{ $candidate->last_name }}
                                    @if($candidate->nickname)
                                        <span class="text-gray-500 font-normal">({{ $candidate->nickname }})</span>
                                    @endif
                                </div>
                                <div class="text-xs text-gray-500 flex items-center mt-1">
                                    <i class="fas fa-{{ $candidate->gender === 'male' ? 'mars' : 'venus' }} mr-1"></i>
                                    {{ $candidate->gender === 'male' ? 'Homme' : 'Femme' }}
                                    @if($candidate->birth_date)
                                        <span class="mx-2">•</span>
                                        <i class="fas fa-birthday-cake mr-1"></i>
                                        {{ \Carbon\Carbon::parse($candidate->birth_date)->age }} ans
                                    @endif
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-5 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-gradient-to-r from-red-500 to-pink-500 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-flag text-white text-xs"></i>
                            </div>
                            <div>
                                <div class="text-sm font-medium text-gray-900">
                                    {{ $candidate->political_party ?? 'Indépendant' }}
                                </div>
                                @if($candidate->political_party)
                                    <div class="text-xs text-gray-500">Parti politique</div>
                                @else
                                    <div class="text-xs text-gray-500">Candidat indépendant</div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-5 whitespace-nowrap">
                        <div class="space-y-1">
                            @if($candidate->phone)
                                <div class="flex items-center text-sm text-gray-700">
                                    <i class="fas fa-phone text-green-500 mr-2 w-4"></i>
                                    <span class="font-medium">{{ $candidate->phone }}</span>
                                </div>
                            @endif
                            @if($candidate->email)
                                <div class="flex items-center text-sm text-gray-700">
                                    <i class="fas fa-envelope text-blue-500 mr-2 w-4"></i>
                                    <span class="font-medium">{{ $candidate->email }}</span>
                                </div>
                            @endif
                            @if(!$candidate->phone && !$candidate->email)
                                <div class="text-sm text-gray-400 italic">Aucun contact</div>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-5 whitespace-nowrap">
                        <div class="flex items-center">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                                {{ $candidate->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                <div class="w-2 h-2 rounded-full mr-2 {{ $candidate->is_active ? 'bg-green-400' : 'bg-red-400' }}"></div>
                                {{ $candidate->is_active ? 'Actif' : 'Inactif' }}
                            </span>
                        </div>
                    </td>
                    <td class="px-6 py-5 whitespace-nowrap text-sm font-medium">
                        <div class="flex items-center space-x-2">
                            <button onclick="viewCandidate({{ $candidate->id }})" 
                                    class="inline-flex items-center px-3 py-2 text-xs font-medium text-blue-600 bg-blue-50 rounded-lg hover:bg-blue-100 hover:text-blue-700 transition-all duration-200 group">
                                <i class="fas fa-eye mr-1 group-hover:scale-110 transition-transform"></i>
                                Voir
                            </button>
                            @if(auth()->user()->canEditCandidates($election))
                                <a href="{{ route('elections.candidates.edit', [$election, $candidate]) }}" 
                                   class="inline-flex items-center px-3 py-2 text-xs font-medium text-indigo-600 bg-indigo-50 rounded-lg hover:bg-indigo-100 hover:text-indigo-700 transition-all duration-200 group">
                                    <i class="fas fa-edit mr-1 group-hover:scale-110 transition-transform"></i>
                                    Modifier
                                </a>
                            @endif
                            @if(auth()->user()->canDeleteCandidates($election))
                                <button onclick="deleteCandidate({{ $candidate->id }})" 
                                        class="inline-flex items-center px-3 py-2 text-xs font-medium text-red-600 bg-red-50 rounded-lg hover:bg-red-100 hover:text-red-700 transition-all duration-200 group">
                                    <i class="fas fa-trash mr-1 group-hover:scale-110 transition-transform"></i>
                                    Supprimer
                                </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <!-- Version mobile -->
    <div class="md:hidden">
        <div class="space-y-4 p-4">
            @foreach($candidates as $candidate)
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                <!-- En-tête du candidat -->
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-6 py-4">
                    <div class="flex items-center">
                        <div class="relative">
                            @if($candidate->photo)
                                <img src="/storage/candidates/{{ $candidate->photo }}" 
                                     alt="{{ $candidate->first_name }} {{ $candidate->last_name }}"
                                     class="w-16 h-16 rounded-full object-cover border-3 border-white shadow-md">
                            @else
                                <div class="w-16 h-16 bg-gradient-to-br from-blue-500 via-purple-500 to-indigo-600 rounded-full flex items-center justify-center border-3 border-white shadow-md">
                                    <span class="text-white font-bold text-lg">
                                        {{ strtoupper(substr($candidate->first_name, 0, 1) . substr($candidate->last_name, 0, 1)) }}
                                    </span>
                                </div>
                            @endif
                            @if($candidate->is_active)
                                <div class="absolute -bottom-1 -right-1 w-5 h-5 bg-green-400 border-2 border-white rounded-full"></div>
                            @endif
                        </div>
                        <div class="ml-4 flex-1">
                            <h3 class="text-lg font-bold text-gray-900">
                                {{ $candidate->first_name }} {{ $candidate->last_name }}
                                @if($candidate->nickname)
                                    <span class="text-gray-500 font-normal text-sm">({{ $candidate->nickname }})</span>
                                @endif
                            </h3>
                            <div class="flex items-center mt-1">
                                <div class="w-6 h-6 bg-gradient-to-r from-red-500 to-pink-500 rounded-lg flex items-center justify-center mr-2">
                                    <i class="fas fa-flag text-white text-xs"></i>
                                </div>
                                <span class="text-sm font-medium text-gray-700">{{ $candidate->political_party ?? 'Indépendant' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Informations -->
                <div class="px-6 py-4 space-y-3">
                    <!-- Genre et âge -->
                    <div class="flex items-center text-sm text-gray-600">
                        <i class="fas fa-{{ $candidate->gender === 'male' ? 'mars' : 'venus' }} text-blue-500 mr-2"></i>
                        {{ $candidate->gender === 'male' ? 'Homme' : 'Femme' }}
                        @if($candidate->birth_date)
                            <span class="mx-2">•</span>
                            <i class="fas fa-birthday-cake text-blue-500 mr-1"></i>
                            {{ \Carbon\Carbon::parse($candidate->birth_date)->age }} ans
                        @endif
                    </div>
                    
                    <!-- Contact -->
                    @if($candidate->phone || $candidate->email)
                    <div class="space-y-2">
                        @if($candidate->phone)
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-phone text-green-500 mr-2"></i>
                            {{ $candidate->phone }}
                        </div>
                        @endif
                        @if($candidate->email)
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-envelope text-blue-500 mr-2"></i>
                            {{ $candidate->email }}
                        </div>
                        @endif
                    </div>
                    @endif
                    
                    <!-- Statut -->
                    <div class="flex items-center justify-between pt-2 border-t border-gray-100">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                            {{ $candidate->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            <div class="w-2 h-2 rounded-full mr-2 {{ $candidate->is_active ? 'bg-green-400' : 'bg-red-400' }}"></div>
                            {{ $candidate->is_active ? 'Actif' : 'Inactif' }}
                        </span>
                        
                        <!-- Actions -->
                        <div class="flex items-center space-x-2">
                            <button onclick="viewCandidate({{ $candidate->id }})" 
                                    class="inline-flex items-center px-3 py-1 text-xs font-medium text-blue-600 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                                <i class="fas fa-eye mr-1"></i>
                                Voir
                            </button>
                            @if(auth()->user()->canEditCandidates($election))
                                <a href="{{ route('elections.candidates.edit', [$election, $candidate]) }}" 
                                   class="inline-flex items-center px-3 py-1 text-xs font-medium text-indigo-600 bg-indigo-50 rounded-lg hover:bg-indigo-100 transition-colors">
                                    <i class="fas fa-edit mr-1"></i>
                                    Modifier
                                </a>
                            @endif
                            @if(auth()->user()->canDeleteCandidates($election))
                                <button onclick="deleteCandidate({{ $candidate->id }})" 
                                        class="inline-flex items-center px-3 py-1 text-xs font-medium text-red-600 bg-red-50 rounded-lg hover:bg-red-100 transition-colors">
                                    <i class="fas fa-trash mr-1"></i>
                                    Supprimer
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    </div>
    <!-- Fin Vue Liste -->
    
    <!-- Vue Cartes -->
    <div x-show="viewMode === 'grid'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($candidates as $candidate)
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                    <!-- En-tête avec photo -->
                    <div class="bg-gradient-to-r from-blue-500 to-indigo-600 px-6 py-8 text-center relative">
                        <div class="absolute top-4 right-4">
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold
                                {{ $candidate->is_active ? 'bg-green-400 text-green-900' : 'bg-red-400 text-red-900' }}">
                                <div class="w-1.5 h-1.5 rounded-full mr-1 {{ $candidate->is_active ? 'bg-green-900' : 'bg-red-900' }}"></div>
                                {{ $candidate->is_active ? 'Actif' : 'Inactif' }}
                            </span>
                        </div>
                        <div class="flex justify-center mb-4">
                            @if($candidate->photo)
                                <img src="/storage/candidates/{{ $candidate->photo }}" 
                                     alt="{{ $candidate->first_name }} {{ $candidate->last_name }}"
                                     class="w-24 h-24 rounded-full object-cover border-4 border-white shadow-xl">
                            @else
                                <div class="w-24 h-24 bg-white rounded-full flex items-center justify-center border-4 border-white shadow-xl">
                                    <span class="text-blue-600 font-bold text-2xl">
                                        {{ strtoupper(substr($candidate->first_name, 0, 1) . substr($candidate->last_name, 0, 1)) }}
                                    </span>
                                </div>
                            @endif
                        </div>
                        <h3 class="text-xl font-bold text-white mb-1">
                            {{ $candidate->first_name }} {{ $candidate->last_name }}
                        </h3>
                        @if($candidate->nickname)
                            <p class="text-blue-100 text-sm">"{{ $candidate->nickname }}"</p>
                        @endif
                    </div>
                    
                    <!-- Informations -->
                    <div class="px-6 py-4 space-y-3">
                        <!-- Parti politique -->
                        <div class="flex items-center justify-center pb-3 border-b border-gray-100">
                            <div class="w-8 h-8 bg-gradient-to-r from-red-500 to-pink-500 rounded-lg flex items-center justify-center mr-2">
                                <i class="fas fa-flag text-white text-sm"></i>
                            </div>
                            <span class="text-sm font-semibold text-gray-900">{{ $candidate->political_party ?? 'Indépendant' }}</span>
                        </div>
                        
                        <!-- Genre et âge -->
                        <div class="flex items-center justify-center text-sm text-gray-600">
                            <i class="fas fa-{{ $candidate->gender === 'male' ? 'mars' : 'venus' }} text-blue-500 mr-2"></i>
                            {{ $candidate->gender === 'male' ? 'Homme' : 'Femme' }}
                            @if($candidate->birth_date)
                                <span class="mx-2">•</span>
                                <i class="fas fa-birthday-cake text-blue-500 mr-1"></i>
                                {{ \Carbon\Carbon::parse($candidate->birth_date)->age }} ans
                            @endif
                        </div>
                        
                        <!-- Contact -->
                        @if($candidate->phone || $candidate->email)
                        <div class="space-y-2 pt-2">
                            @if($candidate->phone)
                            <div class="flex items-center justify-center text-sm text-gray-600">
                                <i class="fas fa-phone text-green-500 mr-2"></i>
                                {{ $candidate->phone }}
                            </div>
                            @endif
                            @if($candidate->email)
                            <div class="flex items-center justify-center text-sm text-gray-600 truncate">
                                <i class="fas fa-envelope text-blue-500 mr-2"></i>
                                <span class="truncate">{{ $candidate->email }}</span>
                            </div>
                            @endif
                        </div>
                        @endif
                    </div>
                    
                    <!-- Actions -->
                    <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-center space-x-2">
                        <button onclick="viewCandidate({{ $candidate->id }})" 
                                class="flex-1 inline-flex items-center justify-center px-3 py-2 text-sm font-medium text-blue-600 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                            <i class="fas fa-eye mr-1"></i>
                            Voir
                        </button>
                        @if(auth()->user()->canEditCandidates($election))
                        <a href="{{ route('elections.candidates.edit', [$election, $candidate]) }}" 
                           class="flex-1 inline-flex items-center justify-center px-3 py-2 text-sm font-medium text-indigo-600 bg-indigo-50 rounded-lg hover:bg-indigo-100 transition-colors">
                            <i class="fas fa-edit mr-1"></i>
                            Modifier
                        </a>
                        @endif
                        @if(auth()->user()->canDeleteCandidates($election))
                        <button onclick="deleteCandidate({{ $candidate->id }})" 
                                class="inline-flex items-center justify-center px-3 py-2 text-sm font-medium text-red-600 bg-red-50 rounded-lg hover:bg-red-100 transition-colors">
                            <i class="fas fa-trash"></i>
                        </button>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- Fin Vue Cartes -->
    
    <!-- Pagination -->
    <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
        <div class="flex items-center justify-between">
            <div class="text-sm text-gray-600">
                Affichage de {{ $candidates->firstItem() }} à {{ $candidates->lastItem() }} sur {{ $candidates->total() }} candidats
            </div>
            <div class="flex items-center space-x-2">
                {{ $candidates->links() }}
            </div>
        </div>
    </div>
    @else
    <div class="px-6 py-16 text-center bg-gradient-to-br from-gray-50 to-blue-50">
        <div class="w-20 h-20 bg-gradient-to-br from-blue-100 to-indigo-100 rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg">
            <i class="fas fa-users text-blue-500 text-3xl"></i>
        </div>
        <h3 class="text-xl font-semibold text-gray-900 mb-3">Aucun candidat trouvé</h3>
        <p class="text-gray-600 mb-6 max-w-md mx-auto">Commencez par ajouter des candidats à cette élection pour pouvoir les gérer et suivre leurs informations.</p>
        <button onclick="openCandidateModal()" 
                class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-medium rounded-xl hover:from-blue-700 hover:to-indigo-700 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
            <i class="fas fa-plus mr-2"></i>Ajouter le premier candidat
        </button>
    </div>
    @endif
</div>

<!-- Modal pour ajouter/modifier un candidat -->
<div id="candidateModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 backdrop-blur-sm">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-3xl shadow-2xl max-w-3xl w-full max-h-[90vh] overflow-y-auto transform transition-all duration-300 scale-95 opacity-0" id="candidateModalContent">
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-8 py-6 rounded-t-3xl">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-white bg-opacity-20 rounded-2xl flex items-center justify-center mr-4">
                            <i class="fas fa-user-plus text-white text-xl"></i>
                        </div>
                        <div>
                            <h3 id="candidateModalTitle" class="text-xl font-bold text-white">Nouveau candidat</h3>
                            <p class="text-blue-100 text-sm">Ajouter un candidat à l'élection</p>
                        </div>
                    </div>
                    <button onclick="closeCandidateModal()" 
                            class="w-10 h-10 bg-white bg-opacity-20 hover:bg-opacity-30 rounded-xl flex items-center justify-center text-white transition-all duration-200 hover:scale-110">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>
            </div>
            
            <form id="candidateForm" class="p-6">
                <input type="hidden" id="candidateId" name="candidate_id">
                <input type="hidden" name="election_id" value="{{ $election->id }}">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Prénom -->
                    <div>
                        <label for="first_name" class="block text-sm font-medium text-gray-700 mb-2">Prénom *</label>
                        <input type="text" id="first_name" name="first_name" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    
                    <!-- Nom -->
                    <div>
                        <label for="last_name" class="block text-sm font-medium text-gray-700 mb-2">Nom *</label>
                        <input type="text" id="last_name" name="last_name" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    
                    <!-- Surnom -->
                    <div>
                        <label for="nickname" class="block text-sm font-medium text-gray-700 mb-2">Surnom</label>
                        <input type="text" id="nickname" name="nickname"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    
                    <!-- Genre -->
                    <div>
                        <label for="gender" class="block text-sm font-medium text-gray-700 mb-2">Genre *</label>
                        <select id="gender" name="gender" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">Sélectionner...</option>
                            <option value="male">Homme</option>
                            <option value="female">Femme</option>
                        </select>
                    </div>
                    
                    <!-- Date de naissance -->
                    <div>
                        <label for="birth_date" class="block text-sm font-medium text-gray-700 mb-2">Date de naissance</label>
                        <input type="date" id="birth_date" name="birth_date"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    
                    <!-- Parti politique -->
                    <div>
                        <label for="political_party" class="block text-sm font-medium text-gray-700 mb-2">Parti politique</label>
                        <input type="text" id="political_party" name="political_party"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    
                    <!-- Téléphone -->
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Téléphone</label>
                        <input type="tel" id="phone" name="phone"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    
                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <input type="email" id="email" name="email"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                </div>
                
                <!-- Adresse -->
                <div class="mt-6">
                    <label for="address" class="block text-sm font-medium text-gray-700 mb-2">Adresse</label>
                    <textarea id="address" name="address" rows="3"
                              class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                </div>
                
                <!-- Biographie -->
                <div class="mt-6">
                    <label for="biography" class="block text-sm font-medium text-gray-700 mb-2">Biographie</label>
                    <textarea id="biography" name="biography" rows="4"
                              class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                </div>
                
                <!-- Photo du candidat -->
                <div class="mt-6">
                    <label for="photo" class="block text-sm font-medium text-gray-700 mb-2">Photo du candidat</label>
                    <div class="flex items-center space-x-4">
                        <div class="flex-shrink-0">
                            <img id="photoPreview" class="w-20 h-20 rounded-full object-cover border-2 border-gray-300" 
                                 src="/images/default-avatar.svg" alt="Aperçu photo">
                        </div>
                        <div class="flex-1">
                            <input type="file" id="photo" name="photo" accept="image/*" 
                                   class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                                   onchange="previewPhoto(this)">
                            <p class="text-xs text-gray-500 mt-1">Formats acceptés: JPG, PNG, GIF (max 2MB)</p>
                        </div>
                    </div>
                </div>
                
                <!-- Statut -->
                <div class="mt-6">
                    <label class="flex items-center">
                        <input type="checkbox" id="is_active" name="is_active" value="1" checked
                               class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-700">Candidat actif</span>
                    </label>
                </div>
                
                <!-- Boutons -->
                <div class="flex justify-end space-x-3 mt-8">
                    <button type="button" onclick="closeCandidateModal()"
                            class="px-6 py-3 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition-colors duration-200">
                        Annuler
                    </button>
                    <button type="submit"
                            class="px-6 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition-colors duration-200">
                        <i class="fas fa-save mr-2"></i>Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal pour voir les détails d'un candidat -->
<div id="viewCandidateModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 backdrop-blur-sm">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-3xl shadow-2xl max-w-3xl w-full max-h-[90vh] overflow-y-auto transform transition-all duration-300 scale-95 opacity-0" id="viewModalContent">
            <!-- En-tête du modal -->
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-8 py-6 rounded-t-3xl">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-white bg-opacity-20 rounded-2xl flex items-center justify-center mr-4">
                            <i class="fas fa-user text-white text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-white">Détails du candidat</h3>
                            <p class="text-blue-100 text-sm">Informations complètes</p>
                        </div>
                    </div>
                    <button onclick="closeViewCandidateModal()" 
                            class="w-10 h-10 bg-white bg-opacity-20 hover:bg-opacity-30 rounded-xl flex items-center justify-center text-white transition-all duration-200 hover:scale-110">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>
            </div>
            
            <!-- Contenu du modal -->
            <div id="candidateDetails" class="p-8">
                <!-- Les détails seront chargés ici -->
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
// Variables globales
let candidates = @json($candidates->items());

// Ouvrir le modal pour ajouter un candidat
function openCandidateModal() {
    document.getElementById('candidateModalTitle').textContent = 'Nouveau candidat';
    document.getElementById('candidateForm').reset();
    document.getElementById('candidateId').value = '';
    document.getElementById('photoPreview').src = '/images/default-avatar.svg';
    
    // Animation d'ouverture
    const modal = document.getElementById('candidateModal');
    const content = document.getElementById('candidateModalContent');
    
    modal.classList.remove('hidden');
    
    setTimeout(() => {
        content.classList.remove('scale-95', 'opacity-0');
        content.classList.add('scale-100', 'opacity-100');
    }, 10);
}

// Ouvrir le modal pour modifier un candidat
function editCandidate(candidateId) {
    const candidate = candidates.find(c => c.id === candidateId);
    if (!candidate) return;
    
    document.getElementById('candidateModalTitle').textContent = 'Modifier le candidat';
    document.getElementById('candidateId').value = candidate.id;
    document.getElementById('first_name').value = candidate.first_name || '';
    document.getElementById('last_name').value = candidate.last_name || '';
    document.getElementById('nickname').value = candidate.nickname || '';
    document.getElementById('gender').value = candidate.gender || '';
    document.getElementById('birth_date').value = candidate.birth_date || '';
    document.getElementById('political_party').value = candidate.political_party || '';
    document.getElementById('phone').value = candidate.phone || '';
    document.getElementById('email').value = candidate.email || '';
    document.getElementById('address').value = candidate.address || '';
    document.getElementById('biography').value = candidate.biography || '';
    document.getElementById('is_active').checked = candidate.is_active;
    
    // Afficher la photo existante si disponible
    if (candidate.photo) {
        document.getElementById('photoPreview').src = '/storage/candidates/' + candidate.photo;
    } else {
        document.getElementById('photoPreview').src = '/images/default-avatar.svg';
    }
    
    // Animation d'ouverture
    const modal = document.getElementById('candidateModal');
    const content = document.getElementById('candidateModalContent');
    
    modal.classList.remove('hidden');
    
    setTimeout(() => {
        content.classList.remove('scale-95', 'opacity-0');
        content.classList.add('scale-100', 'opacity-100');
    }, 10);
}

// Fermer le modal
function closeCandidateModal() {
    const modal = document.getElementById('candidateModal');
    const content = document.getElementById('candidateModalContent');
    
    // Animation de fermeture
    content.classList.remove('scale-100', 'opacity-100');
    content.classList.add('scale-95', 'opacity-0');
    
    setTimeout(() => {
        modal.classList.add('hidden');
    }, 300);
}

// Prévisualiser la photo
function previewPhoto(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('photoPreview').src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// Voir les détails d'un candidat
function viewCandidate(candidateId) {
    const candidate = candidates.find(c => c.id === candidateId);
    if (!candidate) return;
    
    const detailsHtml = `
        <div class="space-y-8">
            <!-- En-tête du candidat -->
            <div class="text-center">
                <div class="relative inline-block">
                    ${candidate.photo ? 
                        `<img src="/storage/candidates/${candidate.photo}" alt="${candidate.first_name} ${candidate.last_name}" class="w-24 h-24 rounded-full object-cover border-4 border-white shadow-xl mx-auto">` :
                        `<div class="w-24 h-24 bg-gradient-to-br from-blue-500 via-purple-500 to-indigo-600 rounded-full flex items-center justify-center mx-auto border-4 border-white shadow-xl">
                            <span class="text-white font-bold text-2xl">
                                ${candidate.first_name.charAt(0).toUpperCase()}${candidate.last_name.charAt(0).toUpperCase()}
                            </span>
                        </div>`
                    }
                    ${candidate.is_active ? 
                        `<div class="absolute -bottom-2 -right-2 w-6 h-6 bg-green-400 border-3 border-white rounded-full flex items-center justify-center">
                            <i class="fas fa-check text-white text-xs"></i>
                        </div>` : ''
                    }
                </div>
                <h4 class="text-2xl font-bold text-gray-900 mt-4">
                    ${candidate.first_name} ${candidate.last_name}
                    ${candidate.nickname ? `<span class="text-gray-500 font-normal">(${candidate.nickname})</span>` : ''}
                </h4>
                <div class="flex items-center justify-center mt-2">
                    <div class="w-8 h-8 bg-gradient-to-r from-red-500 to-pink-500 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-flag text-white text-xs"></i>
                    </div>
                    <span class="text-lg font-medium text-gray-700">${candidate.political_party || 'Indépendant'}</span>
                </div>
            </div>
            
            <!-- Informations principales -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Informations personnelles -->
                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl p-6">
                    <h5 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-user text-blue-600 mr-3"></i>
                        Informations personnelles
                    </h5>
                    <div class="space-y-3">
                        <div class="flex items-center">
                            <i class="fas fa-${candidate.gender === 'male' ? 'mars' : 'venus'} text-blue-500 w-5"></i>
                            <span class="ml-3 text-gray-700"><strong>Genre:</strong> ${candidate.gender === 'male' ? 'Homme' : 'Femme'}</span>
                        </div>
                        ${candidate.birth_date ? `
                        <div class="flex items-center">
                            <i class="fas fa-birthday-cake text-blue-500 w-5"></i>
                            <span class="ml-3 text-gray-700"><strong>Âge:</strong> ${new Date().getFullYear() - new Date(candidate.birth_date).getFullYear()} ans</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-calendar text-blue-500 w-5"></i>
                            <span class="ml-3 text-gray-700"><strong>Né le:</strong> ${new Date(candidate.birth_date).toLocaleDateString('fr-FR')}</span>
                        </div>
                        ` : ''}
                    </div>
                </div>
                
                <!-- Contact -->
                <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-2xl p-6">
                    <h5 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-address-book text-green-600 mr-3"></i>
                        Contact
                    </h5>
                    <div class="space-y-3">
                        ${candidate.phone ? `
                        <div class="flex items-center">
                            <i class="fas fa-phone text-green-500 w-5"></i>
                            <span class="ml-3 text-gray-700"><strong>Téléphone:</strong> ${candidate.phone}</span>
                        </div>
                        ` : ''}
                        ${candidate.email ? `
                        <div class="flex items-center">
                            <i class="fas fa-envelope text-green-500 w-5"></i>
                            <span class="ml-3 text-gray-700"><strong>Email:</strong> ${candidate.email}</span>
                        </div>
                        ` : ''}
                        ${!candidate.phone && !candidate.email ? 
                            `<div class="text-gray-500 italic text-center py-4">Aucune information de contact</div>` : ''
                        }
                    </div>
                </div>
            </div>
            
            <!-- Adresse -->
            ${candidate.address ? `
            <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-2xl p-6">
                <h5 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-map-marker-alt text-purple-600 mr-3"></i>
                    Adresse
                </h5>
                <p class="text-gray-700 leading-relaxed">${candidate.address}</p>
            </div>
            ` : ''}
            
            <!-- Biographie -->
            ${candidate.biography ? `
            <div class="bg-gradient-to-br from-orange-50 to-yellow-50 rounded-2xl p-6">
                <h5 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-book text-orange-600 mr-3"></i>
                    Biographie
                </h5>
                <p class="text-gray-700 leading-relaxed">${candidate.biography}</p>
            </div>
            ` : ''}
            
            <!-- Statut -->
            <div class="bg-gradient-to-br from-gray-50 to-slate-50 rounded-2xl p-6">
                <h5 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-info-circle text-gray-600 mr-3"></i>
                    Statut du candidat
                </h5>
                <div class="flex items-center justify-center">
                    <span class="inline-flex items-center px-6 py-3 rounded-full text-lg font-semibold
                        ${candidate.is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}">
                        <div class="w-3 h-3 rounded-full mr-3 ${candidate.is_active ? 'bg-green-400' : 'bg-red-400'}"></div>
                        ${candidate.is_active ? 'Candidat Actif' : 'Candidat Inactif'}
                    </span>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById('candidateDetails').innerHTML = detailsHtml;
    
    // Animation d'ouverture du modal
    const modal = document.getElementById('viewCandidateModal');
    const content = document.getElementById('viewModalContent');
    
    modal.classList.remove('hidden');
    
    // Délai pour l'animation
    setTimeout(() => {
        content.classList.remove('scale-95', 'opacity-0');
        content.classList.add('scale-100', 'opacity-100');
    }, 10);
}

// Fermer le modal de détails
function closeViewCandidateModal() {
    const modal = document.getElementById('viewCandidateModal');
    const content = document.getElementById('viewModalContent');
    
    // Animation de fermeture
    content.classList.remove('scale-100', 'opacity-100');
    content.classList.add('scale-95', 'opacity-0');
    
    setTimeout(() => {
        modal.classList.add('hidden');
    }, 300);
}

// Supprimer un candidat
function deleteCandidate(candidateId) {
    if (!confirm('Êtes-vous sûr de vouloir supprimer ce candidat ? Cette action est irréversible.')) return;
    
    fetch(`/api/candidates/${candidateId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('success', data.message);
            setTimeout(() => location.reload(), 1000);
        } else {
            showNotification('error', data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('error', 'Une erreur est survenue lors de la suppression');
    });
}

// Gestion du formulaire
document.getElementById('candidateForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Validation côté client
    if (!validateForm()) {
        return;
    }
    
    const formData = new FormData(this);
    const candidateId = formData.get('candidate_id');
    const url = candidateId ? `/api/candidates/${candidateId}` : '/api/candidates';
    
    // Toujours utiliser POST pour permettre l'envoi de fichiers via FormData
    // Pour les updates, on utilise le method spoofing Laravel avec _method=PUT
    if (candidateId) {
        formData.append('_method', 'PUT');
    }
    
    // Afficher un indicateur de chargement
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Enregistrement...';
    submitBtn.disabled = true;
    
    // Ajouter le token CSRF
    formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
    
    fetch(url, {
        method: 'POST', // Toujours POST pour permettre l'envoi de fichiers
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Afficher un message de succès
            showNotification('success', data.message);
            closeCandidateModal();
            setTimeout(() => location.reload(), 1000);
        } else {
            showNotification('error', data.message);
            if (data.errors) {
                displayValidationErrors(data.errors);
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('error', 'Une erreur est survenue lors de l\'enregistrement');
    })
    .finally(() => {
        // Restaurer le bouton
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
});

// Fonction de validation côté client
function validateForm() {
    const firstName = document.getElementById('first_name').value.trim();
    const lastName = document.getElementById('last_name').value.trim();
    const gender = document.getElementById('gender').value;
    const email = document.getElementById('email').value.trim();
    
    // Réinitialiser les erreurs
    clearValidationErrors();
    
    let isValid = true;
    
    if (!firstName) {
        showFieldError('first_name', 'Le prénom est requis');
        isValid = false;
    }
    
    if (!lastName) {
        showFieldError('last_name', 'Le nom est requis');
        isValid = false;
    }
    
    if (!gender) {
        showFieldError('gender', 'Le genre est requis');
        isValid = false;
    }
    
    if (email && !isValidEmail(email)) {
        showFieldError('email', 'Format d\'email invalide');
        isValid = false;
    }
    
    return isValid;
}

// Fonction pour valider l'email
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

// Fonction pour afficher une erreur sur un champ
function showFieldError(fieldId, message) {
    const field = document.getElementById(fieldId);
    const errorDiv = document.createElement('div');
    errorDiv.className = 'text-red-500 text-sm mt-1';
    errorDiv.textContent = message;
    errorDiv.id = fieldId + '_error';
    
    field.classList.add('border-red-500');
    field.parentNode.appendChild(errorDiv);
}

// Fonction pour effacer les erreurs de validation
function clearValidationErrors() {
    // Supprimer tous les messages d'erreur existants
    document.querySelectorAll('[id$="_error"]').forEach(error => error.remove());
    
    // Supprimer les classes d'erreur des champs
    document.querySelectorAll('.border-red-500').forEach(field => {
        field.classList.remove('border-red-500');
    });
}

// Fonction pour afficher les erreurs de validation du serveur
function displayValidationErrors(errors) {
    clearValidationErrors();
    
    Object.keys(errors).forEach(field => {
        const fieldElement = document.getElementById(field);
        if (fieldElement) {
            showFieldError(field, errors[field][0]);
        }
    });
}

// Fonction pour afficher des notifications
function showNotification(type, message) {
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 z-50 px-6 py-4 rounded-xl shadow-lg transition-all duration-300 ${
        type === 'success' ? 'bg-green-500 text-white' : 'bg-red-500 text-white'
    }`;
    
    notification.innerHTML = `
        <div class="flex items-center">
            <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} mr-3"></i>
            <span>${message}</span>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    // Supprimer la notification après 5 secondes
    setTimeout(() => {
        notification.remove();
    }, 5000);
}

// Fermer les modals en cliquant à l'extérieur
document.getElementById('candidateModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeCandidateModal();
    }
});

document.getElementById('viewCandidateModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeViewCandidateModal();
    }
});
</script>
@endpush
