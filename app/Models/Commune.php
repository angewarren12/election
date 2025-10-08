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
        'department_id', // Maintenu pour compatibilité avec la base de données existante
        'sous_prefecture_id',
        'description',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the sous prefecture that owns the commune.
     * HIÉRARCHIE CORRECTE: Commune → Sous-préfecture → Département → Région
     */
    public function sousPrefecture()
    {
        return $this->belongsTo(SousPrefecture::class);
    }

    /**
     * Get the department that owns the commune (via sous-prefecture).
     * Note: Relation indirecte pour compatibilité.
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get the voting places for this commune.
     */
    public function votingPlaces()
    {
        return $this->hasMany(VotingPlace::class);
    }
}
