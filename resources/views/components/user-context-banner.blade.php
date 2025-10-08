@php
    $user = auth()->user();
    $isAdmin = $user->isAdmin();
    $assignedElections = $user->getAssignedElections();
    $election = $assignedElections->first();
    $primaryRole = $election ? $user->getPrimaryRole($election->id) : null;
@endphp

<div class="bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-600 rounded-2xl p-8 text-white mb-8">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-3xl font-bold mb-2">Bienvenue, {{ $user->name }} !</h2>
            
            @if($isAdmin)
                <!-- Admin: Afficher le nom de l'élection -->
                <p class="text-blue-100 text-lg">Administrateur de la plateforme</p>
                @if($election)
                    <div class="mt-4">
                        <div class="inline-flex items-center px-4 py-2 bg-white bg-opacity-20 rounded-lg">
                            <i class="fas fa-vote-yea mr-2"></i>
                            <span class="text-sm font-medium">Élection: {{ $election->name }}</span>
                        </div>
                    </div>
                @endif
            @else
                <!-- Superviseurs: Afficher selon le rôle -->
                @php
                    $roleNames = [
                        'region_supervisor' => 'Superviseur de Région',
                        'department_supervisor' => 'Superviseur de Département',
                        'commune_supervisor' => 'Superviseur de Commune',
                        'voting_place_supervisor' => 'Superviseur de Lieu de Vote',
                        'voting_office_supervisor' => 'Superviseur de Bureau de Vote',
                    ];
                    $roleName = $roleNames[$primaryRole] ?? 'Utilisateur';
                @endphp
                <p class="text-blue-100 text-lg">{{ $roleName }}</p>
                
                @if($primaryRole && $election)
                    <div class="mt-4 space-y-2">
                        @switch($primaryRole)
                            @case('region_supervisor')
                                @php
                                    $regions = $user->getAssignedRegions($election->id);
                                @endphp
                                @foreach($regions as $region)
                                    <div class="inline-flex items-center px-4 py-2 bg-white bg-opacity-20 rounded-lg mr-2">
                                        <i class="fas fa-map-marked-alt mr-2"></i>
                                        <span class="text-sm">Région: {{ $region->name }}</span>
                                    </div>
                                @endforeach
                                @break

                            @case('department_supervisor')
                                @php
                                    $departments = $user->getAssignedDepartments($election->id);
                                @endphp
                                @foreach($departments as $department)
                                    <div class="inline-flex items-center px-4 py-2 bg-white bg-opacity-20 rounded-lg mr-2">
                                        <i class="fas fa-building mr-2"></i>
                                        <span class="text-sm">Département: {{ $department->name }}</span>
                                    </div>
                                @endforeach
                                @break

                            @case('commune_supervisor')
                                @php
                                    $communes = $user->getAssignedCommunes($election->id);
                                @endphp
                                @foreach($communes as $commune)
                                    <div class="inline-flex items-center px-4 py-2 bg-white bg-opacity-20 rounded-lg mr-2 mb-2">
                                        <i class="fas fa-city mr-2"></i>
                                        <div class="text-left">
                                            <div class="text-sm font-medium">Commune: {{ $commune->name }}</div>
                                            @if($commune->sousPrefecture)
                                                <div class="text-xs opacity-80">Sous-préfecture: {{ $commune->sousPrefecture->name }}</div>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                                @break

                            @case('voting_place_supervisor')
                                @php
                                    $votingPlaces = $user->getAssignedVotingPlaces($election->id);
                                @endphp
                                @foreach($votingPlaces as $place)
                                    <div class="inline-flex items-center px-4 py-2 bg-white bg-opacity-20 rounded-lg mr-2 mb-2">
                                        <i class="fas fa-home mr-2"></i>
                                        <div class="text-left">
                                            <div class="text-sm font-medium">Lieu: {{ $place->name }}</div>
                                            @if($place->commune)
                                                <div class="text-xs opacity-80">Commune: {{ $place->commune->name }}</div>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                                @break

                            @case('voting_office_supervisor')
                                @php
                                    $votingOffices = $user->getAssignedVotingOffices($election->id);
                                @endphp
                                @foreach($votingOffices as $office)
                                    <div class="inline-flex items-center px-4 py-2 bg-white bg-opacity-20 rounded-lg mr-2 mb-2">
                                        <i class="fas fa-door-open mr-2"></i>
                                        <div class="text-left">
                                            <div class="text-sm font-medium">Bureau: {{ $office->name }}</div>
                                            @if($office->votingPlace)
                                                <div class="text-xs opacity-80">Lieu: {{ $office->votingPlace->name }}</div>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                                @break

                            @default
                                <div class="inline-flex items-center px-4 py-2 bg-white bg-opacity-20 rounded-lg">
                                    <i class="fas fa-user mr-2"></i>
                                    <span class="text-sm">{{ $election->name }}</span>
                                </div>
                        @endswitch
                    </div>
                @endif
            @endif
        </div>
        <div class="hidden md:block">
            <div class="w-24 h-24 bg-white bg-opacity-20 rounded-2xl flex items-center justify-center">
                <i class="fas fa-vote-yea text-5xl text-white"></i>
            </div>
        </div>
    </div>
</div>
