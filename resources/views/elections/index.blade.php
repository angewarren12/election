@extends('layouts.dashboard-v2')

@section('title', 'Gestion des Élections - Election CI')
@section('page-title', 'Gestion des Élections')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Gestion des Élections</h1>
            <p class="mt-2 text-gray-600">Administration des élections et configuration des lieux de vote</p>
        </div>
        @if(auth()->user()->isAdmin())
        <div class="mt-4 sm:mt-0">
            <button onclick="openElectionCreateModal()" 
                    class="btn-primary text-white font-bold py-3 px-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300">
                <i class="fas fa-plus mr-2"></i>Nouvelle Élection
            </button>
        </div>
        @endif
    </div>

    <!-- Elections Grid -->
    @if($elections->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($elections as $election)
        <div class="metro-card rounded-2xl p-6 card-hover" x-data="{ showActions: false }">
            <!-- Election Header -->
            <div class="flex items-start justify-between mb-4">
                <div class="flex-1">
                    <h3 class="text-lg font-bold text-gray-900 mb-1">{{ $election->name }}</h3>
                    <p class="text-sm text-gray-600">{{ $election->electionType->name }}</p>
                </div>
                <div class="relative">
                    <button @click="showActions = !showActions" 
                            class="p-2 text-gray-400 hover:text-gray-600 rounded-lg hover:bg-gray-100 transition-colors duration-200">
                        <i class="fas fa-ellipsis-v"></i>
                    </button>
                    
                    <!-- Actions Dropdown -->
                    <div x-show="showActions" 
                         @click.away="showActions = false"
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="transform opacity-0 scale-95"
                         x-transition:enter-end="transform opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="transform opacity-100 scale-100"
                         x-transition:leave-end="transform opacity-0 scale-95"
                         class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg ring-1 ring-black ring-opacity-5 z-10">
                        <div class="py-1">
                            <a href="{{ route('elections.show', $election) }}" 
                               class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-eye mr-3 text-blue-500"></i>Voir détails
                            </a>
                            @if(auth()->user()->isAdmin())
                            <a href="{{ route('elections.edit', $election) }}" 
                               class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-edit mr-3 text-indigo-500"></i>Modifier
                            </a>
                            <button onclick="deleteElection({{ $election->id }})" 
                                    class="flex items-center w-full px-4 py-2 text-sm text-red-700 hover:bg-red-50">
                                <i class="fas fa-trash mr-3 text-red-500"></i>Supprimer
                            </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Election Info -->
            <div class="space-y-3 mb-4">
                <div class="flex items-center text-sm text-gray-600">
                    <i class="fas fa-calendar-alt mr-2 text-blue-500"></i>
                    <span>Du {{ $election->start_date->format('d/m/Y') }} au {{ $election->end_date->format('d/m/Y') }}</span>
                </div>
                
                <div class="flex items-center text-sm text-gray-600">
                    <i class="fas fa-users mr-2 text-green-500"></i>
                    <span>{{ $election->candidates->count() }} candidat(s)</span>
                </div>
                
                @if($election->description)
                <p class="text-sm text-gray-600 line-clamp-2">{{ $election->description }}</p>
                @endif
            </div>

            <!-- Status Badge -->
            <div class="flex items-center justify-between">
                @php
                    $statusConfig = [
                        'draft' => ['class' => 'bg-gray-100 text-gray-800', 'icon' => 'fas fa-edit'],
                        'active' => ['class' => 'bg-green-100 text-green-800', 'icon' => 'fas fa-play'],
                        'completed' => ['class' => 'bg-blue-100 text-blue-800', 'icon' => 'fas fa-check'],
                        'archived' => ['class' => 'bg-red-100 text-red-800', 'icon' => 'fas fa-archive']
                    ];
                    $config = $statusConfig[$election->status] ?? $statusConfig['draft'];
                @endphp
                
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $config['class'] }}">
                    <i class="{{ $config['icon'] }} mr-1"></i>
                    {{ ucfirst($election->status) }}
                </span>
                
                <a href="{{ route('elections.show', $election) }}" 
                   class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                    Voir plus <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $elections->links() }}
    </div>
    @else
    <!-- Empty State -->
    <div class="text-center py-12">
        <div class="mx-auto w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-6">
            <i class="fas fa-vote-yea text-4xl text-gray-400"></i>
        </div>
        <h3 class="text-xl font-semibold text-gray-900 mb-2">Aucune élection trouvée</h3>
        <p class="text-gray-600 mb-6">Commencez par créer votre première élection pour gérer le processus électoral</p>
        <button onclick="openElectionCreateModal()" 
                class="btn-primary text-white font-bold py-3 px-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300">
            <i class="fas fa-plus mr-2"></i>Créer une élection
        </button>
    </div>
    @endif
</div>

<!-- Confirmation Modal -->
@include('components.modals.confirmation-modal')

<!-- Election Create Modal -->
@include('components.modals.election-create-modal')

@push('scripts')
<script>
    function deleteElection(id) {
        showConfirmation({
            title: 'Supprimer l\'élection',
            message: 'Êtes-vous sûr de vouloir supprimer cette élection ? Cette action supprimera également tous les candidats et résultats associés.',
            confirmText: 'Supprimer',
            cancelText: 'Annuler',
            confirmClass: 'bg-red-600 hover:bg-red-700',
            onConfirm: function() {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route("elections.destroy", ":id") }}'.replace(':id', id);
                
                const methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                methodInput.value = 'DELETE';
                
                const tokenInput = document.createElement('input');
                tokenInput.type = 'hidden';
                tokenInput.name = '_token';
                tokenInput.value = '{{ csrf_token() }}';
                
                form.appendChild(methodInput);
                form.appendChild(tokenInput);
                document.body.appendChild(form);
                form.submit();
            }
        });
    }
</script>
@endpush
@endsection
