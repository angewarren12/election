<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrendRecordHistory extends Model
{
    const UPDATED_AT = null; // Pas de updated_at

    protected $table = 'trend_record_history';

    protected $fillable = [
        'trend_record_id',
        'trend_request_id',
        'voting_office_id',
        'modified_by',
        'modifier_role',
        'modifier_zone_id',
        'modifier_zone_type',
        'hierarchy_level',
        'recorded_at',
        'voters_count',
        'notes',
        'action_type',
        'previous_voters_count',
        'previous_notes'
    ];

    protected $casts = [
        'recorded_at' => 'datetime',
        'created_at' => 'datetime',
    ];

    /**
     * Relations
     */
    public function trendRecord(): BelongsTo
    {
        return $this->belongsTo(TrendRecord::class);
    }

    public function trendRequest(): BelongsTo
    {
        return $this->belongsTo(TrendRequest::class);
    }

    public function votingOffice(): BelongsTo
    {
        return $this->belongsTo(VotingOffice::class);
    }

    public function modifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'modified_by');
    }

    /**
     * Accesseur pour le nom du rôle en français
     */
    public function getModifierRoleNameAttribute()
    {
        $roleNames = [
            'region_supervisor' => 'Superviseur Régional',
            'department_supervisor' => 'Superviseur Départemental',
            'sous_prefecture_supervisor' => 'Superviseur de Sous-Préfecture',
            'commune_supervisor' => 'Superviseur Communal',
            'voting_place_supervisor' => 'Superviseur de Lieu de Vote',
            'voting_office_supervisor' => 'Superviseur de Bureau de Vote',
        ];

        return $roleNames[$this->modifier_role] ?? $this->modifier_role;
    }
}

