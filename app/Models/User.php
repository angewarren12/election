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
        'role',
        'region_id',
        'department_id',
        'commune_id',
        'sous_prefecture_id',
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
     * Get the region that owns the user.
     */
    public function region()
    {
        return $this->belongsTo(Region::class);
    }

    /**
     * Get the department that owns the user.
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get the commune that owns the user.
     */
    public function commune()
    {
        return $this->belongsTo(Commune::class);
    }

    /**
     * Get the sous prefecture that owns the user.
     */
    public function sousPrefecture()
    {
        return $this->belongsTo(SousPrefecture::class);
    }

    /**
     * Check if user has a specific role.
     */
    public function hasRole($role)
    {
        return $this->role === $role;
    }

    /**
     * Check if user has any of the given roles.
     */
    public function hasAnyRole($roles)
    {
        return in_array($this->role, $roles);
    }

    /**
     * Check if user is admin.
     */
    public function isAdmin()
    {
        return $this->hasRole('admin');
    }

    /**
     * Check if user is superviseur.
     */
    public function isSuperviseur()
    {
        return $this->hasRole('superviseur');
    }

    /**
     * Check if user is agent.
     */
    public function isAgent()
    {
        return $this->hasRole('agent');
    }

    /**
     * Check if user is observateur.
     */
    public function isObservateur()
    {
        return $this->hasRole('observateur');
    }

    /**
     * Get user's scope based on role and hierarchy.
     */
    public function getScope()
    {
        switch ($this->role) {
            case 'admin':
                return 'global';
            case 'superviseur':
                return $this->region ? 'region' : 'global';
            case 'agent':
                return $this->commune ? 'commune' : ($this->sous_prefecture ? 'sous_prefecture' : 'global');
            case 'observateur':
                return 'read_only';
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
}
