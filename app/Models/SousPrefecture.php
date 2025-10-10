<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SousPrefecture extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'department_id',
        'description',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the department that owns the sous prefecture.
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get the voting places for this sous prefecture through communes.
     * Note: Les communes n'appartiennent plus aux sous-prefectures
     */
    public function votingPlacesThroughCommunes()
    {
        // Cette méthode n'est plus valide car les communes appartiennent directement aux départements
        return $this->hasMany(VotingPlace::class)->whereNull('id');
    }

    /**
     * Get the voting places directly assigned to this sous prefecture.
     */
    public function votingPlaces()
    {
        return $this->hasMany(VotingPlace::class);
    }

    /**
     * Get all voting places for this sous prefecture (direct only).
     */
    public function allVotingPlaces()
    {
        return $this->votingPlaces;
    }
}
