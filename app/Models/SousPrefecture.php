<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SousPrefecture extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'department_id',
        'description',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the department that owns the sous prefecture.
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get the communes for this sous prefecture.
     */
    public function communes()
    {
        return $this->hasMany(Commune::class);
    }

    /**
     * Get the voting places for this sous prefecture through communes.
     */
    public function votingPlaces()
    {
        return $this->hasManyThrough(VotingPlace::class, Commune::class);
    }
}
