<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CommunityImpact extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'location',
        'region',
        'description',
        'program_id',
        'beneficiaries_count',
        'impact_type',
        'start_date',
        'end_date',
        'metrics',
        'image',
        'latitude',
        'longitude',
        'is_published',
    ];

    protected $casts = [
        'metrics' => 'array',
        'start_date' => 'date',
        'end_date' => 'date',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'is_published' => 'boolean',
    ];

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function getImageUrlAttribute(): ?string
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
        return null;
    }
}
