@props(['user' => auth()->user()])

@php
    $assignedElections = $user->getAssignedElections();
    $election = $assignedElections->first();
    $primaryRole = $election ? $user->getPrimaryRole($election->id) : null;
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mt-6">
    @if($user->isAdmin())
        <!-- Statistiques pour Admin -->
        <div class="metro-card group hover:scale-105 transition-all duration-300">
            <div class="flex items-center p-6">
                <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-vote-yea text-2xl text-blue-600"></i>
                </div>
                <div class="ml-4 flex-1">
                    <h3 class="text-2xl font-bold text-gray-900">{{ \App\Models\Election::count() }}</h3>
                    <p class="text-gray-600">Élections Actives</p>
                </div>
            </div>
        </div>

        <div class="metro-card group hover:scale-105 transition-all duration-300">
            <div class="flex items-center p-6">
                <div class="w-14 h-14 bg-green-100 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-users text-2xl text-green-600"></i>
                </div>
                <div class="ml-4 flex-1">
                    <h3 class="text-2xl font-bold text-gray-900">{{ \App\Models\User::where('is_active', true)->count() }}</h3>
                    <p class="text-gray-600">Utilisateurs Actifs</p>
                </div>
            </div>
        </div>

        <div class="metro-card group hover:scale-105 transition-all duration-300">
            <div class="flex items-center p-6">
                <div class="w-14 h-14 bg-purple-100 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-vote-yea text-2xl text-purple-600"></i>
                </div>
                <div class="ml-4 flex-1">
                    <h3 class="text-2xl font-bold text-gray-900">{{ \App\Models\VotingPlace::count() }}</h3>
                    <p class="text-gray-600">Lieux de Vote</p>
                </div>
            </div>
        </div>

        <div class="metro-card group hover:scale-105 transition-all duration-300">
            <div class="flex items-center p-6">
                <div class="w-14 h-14 bg-orange-100 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-landmark text-2xl text-orange-600"></i>
                </div>
                <div class="ml-4 flex-1">
                    <h3 class="text-2xl font-bold text-gray-900">{{ \App\Models\VotingOffice::count() }}</h3>
                    <p class="text-gray-600">Bureaux de Vote</p>
                </div>
            </div>
        </div>

    @elseif($primaryRole && $election)
        <!-- Statistiques selon le rôle -->
        @switch($primaryRole->name)
            @case('region_supervisor')
                @php
                    $assignedRegions = $user->getAssignedRegions($election->id);
                    $totalVotingPlaces = \App\Models\VotingPlace::where('election_id', $election->id)
                        ->whereIn('commune_id', function($query) use ($assignedRegions) {
                            $query->select('id')
                                ->from('communes')
                                ->whereIn('department_id', function($subQuery) use ($assignedRegions) {
                                    $subQuery->select('id')
                                        ->from('departments')
                                        ->whereIn('region_id', $assignedRegions->pluck('id'));
                                });
                        })->count();
                    $totalVotingOffices = \App\Models\VotingOffice::whereHas('votingPlace', function($query) use ($election, $assignedRegions) {
                        $query->where('election_id', $election->id)
                            ->whereIn('commune_id', function($subQuery) use ($assignedRegions) {
                                $subQuery->select('id')
                                    ->from('communes')
                                    ->whereIn('department_id', function($subSubQuery) use ($assignedRegions) {
                                        $subSubQuery->select('id')
                                            ->from('departments')
                                            ->whereIn('region_id', $assignedRegions->pluck('id'));
                                    });
                            });
                    })->count();
                @endphp
                
                <div class="metro-card group hover:scale-105 transition-all duration-300">
                    <div class="flex items-center p-6">
                        <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-globe-africa text-2xl text-blue-600"></i>
                        </div>
                        <div class="ml-4 flex-1">
                            <h3 class="text-2xl font-bold text-gray-900">{{ $assignedRegions->count() }}</h3>
                            <p class="text-gray-600">Régions Assignées</p>
                        </div>
                    </div>
                </div>

                <div class="metro-card group hover:scale-105 transition-all duration-300">
                    <div class="flex items-center p-6">
                        <div class="w-14 h-14 bg-green-100 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-vote-yea text-2xl text-green-600"></i>
                        </div>
                        <div class="ml-4 flex-1">
                            <h3 class="text-2xl font-bold text-gray-900">{{ $totalVotingPlaces }}</h3>
                            <p class="text-gray-600">Lieux de Vote</p>
                        </div>
                    </div>
                </div>

                <div class="metro-card group hover:scale-105 transition-all duration-300">
                    <div class="flex items-center p-6">
                        <div class="w-14 h-14 bg-purple-100 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-landmark text-2xl text-purple-600"></i>
                        </div>
                        <div class="ml-4 flex-1">
                            <h3 class="text-2xl font-bold text-gray-900">{{ $totalVotingOffices }}</h3>
                            <p class="text-gray-600">Bureaux de Vote</p>
                        </div>
                    </div>
                </div>

                <div class="metro-card group hover:scale-105 transition-all duration-300">
                    <div class="flex items-center p-6">
                        <div class="w-14 h-14 bg-orange-100 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-chart-line text-2xl text-orange-600"></i>
                        </div>
                        <div class="ml-4 flex-1">
                            <h3 class="text-2xl font-bold text-gray-900">{{ \App\Models\VotingResult::whereHas('votingOffice.votingPlace', function($query) use ($election, $assignedRegions) {
                                $query->where('election_id', $election->id)
                                    ->whereIn('commune_id', function($subQuery) use ($assignedRegions) {
                                        $subQuery->select('id')
                                            ->from('communes')
                                            ->whereIn('department_id', function($subSubQuery) use ($assignedRegions) {
                                                $subSubQuery->select('id')
                                                    ->from('departments')
                                                    ->whereIn('region_id', $assignedRegions->pluck('id'));
                                            });
                                    });
                            })->sum('total_voters') }}</h3>
                            <p class="text-gray-600">Votes Exprimés</p>
                        </div>
                    </div>
                </div>
                @break

            @case('department_supervisor')
                @php
                    $assignedDepartments = $user->getAssignedDepartments($election->id);
                    $totalVotingPlaces = \App\Models\VotingPlace::where('election_id', $election->id)
                        ->whereIn('commune_id', function($query) use ($assignedDepartments) {
                            $query->select('id')
                                ->from('communes')
                                ->whereIn('department_id', $assignedDepartments->pluck('id'));
                        })->count();
                    $totalVotingOffices = \App\Models\VotingOffice::whereHas('votingPlace', function($query) use ($election, $assignedDepartments) {
                        $query->where('election_id', $election->id)
                            ->whereIn('commune_id', function($subQuery) use ($assignedDepartments) {
                                $subQuery->select('id')
                                    ->from('communes')
                                    ->whereIn('department_id', $assignedDepartments->pluck('id'));
                            });
                    })->count();
                @endphp
                
                <div class="metro-card group hover:scale-105 transition-all duration-300">
                    <div class="flex items-center p-6">
                        <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-building text-2xl text-blue-600"></i>
                        </div>
                        <div class="ml-4 flex-1">
                            <h3 class="text-2xl font-bold text-gray-900">{{ $assignedDepartments->count() }}</h3>
                            <p class="text-gray-600">Départements Assignés</p>
                        </div>
                    </div>
                </div>

                <div class="metro-card group hover:scale-105 transition-all duration-300">
                    <div class="flex items-center p-6">
                        <div class="w-14 h-14 bg-green-100 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-vote-yea text-2xl text-green-600"></i>
                        </div>
                        <div class="ml-4 flex-1">
                            <h3 class="text-2xl font-bold text-gray-900">{{ $totalVotingPlaces }}</h3>
                            <p class="text-gray-600">Lieux de Vote</p>
                        </div>
                    </div>
                </div>

                <div class="metro-card group hover:scale-105 transition-all duration-300">
                    <div class="flex items-center p-6">
                        <div class="w-14 h-14 bg-purple-100 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-landmark text-2xl text-purple-600"></i>
                        </div>
                        <div class="ml-4 flex-1">
                            <h3 class="text-2xl font-bold text-gray-900">{{ $totalVotingOffices }}</h3>
                            <p class="text-gray-600">Bureaux de Vote</p>
                        </div>
                    </div>
                </div>

                <div class="metro-card group hover:scale-105 transition-all duration-300">
                    <div class="flex items-center p-6">
                        <div class="w-14 h-14 bg-orange-100 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-chart-line text-2xl text-orange-600"></i>
                        </div>
                        <div class="ml-4 flex-1">
                            <h3 class="text-2xl font-bold text-gray-900">{{ \App\Models\VotingResult::whereHas('votingOffice.votingPlace', function($query) use ($election, $assignedDepartments) {
                                $query->where('election_id', $election->id)
                                    ->whereIn('commune_id', function($subQuery) use ($assignedDepartments) {
                                        $subQuery->select('id')
                                            ->from('communes')
                                            ->whereIn('department_id', $assignedDepartments->pluck('id'));
                                    });
                            })->sum('total_voters') }}</h3>
                            <p class="text-gray-600">Votes Exprimés</p>
                        </div>
                    </div>
                </div>
                @break

            @case('commune_supervisor')
                @php
                    $assignedCommunes = $user->getAssignedCommunes($election->id);
                    $totalVotingPlaces = \App\Models\VotingPlace::where('election_id', $election->id)
                        ->whereIn('commune_id', $assignedCommunes->pluck('id'))->count();
                    $totalVotingOffices = \App\Models\VotingOffice::whereHas('votingPlace', function($query) use ($election, $assignedCommunes) {
                        $query->where('election_id', $election->id)
                            ->whereIn('commune_id', $assignedCommunes->pluck('id'));
                    })->count();
                @endphp
                
                <div class="metro-card group hover:scale-105 transition-all duration-300">
                    <div class="flex items-center p-6">
                        <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-city text-2xl text-blue-600"></i>
                        </div>
                        <div class="ml-4 flex-1">
                            <h3 class="text-2xl font-bold text-gray-900">{{ $assignedCommunes->count() }}</h3>
                            <p class="text-gray-600">Communes Assignées</p>
                        </div>
                    </div>
                </div>

                <div class="metro-card group hover:scale-105 transition-all duration-300">
                    <div class="flex items-center p-6">
                        <div class="w-14 h-14 bg-green-100 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-vote-yea text-2xl text-green-600"></i>
                        </div>
                        <div class="ml-4 flex-1">
                            <h3 class="text-2xl font-bold text-gray-900">{{ $totalVotingPlaces }}</h3>
                            <p class="text-gray-600">Lieux de Vote</p>
                        </div>
                    </div>
                </div>

                <div class="metro-card group hover:scale-105 transition-all duration-300">
                    <div class="flex items-center p-6">
                        <div class="w-14 h-14 bg-purple-100 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-landmark text-2xl text-purple-600"></i>
                        </div>
                        <div class="ml-4 flex-1">
                            <h3 class="text-2xl font-bold text-gray-900">{{ $totalVotingOffices }}</h3>
                            <p class="text-gray-600">Bureaux de Vote</p>
                        </div>
                    </div>
                </div>

                <div class="metro-card group hover:scale-105 transition-all duration-300">
                    <div class="flex items-center p-6">
                        <div class="w-14 h-14 bg-orange-100 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-chart-line text-2xl text-orange-600"></i>
                        </div>
                        <div class="ml-4 flex-1">
                            <h3 class="text-2xl font-bold text-gray-900">{{ \App\Models\VotingResult::whereHas('votingOffice.votingPlace', function($query) use ($election, $assignedCommunes) {
                                $query->where('election_id', $election->id)
                                    ->whereIn('commune_id', $assignedCommunes->pluck('id'));
                            })->sum('total_voters') }}</h3>
                            <p class="text-gray-600">Votes Exprimés</p>
                        </div>
                    </div>
                </div>
                @break

            @case('voting_place_supervisor')
                @php
                    $assignedVotingPlaces = $user->getAssignedVotingPlaces($election->id);
                    $totalVotingOffices = \App\Models\VotingOffice::whereIn('voting_place_id', $assignedVotingPlaces->pluck('id'))->count();
                @endphp
                
                <div class="metro-card group hover:scale-105 transition-all duration-300">
                    <div class="flex items-center p-6">
                        <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-vote-yea text-2xl text-blue-600"></i>
                        </div>
                        <div class="ml-4 flex-1">
                            <h3 class="text-2xl font-bold text-gray-900">{{ $assignedVotingPlaces->count() }}</h3>
                            <p class="text-gray-600">Lieux de Vote Assignés</p>
                        </div>
                    </div>
                </div>

                <div class="metro-card group hover:scale-105 transition-all duration-300">
                    <div class="flex items-center p-6">
                        <div class="w-14 h-14 bg-green-100 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-landmark text-2xl text-green-600"></i>
                        </div>
                        <div class="ml-4 flex-1">
                            <h3 class="text-2xl font-bold text-gray-900">{{ $totalVotingOffices }}</h3>
                            <p class="text-gray-600">Bureaux de Vote</p>
                        </div>
                    </div>
                </div>

                <div class="metro-card group hover:scale-105 transition-all duration-300">
                    <div class="flex items-center p-6">
                        <div class="w-14 h-14 bg-purple-100 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-chart-line text-2xl text-purple-600"></i>
                        </div>
                        <div class="ml-4 flex-1">
                            <h3 class="text-2xl font-bold text-gray-900">{{ \App\Models\VotingResult::whereHas('votingOffice', function($query) use ($assignedVotingPlaces) {
                                $query->whereIn('voting_place_id', $assignedVotingPlaces->pluck('id'));
                            })->sum('total_voters') }}</h3>
                            <p class="text-gray-600">Votes Exprimés</p>
                        </div>
                    </div>
                </div>

                <div class="metro-card group hover:scale-105 transition-all duration-300">
                    <div class="flex items-center p-6">
                        <div class="w-14 h-14 bg-orange-100 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-percentage text-2xl text-orange-600"></i>
                        </div>
                        <div class="ml-4 flex-1">
                            <h3 class="text-2xl font-bold text-gray-900">{{ number_format(\App\Models\VotingResult::whereHas('votingOffice', function($query) use ($assignedVotingPlaces) {
                                $query->whereIn('voting_place_id', $assignedVotingPlaces->pluck('id'));
                            })->get()->avg(function($result) {
                                return $result->total_registered_voters > 0 ? ($result->total_voters / $result->total_registered_voters) * 100 : 0;
                            }), 1) }}%</h3>
                            <p class="text-gray-600">Taux de Participation</p>
                        </div>
                    </div>
                </div>
                @break

            @case('voting_office_supervisor')
                @php
                    $assignedVotingOffices = $user->getAssignedVotingOffices($election->id);
                @endphp
                
                <div class="metro-card group hover:scale-105 transition-all duration-300">
                    <div class="flex items-center p-6">
                        <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-landmark text-2xl text-blue-600"></i>
                        </div>
                        <div class="ml-4 flex-1">
                            <h3 class="text-2xl font-bold text-gray-900">{{ $assignedVotingOffices->count() }}</h3>
                            <p class="text-gray-600">Bureaux de Vote Assignés</p>
                        </div>
                    </div>
                </div>

                <div class="metro-card group hover:scale-105 transition-all duration-300">
                    <div class="flex items-center p-6">
                        <div class="w-14 h-14 bg-green-100 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-chart-line text-2xl text-green-600"></i>
                        </div>
                        <div class="ml-4 flex-1">
                            <h3 class="text-2xl font-bold text-gray-900">{{ \App\Models\VotingResult::whereIn('voting_office_id', $assignedVotingOffices->pluck('id'))->sum('total_voters') }}</h3>
                            <p class="text-gray-600">Votes Exprimés</p>
                        </div>
                    </div>
                </div>

                <div class="metro-card group hover:scale-105 transition-all duration-300">
                    <div class="flex items-center p-6">
                        <div class="w-14 h-14 bg-purple-100 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-percentage text-2xl text-purple-600"></i>
                        </div>
                        <div class="ml-4 flex-1">
                            <h3 class="text-2xl font-bold text-gray-900">{{ number_format(\App\Models\VotingResult::whereIn('voting_office_id', $assignedVotingOffices->pluck('id'))->get()->avg(function($result) {
                                return $result->total_registered_voters > 0 ? ($result->total_voters / $result->total_registered_voters) * 100 : 0;
                            }), 1) }}%</h3>
                            <p class="text-gray-600">Taux de Participation</p>
                        </div>
                    </div>
                </div>

                <div class="metro-card group hover:scale-105 transition-all duration-300">
                    <div class="flex items-center p-6">
                        <div class="w-14 h-14 bg-orange-100 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-check-circle text-2xl text-orange-600"></i>
                        </div>
                        <div class="ml-4 flex-1">
                            <h3 class="text-2xl font-bold text-gray-900">{{ \App\Models\VotingResult::whereIn('voting_office_id', $assignedVotingOffices->pluck('id'))->sum('votes_received') }}</h3>
                            <p class="text-gray-600">Votes Valides</p>
                        </div>
                    </div>
                </div>
                @break
        @endswitch
    @else
        <!-- Statistiques par défaut -->
        <div class="metro-card group hover:scale-105 transition-all duration-300">
            <div class="flex items-center p-6">
                <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-info-circle text-2xl text-blue-600"></i>
                </div>
                <div class="ml-4 flex-1">
                    <h3 class="text-2xl font-bold text-gray-900">-</h3>
                    <p class="text-gray-600">Aucune assignation</p>
                </div>
            </div>
        </div>
    @endif
</div>











