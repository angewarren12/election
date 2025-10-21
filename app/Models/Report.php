<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'election_id',
        'user_id',
        'type',
        'format',
        'filters',
        'file_path',
        'file_size',
        'status',
        'generated_at',
    ];

    protected $casts = [
        'filters' => 'array',
        'generated_at' => 'datetime',
    ];

    /**
     * Relation avec l'élection
     */
    public function election(): BelongsTo
    {
        return $this->belongsTo(Election::class);
    }

    /**
     * Relation avec l'utilisateur
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope pour filtrer par élection
     */
    public function scopeForElection($query, $electionId)
    {
        return $query->where('election_id', $electionId);
    }

    /**
     * Scope pour filtrer par utilisateur
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope pour les rapports terminés
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Vérifier si le rapport est prêt
     */
    public function isReady(): bool
    {
        return $this->status === 'completed' && !empty($this->file_path);
    }

    /**
     * Obtenir l'URL de téléchargement
     */
    public function getDownloadUrl(): string
    {
        return route('reports.download', $this);
    }

    /**
     * Types de rapports disponibles
     */
    public static function getAvailableTypes(): array
    {
        return [
            'synthesis' => 'Synthèse Globale',
            'detailed' => 'Détaillé par Bureau',
            'geographic' => 'Géographique',
            'comparative' => 'Comparatif Candidats',
            'participation' => 'Participation',
            'anomalies' => 'Anomalies',
            'executive' => 'Exécutif',
        ];
    }

    /**
     * Formats disponibles
     */
    public static function getAvailableFormats(): array
    {
        return [
            'pdf' => 'PDF',
            'excel' => 'Excel',
            'csv' => 'CSV',
            'word' => 'Word',
        ];
    }

    /**
     * Obtenir le nom du type de rapport
     */
    public function getTypeNameAttribute(): string
    {
        return self::getAvailableTypes()[$this->type] ?? $this->type;
    }

    /**
     * Obtenir le nom du format
     */
    public function getFormatNameAttribute(): string
    {
        return self::getAvailableFormats()[$this->format] ?? $this->format;
    }

    /**
     * Obtenir la taille formatée du fichier
     */
    public function getFormattedFileSizeAttribute(): string
    {
        if (!$this->file_size) {
            return 'N/A';
        }

        $bytes = $this->file_size;
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }
}