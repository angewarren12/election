<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Candidate extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'nickname',
        'gender',
        'birth_date',
        'political_party',
        'phone',
        'email',
        'address',
        'biography',
        'photo',
        'election_id',
        'voting_office_id',
        'candidate_number',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the election that owns the candidate.
     */
    public function election()
    {
        return $this->belongsTo(Election::class);
    }

    /**
     * Get the voting office that owns the candidate.
     */
    public function votingOffice()
    {
        return $this->belongsTo(VotingOffice::class);
    }

    /**
     * Get the voting results for this candidate.
     */
    public function votingResults()
    {
        return $this->hasMany(VotingResult::class);
    }

    /**
     * Get the candidate's full name.
     */
    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }
}
