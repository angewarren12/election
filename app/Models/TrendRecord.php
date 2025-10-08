<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrendRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'request_id',
        'recorded_by',
        'voting_office_id',
        'recorded_at',
        'voters_count',
        'notes',
        'recorder_role',
        'recorder_zone_id',
        'recorder_zone_type',
        'hierarchy_level',
        'last_updated_at',
        'last_updated_by',
        'last_updater_role',
        'last_updater_hierarchy_level'
    ];

    protected $casts = [
        'recorded_at' => 'datetime',
        'last_updated_at' => 'datetime',
        'voters_count' => 'integer',
        'hierarchy_level' => 'integer',
        'last_updater_hierarchy_level' => 'integer',
    ];

    // Relations
    public function request(): BelongsTo
    {
        return $this->belongsTo(TrendRequest::class, 'request_id');
    }

    public function recordedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function lastUpdatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'last_updated_by');
    }

    public function votingOffice(): BelongsTo
    {
        return $this->belongsTo(VotingOffice::class, 'voting_office_id');
    }

    public function history()
    {
        return $this->hasMany(TrendRecordHistory::class);
    }

    /**
     * Accesseur pour le nom du rôle en français
     */
    public function getRecorderRoleNameAttribute()
    {
        $roleNames = [
            'region_supervisor' => 'Superviseur Régional',
            'department_supervisor' => 'Superviseur Départemental',
            'sous_prefecture_supervisor' => 'Superviseur de Sous-Préfecture',
            'commune_supervisor' => 'Superviseur Communal',
            'voting_place_supervisor' => 'Superviseur de Lieu de Vote',
            'voting_office_supervisor' => 'Superviseur de Bureau de Vote',
        ];

        return $roleNames[$this->recorder_role] ?? $this->recorder_role;
    }

    public function getLastUpdaterRoleNameAttribute()
    {
        if (!$this->last_updater_role) return null;
        
        $roleNames = [
            'region_supervisor' => 'Superviseur Régional',
            'department_supervisor' => 'Superviseur Départemental',
            'sous_prefecture_supervisor' => 'Superviseur de Sous-Préfecture',
            'commune_supervisor' => 'Superviseur Communal',
            'voting_place_supervisor' => 'Superviseur de Lieu de Vote',
            'voting_office_supervisor' => 'Superviseur de Bureau de Vote',
        ];

        return $roleNames[$this->last_updater_role] ?? $this->last_updater_role;
    }

    // Validation pour cohérence temporelle
    public static function validateVotersCount($votingOfficeId, $recordedAt, $votersCount)
    {
        // Récupérer le dernier enregistrement pour ce bureau
        $lastRecord = self::where('voting_office_id', $votingOfficeId)
            ->where('recorded_at', '<', $recordedAt)
            ->orderBy('recorded_at', 'desc')
            ->first();

        if ($lastRecord && $votersCount < $lastRecord->voters_count) {
            return [
                'valid' => false,
                'message' => "Le nombre de votants ({$votersCount}) ne peut pas être inférieur au dernier enregistrement ({$lastRecord->voters_count} votants le " . $lastRecord->recorded_at->format('d/m/Y à H:i') . ")"
            ];
        }

        return ['valid' => true];
    }
}
