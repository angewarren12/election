<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Election extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'election_type_id',
        'start_date',
        'end_date',
        'description',
        'status',
        'is_active'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
    ];

    /**
     * Get the election type that owns the election.
     */
    public function electionType()
    {
        return $this->belongsTo(ElectionType::class);
    }

    /**
     * Get the candidates for this election.
     */
    public function candidates()
    {
        return $this->hasMany(Candidate::class);
    }

    /**
     * Get the voting places for this election.
     */
    public function votingPlaces()
    {
        return $this->hasMany(VotingPlace::class);
    }

    /**
     * Get the voting results for this election.
     */
    public function votingResults()
    {
        return $this->hasMany(VotingResult::class);
    }

    /**
     * Get the user geographic assignments for this election.
     */
    public function userGeographicAssignments()
    {
        return $this->hasMany(UserGeographicAssignment::class);
    }
}
