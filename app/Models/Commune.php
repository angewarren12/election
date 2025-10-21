<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commune extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'department_id',
        'sous_prefecture_id',
        'description',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the department that owns the commune.
     * HIÉRARCHIE CORRECTE: Commune → Département → Région
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get the sous-prefecture that owns the commune.
     * HIÉRARCHIE ALTERNATIVE: Commune → Sous-Préfecture → Département → Région
     */
    public function sousPrefecture()
    {
        return $this->belongsTo(SousPrefecture::class);
    }

    /**
     * Get the region that owns the commune (via department).
     */
    public function region()
    {
        return $this->hasOneThrough(Region::class, Department::class, 'id', 'id', 'department_id', 'region_id');
    }

    /**
     * Get the voting places for this commune.
     */
    public function votingPlaces()
    {
        return $this->hasMany(VotingPlace::class);
    }
}
