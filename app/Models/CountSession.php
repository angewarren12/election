<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CountSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'election_id',
        'session_name',
        'start_time',
        'end_time',
        'status',
        'description',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    // Relations
    public function election(): BelongsTo
    {
        return $this->belongsTo(Election::class);
    }

    public function votingCounts(): HasMany
    {
        return $this->hasMany(VotingCount::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    // Accessors
    public function getDurationAttribute()
    {
        if ($this->end_time) {
            return $this->start_time->diffInMinutes($this->end_time);
        }
        return $this->start_time->diffInMinutes(now());
    }

    public function getTotalCountsAttribute()
    {
        return $this->votingCounts()->sum('count_value');
    }

    // Méthodes
    public function complete()
    {
        $this->update([
            'status' => 'completed',
            'end_time' => now()
        ]);
    }

    public function completeWithElection()
    {
        $this->update([
            'status' => 'completed',
            'end_time' => $this->election->end_date ?? now()
        ]);
    }

    public function isActive()
    {
        return $this->status === 'active';
    }
}