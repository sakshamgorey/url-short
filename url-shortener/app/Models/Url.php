<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

/**
 * URL Model
 *
 * @property int $id
 * @property string $short_code
 * @property string $long_url
 * @property int $clicks
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 */
class Url extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'short_code',
        'long_url',
        'clicks',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'clicks' => 'integer',
    ];

    /**
     * Scope a query to only include URLs with a specific short code.
     */
    public function scopeByShortCode(Builder $query, string $shortCode): Builder
    {
        return $query->where('short_code', $shortCode);
    }

    /**
     * Scope a query to only include popular URLs (high click count).
     */
    public function scopePopular(Builder $query, int $minClicks = 100): Builder
    {
        return $query->where('clicks', '>=', $minClicks);
    }

    /**
     * Scope a query to only include URLs with no clicks.
     */
    public function scopeUnused(Builder $query): Builder
    {
        return $query->where('clicks', 0);
    }

    /**
     * Scope a query to order by click count descending.
     */
    public function scopeOrderByClicks(Builder $query, string $direction = 'desc'): Builder
    {
        return $query->orderBy('clicks', $direction);
    }

    /**
     * Get the full short URL for this model.
     */
    public function getShortUrlAttribute(): string
    {
        return url($this->short_code);
    }

    /**
     * Check if this URL is popular (has many clicks).
     */
    public function isPopular(int $threshold = 100): bool
    {
        return $this->clicks >= $threshold;
    }

    /**
     * Check if this URL has never been clicked.
     */
    public function isUnused(): bool
    {
        return $this->clicks === 0;
    }
}
