<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
        'is_active',
        'last_login_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    /**
     * Get the roles assigned to this user (via geographic assignments)
     */
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'user_geographic_assignments', 'user_id', 'role_id')
                    ->withPivot(['election_id', 'is_active', 'assigned_at', 'assigned_by'])
                    ->withTimestamps();
    }

    /**
     * Get the geographic assignments for this user
     */
    public function geographicAssignments()
    {
        return $this->hasMany(UserGeographicAssignment::class);
    }

    // Méthode userRoles() supprimée - utilise maintenant geographicAssignments()

    /**
     * Check if user has a specific role (for a specific election if provided)
     */
    public function hasRole($role, $electionId = null)
    {
        $query = $this->geographicAssignments()
                     ->where('is_active', true)
                     ->whereHas('role', function($q) use ($role) {
                         $q->where('name', $role);
                     });
        
        if ($electionId) {
            $query->where('election_id', $electionId);
        }
        
        return $query->exists();
    }

    /**
     * Check if user has any of the given roles
     */
    public function hasAnyRole($roles, $electionId = null)
    {
        $query = $this->geographicAssignments()
                     ->where('is_active', true)
                     ->whereHas('role', function($q) use ($roles) {
                         $q->whereIn('name', $roles);
                     });
        
        if ($electionId) {
            $query->where('election_id', $electionId);
        }
        
        return $query->exists();
    }

    /**
     * Check if user is admin
     */
    public function isAdmin()
    {
        return $this->geographicAssignments()
                   ->where('is_active', true)
                   ->whereHas('role', function($query) {
                       $query->where('name', 'admin');
                   })
                   ->exists();
    }

    /**
     * Get user's primary role for an election
     */
    public function getPrimaryRole($electionId = null)
    {
        $query = $this->geographicAssignments()
                     ->where('is_active', true)
                     ->with(['role']);
        
        if ($electionId) {
            $query->where('election_id', $electionId);
        }
        
        $assignment = $query->first();
        if ($assignment && $assignment->role) {
            return $assignment->role->name;
        }
        return null;
    }

    /**
     * Get all active roles for an election
     */
    public function getActiveRoles($electionId = null)
    {
        $query = $this->geographicAssignments()
                     ->where('is_active', true)
                     ->with('role');
        
        if ($electionId) {
            $query->where('election_id', $electionId);
        }
        
        return $query->get()->pluck('role');
    }

    /**
     * Get assigned elections for this user
     */
    public function getAssignedElections()
    {
        return Election::whereHas('userGeographicAssignments', function($query) {
            $query->where('user_id', $this->id)->where('is_active', true);
        })->get();
    }

    /**
     * Get assigned regions for an election
     */
    public function getAssignedRegions($electionId)
    {
        return $this->geographicAssignments()
            ->where('election_id', $electionId)
            ->where('is_active', true)
            ->whereNotNull('region_id')
            ->with('region')
            ->get()
            ->pluck('region');
    }

    /**
     * Get assigned departments for an election
     */
    public function getAssignedDepartments($electionId)
    {
        return $this->geographicAssignments()
            ->where('election_id', $electionId)
            ->where('is_active', true)
            ->whereNotNull('department_id')
            ->with('department')
            ->get()
            ->pluck('department');
    }

    /**
     * Get assigned communes for an election
     */
    public function getAssignedCommunes($electionId)
    {
        return $this->geographicAssignments()
            ->where('election_id', $electionId)
            ->where('is_active', true)
            ->whereNotNull('commune_id')
            ->with('commune')
            ->get()
            ->pluck('commune');
    }

    /**
     * Get assigned sous-prefectures for an election
     */
    public function getAssignedSousPrefectures($electionId)
    {
        return $this->geographicAssignments()
            ->where('election_id', $electionId)
            ->where('is_active', true)
            ->whereNotNull('sous_prefecture_id')
            ->with('sousPrefecture')
            ->get()
            ->pluck('sousPrefecture');
    }

    /**
     * Get all assigned sous-prefectures across all elections
     */
    public function getAllAssignedSousPrefectures()
    {
        return $this->geographicAssignments()
            ->where('is_active', true)
            ->whereNotNull('sous_prefecture_id')
            ->with('sousPrefecture')
            ->get()
            ->pluck('sousPrefecture')
            ->unique('id');
    }

    /**
     * Get assigned voting places for an election
     */
    public function getAssignedVotingPlaces($electionId)
    {
        $primaryRole = $this->getPrimaryRole($electionId);
        
        // Admin : accès à tous les lieux de vote
        if ($primaryRole === 'admin') {
            return VotingPlace::where('election_id', $electionId)
                ->where('is_active', true)
                ->get();
        }
        
        if ($primaryRole === 'voting_place_supervisor') {
            // Superviseur de lieu de vote : lieux directement assignés
            return $this->geographicAssignments()
                ->where('election_id', $electionId)
                ->where('is_active', true)
                ->whereNotNull('voting_place_id')
                ->with('votingPlace')
                ->get()
                ->pluck('votingPlace');
        } elseif ($primaryRole === 'voting_office_supervisor') {
            // Superviseur de bureau de vote : lieux des bureaux assignés
            $assignedVotingOffices = $this->geographicAssignments()
                ->where('election_id', $electionId)
                ->where('is_active', true)
                ->whereNotNull('voting_office_id')
                ->with('votingOffice.votingPlace')
                ->get()
                ->pluck('votingOffice.votingPlace')
                ->filter()
                ->unique('id');
            
            return $assignedVotingOffices;
        } elseif ($primaryRole === 'commune_supervisor') {
            // Superviseur communal : tous les lieux de vote de la commune assignée
            $communeIds = $this->geographicAssignments()
                ->where('election_id', $electionId)
                ->where('is_active', true)
                ->whereNotNull('commune_id')
                ->pluck('commune_id');
            
            return VotingPlace::where('election_id', $electionId)
                ->whereIn('commune_id', $communeIds)
                ->get();
        } elseif ($primaryRole === 'department_supervisor') {
            // Superviseur départemental : tous les lieux de vote du département
            $departmentIds = $this->geographicAssignments()
                ->where('election_id', $electionId)
                ->where('is_active', true)
                ->whereNotNull('department_id')
                ->pluck('department_id');
            
            $communeIds = Commune::whereIn('sous_prefecture_id', function($query) use ($departmentIds) {
                $query->select('id')->from('sous_prefectures')->whereIn('department_id', $departmentIds);
            })->pluck('id');
            
            return VotingPlace::where('election_id', $electionId)
                ->whereIn('commune_id', $communeIds)
                ->get();
        } elseif ($primaryRole === 'region_supervisor') {
            // Superviseur régional : tous les lieux de vote de la région
            $regionIds = $this->geographicAssignments()
                ->where('election_id', $electionId)
                ->where('is_active', true)
                ->whereNotNull('region_id')
                ->pluck('region_id');
            
            $communeIds = Commune::whereIn('sous_prefecture_id', function($query) use ($regionIds) {
                $query->select('id')->from('sous_prefectures')
                    ->whereIn('department_id', function($subQuery) use ($regionIds) {
                        $subQuery->select('id')->from('departments')->whereIn('region_id', $regionIds);
                    });
            })->pluck('id');
            
            return VotingPlace::where('election_id', $electionId)
                ->whereIn('commune_id', $communeIds)
                ->get();
        }
        
        return collect();
    }

    /**
     * Get assigned voting offices for an election
     */
    public function getAssignedVotingOffices($electionId)
    {
        $primaryRole = $this->getPrimaryRole($electionId);
        
        // Admin : accès à tous les bureaux de vote
        if ($primaryRole === 'admin') {
            $votingPlaceIds = VotingPlace::where('election_id', $electionId)
                ->where('is_active', true)
                ->pluck('id');
            
            return VotingOffice::whereIn('voting_place_id', $votingPlaceIds)
                ->with('votingPlace')
                ->get();
        }
        
        if ($primaryRole === 'voting_place_supervisor') {
            // Pour les superviseurs de lieu de vote : récupérer TOUS les bureaux de vote
            // dans les lieux de vote qui leur sont assignés
            $assignedVotingPlaces = $this->geographicAssignments()
                ->where('election_id', $electionId)
                ->where('is_active', true)
                ->whereNotNull('voting_place_id')
                ->pluck('voting_place_id');
            
            return VotingOffice::whereIn('voting_place_id', $assignedVotingPlaces)
                ->with('votingPlace')
                ->get();
        } elseif ($primaryRole === 'voting_office_supervisor') {
            // Superviseur de bureau de vote : bureaux directement assignés
            return $this->geographicAssignments()
                ->where('election_id', $electionId)
                ->where('is_active', true)
                ->whereNotNull('voting_office_id')
                ->with('votingOffice.votingPlace')
                ->get()
                ->pluck('votingOffice');
        } elseif ($primaryRole === 'commune_supervisor') {
            // Superviseur communal : TOUS les bureaux de vote de la commune
            $communeIds = $this->geographicAssignments()
                ->where('election_id', $electionId)
                ->where('is_active', true)
                ->whereNotNull('commune_id')
                ->pluck('commune_id');
            
            $votingPlaceIds = VotingPlace::where('election_id', $electionId)
                ->whereIn('commune_id', $communeIds)
                ->pluck('id');
            
            return VotingOffice::whereIn('voting_place_id', $votingPlaceIds)
                ->with('votingPlace')
                ->get();
        } elseif ($primaryRole === 'department_supervisor') {
            // Superviseur départemental : TOUS les bureaux du département
            $departmentIds = $this->geographicAssignments()
                ->where('election_id', $electionId)
                ->where('is_active', true)
                ->whereNotNull('department_id')
                ->pluck('department_id');
            
            $communeIds = Commune::whereIn('sous_prefecture_id', function($query) use ($departmentIds) {
                $query->select('id')->from('sous_prefectures')->whereIn('department_id', $departmentIds);
            })->pluck('id');
            
            $votingPlaceIds = VotingPlace::where('election_id', $electionId)
                ->whereIn('commune_id', $communeIds)
                ->pluck('id');
            
            return VotingOffice::whereIn('voting_place_id', $votingPlaceIds)
                ->with('votingPlace')
                ->get();
        } elseif ($primaryRole === 'region_supervisor') {
            // Superviseur régional : TOUS les bureaux de la région
            $regionIds = $this->geographicAssignments()
                ->where('election_id', $electionId)
                ->where('is_active', true)
                ->whereNotNull('region_id')
                ->pluck('region_id');
            
            $communeIds = Commune::whereIn('sous_prefecture_id', function($query) use ($regionIds) {
                $query->select('id')->from('sous_prefectures')
                    ->whereIn('department_id', function($subQuery) use ($regionIds) {
                        $subQuery->select('id')->from('departments')->whereIn('region_id', $regionIds);
                    });
            })->pluck('id');
            
            $votingPlaceIds = VotingPlace::where('election_id', $electionId)
                ->whereIn('commune_id', $communeIds)
                ->pluck('id');
            
            return VotingOffice::whereIn('voting_place_id', $votingPlaceIds)
                ->with('votingPlace')
                ->get();
        } else {
            // Pour les autres rôles : bureaux spécifiquement assignés
            return $this->geographicAssignments()
                ->where('election_id', $electionId)
                ->where('is_active', true)
                ->whereNotNull('voting_office_id')
                ->with('votingOffice.votingPlace')
                ->get()
                ->pluck('votingOffice')
                ->filter(); // Enlever les nulls
        }
    }

    /**
     * Get user's scope based on role and hierarchy
     */
    public function getScope($electionId = null)
    {
        $primaryRole = $this->getPrimaryRole($electionId);
        
        if (!$primaryRole) {
            return 'none';
        }

        switch ($primaryRole->name) {
            case 'admin':
                return 'global';
            case 'region_supervisor':
                return 'region';
            case 'department_supervisor':
                return 'department';
            case 'commune_supervisor':
                return 'commune';
            case 'voting_place_supervisor':
                return 'voting_place';
            case 'voting_office_supervisor':
                return 'voting_office';
            default:
                return 'none';
        }
    }

    /**
     * Get user's voting results.
     */
    public function votingResults()
    {
        return $this->hasMany(VotingResult::class, 'created_by');
    }

    /**
     * Get the appropriate redirect URL for this user
     */
    public function getRedirectUrl($electionId = null)
    {
        // Admin reste sur le dashboard
        if ($this->isAdmin()) {
            return route('dashboard');
        }

        // Récupérer l'élection (celle fournie ou la première assignée)
        $election = null;
        if ($electionId) {
            $election = Election::find($electionId);
        } else {
            $assignedElections = $this->getAssignedElections();
            $election = $assignedElections->first();
        }

        if (!$election) {
            return route('dashboard');
        }

        $primaryRole = $this->getPrimaryRole($election->id);
        
        if (!$primaryRole) {
            return route('dashboard');
        }

        // Rediriger selon le rôle principal
        switch ($primaryRole->name) {
            case 'region_supervisor':
            case 'department_supervisor':
            case 'commune_supervisor':
                return route('elections.show', $election);
                
            case 'voting_place_supervisor':
                return route('elections.voting-places', $election);
                
            case 'voting_office_supervisor':
                return route('elections.voting-offices', $election);
                
            default:
                return route('dashboard');
        }
    }

    /**
     * Get user's assigned zone name for display
     */
    public function getAssignedZoneName($electionId = null)
    {
        $assignedElections = $this->getAssignedElections();
        $election = $electionId ? Election::find($electionId) : $assignedElections->first();
        
        if (!$election) {
            return 'Aucune zone assignée';
        }

        $primaryRole = $this->getPrimaryRole($election->id);
        
        if (!$primaryRole) {
            return 'Aucun rôle actif';
        }

        // Récupérer l'assignation géographique
        $geoAssignment = $this->geographicAssignments()
            ->where('election_id', $election->id)
            ->where('is_active', true)
            ->with(['region', 'department', 'sousPrefecture', 'commune', 'votingPlace', 'votingOffice'])
            ->first();

        if (!$geoAssignment) {
            return 'Zone non définie';
        }

        // Retourner le nom de la zone selon le rôle avec plus de précision
        switch ($primaryRole) {
            case 'region_supervisor':
                $regionName = $geoAssignment->region ? $geoAssignment->region->name : 'Région non définie';
                return "Région {$regionName}";
            case 'department_supervisor':
                $departmentName = $geoAssignment->department ? $geoAssignment->department->name : 'Département non défini';
                return "Département {$departmentName}";
            case 'sous_prefecture_supervisor':
                $sousPrefectureName = $geoAssignment->sousPrefecture ? $geoAssignment->sousPrefecture->name : 'Sous-préfecture non définie';
                return "Sous-préfecture {$sousPrefectureName}";
            case 'commune_supervisor':
                $communeName = $geoAssignment->commune ? $geoAssignment->commune->name : 'Commune non définie';
                return "Commune {$communeName}";
            case 'voting_place_supervisor':
                $votingPlaceName = $geoAssignment->votingPlace ? $geoAssignment->votingPlace->name : 'Lieu de vote non défini';
                return "Lieu de vote {$votingPlaceName}";
            case 'voting_office_supervisor':
                $votingOfficeName = $geoAssignment->votingOffice ? $geoAssignment->votingOffice->name : 'Bureau de vote non défini';
                return "Bureau de vote {$votingOfficeName}";
            default:
                return 'Zone non définie';
        }
    }

    /**
     * Relation avec les demandes de tendances créées
     */
    public function trendRequests()
    {
        return $this->hasMany(TrendRequest::class, 'requested_by');
    }

    /**
     * Relation avec les enregistrements de tendances
     */
    public function trendRecords()
    {
        return $this->hasMany(TrendRecord::class, 'recorded_by');
    }

    /**
     * Relation avec les notifications de tendances
     */
    public function trendNotifications()
    {
        return $this->hasMany(TrendNotification::class);
    }

    /**
     * Obtenir les notifications non lues
     */
    public function unreadTrendNotifications()
    {
        return $this->trendNotifications()->unread();
    }

    /**
     * Obtenir le nombre de notifications non lues
     */
    public function getUnreadTrendNotificationsCountAttribute(): int
    {
        return $this->unreadTrendNotifications()->count();
    }

    /**
     * Obtenir le niveau hiérarchique du rôle
     * 1 = region_supervisor (plus haut)
     * 6 = voting_office_supervisor (plus bas)
     */
    public function getHierarchyLevel($electionId = null): int
    {
        $primaryRole = $this->getPrimaryRole($electionId);
        
        $levels = [
            'region_supervisor' => 1,
            'department_supervisor' => 2,
            'sous_prefecture_supervisor' => 3,
            'commune_supervisor' => 4,
            'voting_place_supervisor' => 5,
            'voting_office_supervisor' => 6,
        ];

        return $levels[$primaryRole] ?? 99; // 99 pour admin ou autre
    }

    /**
     * Obtenir tous les bureaux de vote accessibles selon la hiérarchie
     */
    public function getAccessibleVotingOfficesByHierarchy($electionId = null)
    {
        $primaryRole = $this->getPrimaryRole($electionId);
        
        if (!$electionId) {
            // Si pas d'élection spécifiée, prendre toutes les élections assignées
            $votingOffices = collect();
            foreach ($this->getAssignedElections() as $election) {
                $votingOffices = $votingOffices->merge($this->getAccessibleVotingOfficesByHierarchy($election->id));
            }
            return $votingOffices->unique('id');
        }

        switch ($primaryRole) {
            case 'region_supervisor':
                // Tous les bureaux de la région
                $regions = $this->getAssignedRegions($electionId);
                return VotingOffice::whereHas('votingPlace', function($query) use ($electionId, $regions) {
                    $query->where('election_id', $electionId)
                        ->whereHas('commune.department', function($q) use ($regions) {
                            $q->whereIn('region_id', $regions->pluck('id'));
                        });
                })->with('votingPlace.commune.department.region')->get();

            case 'department_supervisor':
                // Tous les bureaux du département
                $departments = $this->getAssignedDepartments($electionId);
                return VotingOffice::whereHas('votingPlace', function($query) use ($electionId, $departments) {
                    $query->where('election_id', $electionId)
                        ->whereHas('commune', function($q) use ($departments) {
                            $q->whereIn('department_id', $departments->pluck('id'));
                        });
                })->with('votingPlace.commune.department')->get();

            case 'sous_prefecture_supervisor':
                // Tous les bureaux de la sous-préfecture
                $sousPrefectures = $this->getAssignedSousPrefectures($electionId);
                return VotingOffice::whereHas('votingPlace', function($query) use ($electionId, $sousPrefectures) {
                    $query->where('election_id', $electionId)
                        ->whereHas('sousPrefecture', function($q) use ($sousPrefectures) {
                            $q->whereIn('id', $sousPrefectures->pluck('id'));
                        });
                })->with('votingPlace.sousPrefecture.department')->get();

            case 'commune_supervisor':
                // Tous les bureaux de la commune
                $communes = $this->getAssignedCommunes($electionId);
                return VotingOffice::whereHas('votingPlace', function($query) use ($electionId, $communes) {
                    $query->where('election_id', $electionId)
                        ->whereIn('commune_id', $communes->pluck('id'));
                })->with('votingPlace.commune')->get();

            case 'voting_place_supervisor':
                // Tous les bureaux des lieux de vote assignés
                return $this->getAssignedVotingOffices($electionId);

            case 'voting_office_supervisor':
                // Uniquement les bureaux assignés
                return $this->getAssignedVotingOffices($electionId);

            default:
                return collect();
        }
    }

    /**
     * Obtenir les informations de zone pour un superviseur
     */
    public function getSupervisorZoneInfo($electionId = null)
    {
        $primaryRole = $this->getPrimaryRole($electionId);
        
        // Obtenir l'ID du rôle à partir du nom
        $role = Role::where('name', $primaryRole)->first();
        if (!$role) {
            return [
                'role' => $primaryRole,
                'zone_id' => null,
                'zone_type' => null,
                'hierarchy_level' => $this->getHierarchyLevel($electionId)
            ];
        }
        
        $geoAssignment = $this->geographicAssignments()
            ->where('election_id', $electionId)
            ->where('role_id', $role->id)
            ->where('is_active', true)
            ->first();

        if (!$geoAssignment) {
            return [
                'role' => $primaryRole,
                'zone_id' => null,
                'zone_type' => null,
                'hierarchy_level' => $this->getHierarchyLevel($electionId)
            ];
        }

        // Déterminer le type et l'ID de la zone
        $zoneInfo = [
            'role' => $primaryRole,
            'hierarchy_level' => $this->getHierarchyLevel($electionId)
        ];

        if ($geoAssignment->region_id) {
            $zoneInfo['zone_id'] = $geoAssignment->region_id;
            $zoneInfo['zone_type'] = 'region';
        } elseif ($geoAssignment->department_id) {
            $zoneInfo['zone_id'] = $geoAssignment->department_id;
            $zoneInfo['zone_type'] = 'department';
        } elseif ($geoAssignment->sous_prefecture_id) {
            $zoneInfo['zone_id'] = $geoAssignment->sous_prefecture_id;
            $zoneInfo['zone_type'] = 'sous_prefecture';
        } elseif ($geoAssignment->commune_id) {
            $zoneInfo['zone_id'] = $geoAssignment->commune_id;
            $zoneInfo['zone_type'] = 'commune';
        } elseif ($geoAssignment->voting_place_id) {
            $zoneInfo['zone_id'] = $geoAssignment->voting_place_id;
            $zoneInfo['zone_type'] = 'voting_place';
        } elseif ($geoAssignment->voting_office_id) {
            $zoneInfo['zone_id'] = $geoAssignment->voting_office_id;
            $zoneInfo['zone_type'] = 'voting_office';
        }

        return $zoneInfo;
    }

    /**
     * Get assigned elections for the user
     */
    public function assignedElections()
    {
        return $this->geographicAssignments()
                   ->where('is_active', true)
                   ->with('election')
                   ->get()
                   ->pluck('election')
                   ->unique('id');
    }

    /**
     * Get assigned voting places for the user
     */
    public function assignedVotingPlaces()
    {
        $assignments = $this->geographicAssignments()->where('is_active', true)->get();
        $votingPlaces = collect();

        foreach ($assignments as $assignment) {
            $election = $assignment->election;
            if ($election) {
                $places = $this->getAssignedVotingPlaces($election->id);
                // Ajouter l'élection à chaque lieu de vote pour les liens
                $places->each(function($place) use ($election) {
                    $place->election = $election;
                });
                $votingPlaces = $votingPlaces->merge($places);
            }
        }

        return $votingPlaces->unique('id');
    }

    /**
     * Get assigned voting offices for the user
     */
    public function assignedVotingOffices()
    {
        $assignments = $this->geographicAssignments()->where('is_active', true)->get();
        $votingOffices = collect();

        foreach ($assignments as $assignment) {
            $election = $assignment->election;
            if ($election) {
                $votingOffices = $votingOffices->merge($this->getAssignedVotingOffices($election->id));
            }
        }

        return $votingOffices->unique('id');
    }

    /**
     * Récupérer tous les départements assignés à l'utilisateur (toutes élections)
     */
    public function getAllAssignedDepartments()
    {
        $assignments = $this->geographicAssignments()->where('is_active', true)->get();
        $departments = collect();

        foreach ($assignments as $assignment) {
            $election = $assignment->election;
            if ($election) {
                $departments = $departments->merge($this->getAssignedDepartments($election->id));
            }
        }

        return $departments->unique('id');
    }

    /**
     * Récupérer toutes les communes assignées à l'utilisateur (toutes élections)
     */
    public function getAllAssignedCommunes()
    {
        $assignments = $this->geographicAssignments()->where('is_active', true)->get();
        $communes = collect();

        foreach ($assignments as $assignment) {
            $election = $assignment->election;
            if ($election) {
                $communes = $communes->merge($this->getAssignedCommunes($election->id));
            }
        }

        return $communes->unique('id');
    }

    /**
     * Get all communes assigned to sous-prefectures under this user's supervision
     */
    public function getCommunesUnderSousPrefectureSupervision()
    {
        $sousPrefectureIds = $this->getAllAssignedSousPrefectures()->pluck('id');
        
        if ($sousPrefectureIds->isEmpty()) {
            return collect();
        }
        
        return Commune::whereIn('sous_prefecture_id', $sousPrefectureIds)
            ->with(['sousPrefecture', 'department'])
            ->get();
    }

    /**
     * Get the names of assigned geographic areas for display
     */
    public function getAssignedAreaNames()
    {
        $assignments = $this->geographicAssignments()
            ->where('is_active', true)
            ->with(['region', 'department', 'sousPrefecture', 'commune', 'votingPlace', 'votingOffice'])
            ->get();

        $names = collect();

        foreach ($assignments as $assignment) {
            if ($assignment->region_id && $assignment->region) {
                $names->push($assignment->region->name);
            }
            if ($assignment->department_id && $assignment->department) {
                $names->push($assignment->department->name);
            }
            if ($assignment->sous_prefecture_id && $assignment->sousPrefecture) {
                $names->push($assignment->sousPrefecture->name);
            }
            if ($assignment->commune_id && $assignment->commune) {
                $names->push($assignment->commune->name);
            }
            if ($assignment->voting_place_id && $assignment->votingPlace) {
                $names->push($assignment->votingPlace->name);
            }
            if ($assignment->voting_office_id && $assignment->votingOffice) {
                $names->push($assignment->votingOffice->name);
            }
        }

        return $names->unique()->implode(', ');
    }

    /**
     * Get the primary assigned area name for display
     */
    public function getPrimaryAssignedAreaName()
    {
        $assignment = $this->geographicAssignments()
            ->where('is_active', true)
            ->with(['region', 'department', 'sousPrefecture', 'commune', 'votingPlace', 'votingOffice'])
            ->first();

        if (!$assignment) {
            return null;
        }

        // Priorité selon le niveau hiérarchique (du plus spécifique au plus général)
        if ($assignment->voting_office_id && $assignment->votingOffice) {
            return $assignment->votingOffice->name;
        }
        if ($assignment->voting_place_id && $assignment->votingPlace) {
            return $assignment->votingPlace->name;
        }
        if ($assignment->commune_id && $assignment->commune) {
            return $assignment->commune->name;
        }
        if ($assignment->sous_prefecture_id && $assignment->sousPrefecture) {
            return $assignment->sousPrefecture->name;
        }
        if ($assignment->department_id && $assignment->department) {
            return $assignment->department->name;
        }
        if ($assignment->region_id && $assignment->region) {
            return $assignment->region->name;
        }

        return null;
    }

    /**
     * Vérifier si l'utilisateur peut créer des lieux de vote
     */
    public function canCreateVotingPlaces($election = null)
    {
        // Seuls les admins peuvent créer des lieux de vote
        return $this->isAdmin();
    }

    /**
     * Vérifier si l'utilisateur peut créer des bureaux de vote
     */
    public function canCreateVotingOffices($election = null)
    {
        // Seuls les admins peuvent créer des bureaux de vote
        return $this->isAdmin();
    }

    /**
     * Vérifier si l'utilisateur peut créer des candidats
     */
    public function canCreateCandidates($election = null)
    {
        // Seuls les admins peuvent créer des candidats
        return $this->isAdmin();
    }

    /**
     * Vérifier si l'utilisateur peut modifier des lieux de vote
     */
    public function canEditVotingPlaces($election = null)
    {
        // Seuls les admins peuvent modifier des lieux de vote
        return $this->isAdmin();
    }

    /**
     * Vérifier si l'utilisateur peut modifier des bureaux de vote
     */
    public function canEditVotingOffices($election = null)
    {
        // Seuls les admins peuvent modifier des bureaux de vote
        return $this->isAdmin();
    }

    /**
     * Vérifier si l'utilisateur peut modifier des candidats
     */
    public function canEditCandidates($election = null)
    {
        // Seuls les admins peuvent modifier des candidats
        return $this->isAdmin();
    }

    /**
     * Vérifier si l'utilisateur peut supprimer des lieux de vote
     */
    public function canDeleteVotingPlaces($election = null)
    {
        // Seuls les admins peuvent supprimer des lieux de vote
        return $this->isAdmin();
    }

    /**
     * Vérifier si l'utilisateur peut supprimer des bureaux de vote
     */
    public function canDeleteVotingOffices($election = null)
    {
        // Seuls les admins peuvent supprimer des bureaux de vote
        return $this->isAdmin();
    }

    /**
     * Vérifier si l'utilisateur peut supprimer des candidats
     */
    public function canDeleteCandidates($election = null)
    {
        // Seuls les admins peuvent supprimer des candidats
        return $this->isAdmin();
    }

    /**
     * Vérifier si l'utilisateur peut modifier un enregistrement de tendance
     * Règle : Un niveau inférieur ne peut pas modifier si un niveau supérieur a enregistré
     */
    public function canModifyTrendRecord($trendRecord, $electionId = null): bool
    {
        $userLevel = $this->getHierarchyLevel($electionId);
        
        // Si c'est le premier enregistrement (pas de modification précédente)
        if (!$trendRecord->last_updated_at) {
            // Vérifier par rapport à l'enregistreur initial
            return $userLevel <= $trendRecord->hierarchy_level;
        }
        
        // Sinon vérifier par rapport au dernier modificateur
        return $userLevel <= $trendRecord->last_updater_hierarchy_level;
    }
}
