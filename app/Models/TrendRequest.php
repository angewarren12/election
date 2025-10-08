<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TrendRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'requested_by',
        'target_date',
        'target_hour',
        'description',
        'status'
    ];

    protected $casts = [
        'target_date' => 'date',
        'target_hour' => 'datetime:H:i',
    ];

    // Relations
    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function records(): HasMany
    {
        return $this->hasMany(TrendRecord::class, 'request_id');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(TrendNotification::class, 'request_id');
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
    public function getFormattedDateTimeAttribute()
    {
        return $this->target_date->format('d/m/Y') . ' à ' . $this->target_hour->format('H:i');
    }

    public function getTotalRecordsAttribute()
    {
        return $this->records()->count();
    }

    public function getTotalVotersAttribute()
    {
        return $this->records()->sum('voters_count');
    }
}
