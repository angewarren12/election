<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'region_id',
        'description',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the region that owns the department.
     */
    public function region()
    {
        return $this->belongsTo(Region::class);
    }

    /**
     * Get the sous prefectures for this department.
     */
    public function sousPrefectures()
    {
        return $this->hasMany(SousPrefecture::class);
    }

    /**
     * Get all communes for this department through sous-prefectures.
     * Note: Les communes appartiennent aux sous-préfectures, pas directement aux départements.
     */
    public function communes()
    {
        return $this->hasManyThrough(Commune::class, SousPrefecture::class);
    }
}
