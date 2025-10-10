<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VotingPlace extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'address',
        'election_id',
        'commune_id',
        'sous_prefecture_id',
        'latitude',
        'longitude',
        'description',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    /**
     * Get the commune that owns the voting place.
     */
    public function commune()
    {
        return $this->belongsTo(Commune::class);
    }

    /**
     * Get the sous prefecture that owns the voting place.
     */
    public function sousPrefecture()
    {
        return $this->belongsTo(SousPrefecture::class);
    }

    /**
     * Get the circumscription (commune or sous-prefecture) that owns the voting place.
     */
    public function circumscription()
    {
        if ($this->commune_id) {
            return $this->commune();
        } elseif ($this->sous_prefecture_id) {
            return $this->sousPrefecture();
        }
        return null;
    }

    /**
     * Get the circumscription type (commune or sous-prefecture).
     */
    public function getCircumscriptionTypeAttribute()
    {
        if ($this->commune_id) {
            return 'commune';
        } elseif ($this->sous_prefecture_id) {
            return 'sous-prefecture';
        }
        return null;
    }

    /**
     * Get the circumscription name.
     */
    public function getCircumscriptionNameAttribute()
    {
        if ($this->commune_id && $this->commune) {
            return $this->commune->name;
        } elseif ($this->sous_prefecture_id && $this->sousPrefecture) {
            return $this->sousPrefecture->name;
        }
        return null;
    }

    /**
     * Get the election that owns the voting place.
     */
    public function election()
    {
        return $this->belongsTo(Election::class);
    }

    /**
     * Get the voting offices for this voting place.
     */
    public function votingOffices()
    {
        return $this->hasMany(VotingOffice::class);
    }
}
