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
     * Get the communes for this department.
     */
    public function communes()
    {
        return $this->hasMany(Commune::class);
    }

    /**
     * Get the sous prefectures for this department.
     */
    public function sousPrefectures()
    {
        return $this->hasMany(SousPrefecture::class);
    }
}
