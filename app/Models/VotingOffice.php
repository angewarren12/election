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
}
