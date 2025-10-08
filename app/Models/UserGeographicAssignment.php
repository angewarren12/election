<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserGeographicAssignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'election_id',
        'role_id',
        'region_id',
        'department_id',
        'commune_id',
        'sous_prefecture_id',
        'voting_place_id',
        'voting_office_id',
        'is_active',
        'assigned_at',
        'assigned_by'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'assigned_at' => 'datetime'
    ];

    /**
     * Get the user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the election
     */
    public function election()
    {
        return $this->belongsTo(Election::class);
    }

    /**
     * Get the role
     */
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Get the region
     */
    public function region()
    {
        return $this->belongsTo(Region::class);
    }

    /**
     * Get the department
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get the commune
     */
    public function commune()
    {
        return $this->belongsTo(Commune::class);
    }

    /**
     * Get the sous-prefecture
     */
    public function sousPrefecture()
    {
        return $this->belongsTo(SousPrefecture::class);
    }

    /**
     * Get the voting place
     */
    public function votingPlace()
    {
        return $this->belongsTo(VotingPlace::class);
    }

    /**
     * Get the voting office
     */
    public function votingOffice()
    {
        return $this->belongsTo(VotingOffice::class);
    }

    /**
     * Get the user who assigned this
     */
    public function assignedBy()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    /**
     * Scope to get active assignments
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get assignments for a specific election
     */
    public function scopeForElection($query, $electionId)
    {
        return $query->where('election_id', $electionId);
    }

    /**
     * Scope to get assignments for a specific role
     */
    public function scopeForRole($query, $roleName)
    {
        return $query->whereHas('role', function($q) use ($roleName) {
            $q->where('name', $roleName);
        });
    }

    /**
     * Get the assigned geographic entity
     */
    public function getAssignedEntity()
    {
        if ($this->voting_office_id) {
            return $this->votingOffice;
        } elseif ($this->voting_place_id) {
            return $this->votingPlace;
        } elseif ($this->commune_id) {
            return $this->commune;
        } elseif ($this->sous_prefecture_id) {
            return $this->sousPrefecture;
        } elseif ($this->department_id) {
            return $this->department;
        } elseif ($this->region_id) {
            return $this->region;
        }

        return null;
    }

    /**
     * Get the name of the assigned entity
     */
    public function getAssignedEntityName()
    {
        $entity = $this->getAssignedEntity();
        return $entity ? $entity->name : 'Non assigné';
    }
}
