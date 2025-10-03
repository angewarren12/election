<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VoterRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'voting_office_id',
        'total_registered',
        'male_voters',
        'female_voters',
        'total_voted',
        'male_voted',
        'female_voted'
    ];

    /**
     * Get the voting office that owns the voter registration.
     */
    public function votingOffice()
    {
        return $this->belongsTo(VotingOffice::class);
    }

    /**
     * Calculate participation rate.
     */
    public function getParticipationRateAttribute()
    {
        if ($this->total_registered == 0) return 0;
        return round(($this->total_voted / $this->total_registered) * 100, 2);
    }

    /**
     * Calculate male participation rate.
     */
    public function getMaleParticipationRateAttribute()
    {
        if ($this->male_voters == 0) return 0;
        return round(($this->male_voted / $this->male_voters) * 100, 2);
    }

    /**
     * Calculate female participation rate.
     */
    public function getFemaleParticipationRateAttribute()
    {
        if ($this->female_voters == 0) return 0;
        return round(($this->female_voted / $this->female_voters) * 100, 2);
    }
}
