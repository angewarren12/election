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
        'is_active',
        'results_entry_enabled',
        'results_entry_enabled_at',
        'results_entry_enabled_by'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
        'results_entry_enabled' => 'boolean',
        'results_entry_enabled_at' => 'datetime',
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

    /**
     * Get the user who enabled results entry.
     */
    public function resultsEntryEnabledBy()
    {
        return $this->belongsTo(User::class, 'results_entry_enabled_by');
    }

    /**
     * Enable results entry for this election.
     */
    public function enableResultsEntry($userId = null)
    {
        $this->update([
            'results_entry_enabled' => true,
            'results_entry_enabled_at' => now(),
            'results_entry_enabled_by' => $userId ?? auth()->id(),
        ]);
    }

    /**
     * Disable results entry for this election.
     */
    public function disableResultsEntry()
    {
        $this->update([
            'results_entry_enabled' => false,
            'results_entry_enabled_at' => null,
            'results_entry_enabled_by' => null,
        ]);
    }

    /**
     * Check if results entry is enabled for this election.
     */
    public function isResultsEntryEnabled()
    {
        return $this->results_entry_enabled;
    }
}
