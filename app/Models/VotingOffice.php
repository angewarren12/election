<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VotingOffice extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'voting_place_id',
        'max_voters',
        'registered_voters',
        'description',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the voting place that owns the voting office.
     */
    public function votingPlace()
    {
        return $this->belongsTo(VotingPlace::class);
    }

    /**
     * Get the candidates for this voting office.
     */
    public function candidates()
    {
        return $this->hasMany(Candidate::class);
    }

    /**
     * Get the voting results for this voting office.
     */
    public function votingResults()
    {
        return $this->hasMany(VotingResult::class);
    }

    /**
     * Get the voter registrations for this voting office.
     */
    public function voterRegistrations()
    {
        return $this->hasMany(VoterRegistration::class);
    }
}
