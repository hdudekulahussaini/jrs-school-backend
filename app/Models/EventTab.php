<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class EventTab extends Model
{
    use HasFactory;

    protected $table = 'event_tabs';

    protected $fillable = [
        'name',
        'slug',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Boot model to automatically generate a unique slug when omitted.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function (EventTab $tab) {
            $tab->slug = static::generateUniqueSlug($tab->slug ?: $tab->name);
        });

        static::updating(function (EventTab $tab) {
            if ($tab->isDirty('slug') || empty($tab->slug)) {
                $tab->slug = static::generateUniqueSlug($tab->slug ?: $tab->name, $tab->id);
            }
        });
    }

    /**
     * Generate a unique URL-safe slug for the event tab.
     */
    public static function generateUniqueSlug(?string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source ?: 'tab');
        if ($base === '') {
            $base = 'tab';
        }

        $slug = $base;
        $counter = 1;

        while (
            static::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }

    /**
     * Relationship: A tab has many sub-tabs.
     */
    public function subTabs(): HasMany
    {
        return $this->hasMany(EventSubTab::class, 'event_tab_id')
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc');
    }

    /**
     * Relationship: Active sub-tabs only.
     */
    public function activeSubTabs(): HasMany
    {
        return $this->subTabs()->where('is_active', true);
    }
}
