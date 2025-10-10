<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'display_name',
        'description',
        'level',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'level' => 'integer'
    ];

    /**
     * Get the users that have this role (via geographic assignments)
     */
    public function users()
    {
        return $this->belongsToMany(User::class, 'user_geographic_assignments', 'role_id', 'user_id')
                    ->withPivot(['election_id', 'is_active', 'assigned_at', 'assigned_by'])
                    ->withTimestamps();
    }

    /**
     * Get the geographic assignments for this role
     */
    public function geographicAssignments()
    {
        return $this->hasMany(UserGeographicAssignment::class);
    }

    /**
     * Scope to get active roles
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get roles by level
     */
    public function scopeByLevel($query, $level)
    {
        return $query->where('level', $level);
    }

    /**
     * Check if this role is admin
     */
    public function isAdmin()
    {
        return $this->name === 'admin';
    }

    /**
     * Check if this role is a geographic supervisor
     */
    public function isGeographicSupervisor()
    {
        return in_array($this->name, [
            'region_supervisor',
            'department_supervisor', 
            'commune_supervisor',
            'voting_place_supervisor',
            'voting_office_supervisor'
        ]);
    }

    /**
     * Get the geographic level of this role
     */
    public function getGeographicLevel()
    {
        $levels = [
            'admin' => 0,
            'region_supervisor' => 1,
            'department_supervisor' => 2,
            'commune_supervisor' => 3,
            'voting_place_supervisor' => 4,
            'voting_office_supervisor' => 5
        ];

        return $levels[$this->name] ?? 0;
    }
}
