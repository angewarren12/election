<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VotingOffice extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'voting_place_id',
        'election_id',
        'max_voters',
        'registered_voters',
        'description',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the election that owns the voting office.
     */
    public function election()
    {
        return $this->belongsTo(Election::class);
    }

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
     * Get the voting counts for this voting office.
     */
    public function votingCounts(): HasMany
    {
        return $this->hasMany(VotingCount::class);
    }

    /**
     * Get the voting results for this voting office.
     */
    public function votingResults(): HasMany
    {
        return $this->hasMany(VotingResult::class);
    }

    /**
     * Get the total count for this office today.
     */
    public function getTodayTotalAttribute()
    {
        return $this->votingCounts()->today()->sum('count_value');
    }

    /**
     * Get the total count for this office in the current hour.
     */
    public function getCurrentHourTotalAttribute()
    {
        return $this->votingCounts()->thisHour()->sum('count_value');
    }

    /**
     * Get the total count for this office between specific hours.
     */
    public function getTotalBetweenHours($startHour, $endHour)
    {
        return $this->votingCounts()->betweenHours($startHour, $endHour)->sum('count_value');
    }

    /**
     * Get the last count time for this office.
     */
    public function getLastCountTimeAttribute()
    {
        $lastCount = $this->votingCounts()->latest('counted_at')->first();
        return $lastCount ? $lastCount->counted_at : null;
    }

    /**
     * Get the voter registrations for this voting office.
     */
    public function voterRegistrations()
    {
        return $this->hasMany(VoterRegistration::class);
    }

    /**
     * Get the participation rate for this office today.
     */
    public function getParticipationRateAttribute()
    {
        if ($this->registered_voters <= 0) {
            return 0;
        }
        
        $todayTotal = $this->getTodayTotalAttribute();
        return round(($todayTotal / $this->registered_voters) * 100, 2);
    }

    /**
     * Get the participation rate for this office in the current hour.
     */
    public function getCurrentHourParticipationRateAttribute()
    {
        if ($this->registered_voters <= 0) {
            return 0;
        }
        
        $currentHourTotal = $this->getCurrentHourTotalAttribute();
        return round(($currentHourTotal / $this->registered_voters) * 100, 2);
    }

    /**
     * Get the participation rate between specific hours.
     */
    public function getParticipationRateBetweenHours($startHour, $endHour)
    {
        if ($this->registered_voters <= 0) {
            return 0;
        }
        
        $totalBetweenHours = $this->getTotalBetweenHours($startHour, $endHour);
        return round(($totalBetweenHours / $this->registered_voters) * 100, 2);
    }

    /**
     * Get formatted participation rate with percentage symbol.
     */
    public function getFormattedParticipationRateAttribute()
    {
        return $this->getParticipationRateAttribute() . '%';
    }

    /**
     * Get participation status (low, medium, high).
     */
    public function getParticipationStatusAttribute()
    {
        $rate = $this->getParticipationRateAttribute();
        
        if ($rate < 30) {
            return 'low';
        } elseif ($rate < 70) {
            return 'medium';
        } else {
            return 'high';
        }
    }

    /**
     * Get participation status color for UI.
     */
    public function getParticipationStatusColorAttribute()
    {
        $status = $this->getParticipationStatusAttribute();
        
        switch ($status) {
            case 'low':
                return 'text-red-600 bg-red-100';
            case 'medium':
                return 'text-yellow-600 bg-yellow-100';
            case 'high':
                return 'text-green-600 bg-green-100';
            default:
                return 'text-gray-600 bg-gray-100';
        }
    }
}
