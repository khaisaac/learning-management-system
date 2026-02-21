<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CourseModule extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'title',
        'description',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the course of this module.
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get materials in this module.
     */
    public function materials(): HasMany
    {
        return $this->hasMany(Material::class, 'module_id')->orderBy('sort_order');
    }

    /**
     * Get total duration of materials.
     */
    public function getTotalDurationAttribute(): string
    {
        $totalSeconds = 0;
        
        foreach ($this->materials as $material) {
            if ($material->video_duration) {
                $parts = explode(':', $material->video_duration);
                if (count($parts) === 3) {
                    $totalSeconds += ($parts[0] * 3600) + ($parts[1] * 60) + $parts[2];
                } elseif (count($parts) === 2) {
                    $totalSeconds += ($parts[0] * 60) + $parts[1];
                }
            }
        }

        $hours = floor($totalSeconds / 3600);
        $minutes = floor(($totalSeconds % 3600) / 60);
        
        if ($hours > 0) {
            return "{$hours} jam {$minutes} menit";
        }
        return "{$minutes} menit";
    }

    /**
     * Scope for active modules.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for ordered modules.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }
}
