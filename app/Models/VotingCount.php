<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VotingCount extends Model
{
    use HasFactory;

    protected $fillable = [
        'voting_office_id',
        'counted_by',
        'count_value',
        'counted_at',
        'notes',
        'count_session_id',
    ];

    protected $casts = [
        'counted_at' => 'datetime',
        'count_value' => 'integer',
    ];

    // Relations
    public function votingOffice(): BelongsTo
    {
        return $this->belongsTo(VotingOffice::class);
    }

    public function countedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'counted_by');
    }

    public function countSession(): BelongsTo
    {
        return $this->belongsTo(CountSession::class);
    }

    // Scopes
    public function scopeToday($query)
    {
        return $query->whereDate('counted_at', today());
    }

    public function scopeThisHour($query)
    {
        return $query->whereBetween('counted_at', [
            now()->startOfHour(),
            now()->endOfHour()
        ]);
    }

    public function scopeBetweenHours($query, $startHour, $endHour)
    {
        return $query->whereRaw("HOUR(counted_at) BETWEEN ? AND ?", [$startHour, $endHour]);
    }

    public function scopeByOffice($query, $officeId)
    {
        return $query->where('voting_office_id', $officeId);
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('counted_by', $userId);
    }

    // Accessors
    public function getFormattedTimeAttribute()
    {
        return $this->counted_at->format('H:i:s');
    }

    public function getFormattedDateAttribute()
    {
        return $this->counted_at->format('d/m/Y H:i');
    }

    // Méthodes statiques
    public static function getTotalForOffice($officeId, $startTime = null, $endTime = null)
    {
        $query = static::byOffice($officeId);
        
        if ($startTime) {
            $query->where('counted_at', '>=', $startTime);
        }
        
        if ($endTime) {
            $query->where('counted_at', '<=', $endTime);
        }
        
        return $query->sum('count_value');
    }

    public static function getTotalForUser($userId, $startTime = null, $endTime = null)
    {
        $query = static::byUser($userId);
        
        if ($startTime) {
            $query->where('counted_at', '>=', $startTime);
        }
        
        if ($endTime) {
            $query->where('counted_at', '<=', $endTime);
        }
        
        return $query->sum('count_value');
    }

    public static function getHourlyStats($officeId = null, $date = null)
    {
        $date = $date ?: today();
        
        $query = static::whereDate('counted_at', $date);
        
        if ($officeId) {
            $query->byOffice($officeId);
        }
        
        return $query->selectRaw('HOUR(counted_at) as hour, SUM(count_value) as total')
            ->groupBy('hour')
            ->orderBy('hour')
            ->get();
    }
}