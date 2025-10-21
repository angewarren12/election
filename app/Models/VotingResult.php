<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VotingResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'election_id',
        'voting_office_id',
        'candidate_id',
        'votes_received',
        'total_registered_voters',
        'total_voters',
        'total_valid_votes',
        'total_invalid_votes',
        'blank_votes',
        'pv_photo',
        'notes',
        'created_by'
    ];

    /**
     * Get the election that owns the voting result.
     */
    public function election()
    {
        return $this->belongsTo(Election::class);
    }

    /**
     * Get the voting office that owns the voting result.
     */
    public function votingOffice()
    {
        return $this->belongsTo(VotingOffice::class);
    }

    /**
     * Get the candidate that owns the voting result.
     */
    public function candidate()
    {
        return $this->belongsTo(Candidate::class);
    }

    /**
     * Get the user who created the voting result.
     */
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Calculate participation rate.
     */
    public function getParticipationRateAttribute()
    {
        if ($this->total_registered_voters == 0) return 0;
        return round(($this->total_voters / $this->total_registered_voters) * 100, 2);
    }

    /**
     * Calculate vote percentage for this candidate.
     */
    public function getVotePercentageAttribute()
    {
        if ($this->total_valid_votes == 0) return 0;
        return round(($this->votes_received / $this->total_valid_votes) * 100, 2);
    }
}
