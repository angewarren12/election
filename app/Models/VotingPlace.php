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
