<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class NccTrainingHighlight extends Model
{
    use HasFactory;

    protected $table = 'ncc_training_highlights';

    protected $fillable = [
        'title',
        'icon',
        'image_path',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Scope query to active highlights ordered by sort order.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Full URL accessor for the highlight background/hover image.
     */
    public function getImageFullUrlAttribute(): ?string
    {
        if (empty($this->image_path)) {
            return null;
        }

        if (Str::startsWith($this->image_path, ['http://', 'https://'])) {
            return $this->image_path;
        }

        return url(ltrim($this->image_path, '/'));
    }

    /**
     * Alias accessor for image_url.
     */
    public function getImageUrlAttribute(): ?string
    {
        return $this->image_full_url;
    }
}
