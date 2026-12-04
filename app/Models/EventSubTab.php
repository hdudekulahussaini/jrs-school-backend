<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class EventSubTab extends Model
{
    use HasFactory;

    protected $table = 'event_sub_tabs';

    protected $fillable = [
        'event_tab_id',
        'name',
        'images',
        'videos',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'event_tab_id' => 'integer',
        'images' => 'array',
        'videos' => 'array',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Relationship: Belongs to a Level 1 event tab.
     */
    public function tab(): BelongsTo
    {
        return $this->belongsTo(EventTab::class, 'event_tab_id');
    }

    /**
     * Resolve stored relative paths or external URLs into full URLs.
     *
     * @return array<int, string>
     */
    public function getImageFullUrlsAttribute(): array
    {
        return $this->resolveMediaUrls($this->images);
    }

    /**
     * Resolve stored relative video paths or external URLs into full URLs.
     *
     * @return array<int, string>
     */
    public function getVideoFullUrlsAttribute(): array
    {
        return $this->resolveMediaUrls($this->videos);
    }

    /**
     * Convert an array of media paths/URLs into fully qualified URLs.
     *
     * @param mixed $items
     * @return array<int, string>
     */
    private function resolveMediaUrls($items): array
    {
        if (!is_array($items)) {
            return [];
        }

        $urls = [];
        foreach ($items as $item) {
            $item = is_string($item) ? trim($item) : '';
            if ($item === '') {
                continue;
            }
            $urls[] = Str::startsWith($item, ['http://', 'https://'])
                ? $item
                : url(ltrim($item, '/'));
        }

        return $urls;
    }
}
