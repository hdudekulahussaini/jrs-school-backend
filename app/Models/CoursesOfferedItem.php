<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CoursesOfferedItem extends Model
{
    use HasFactory;

    public const TYPE_CLASS = 'class';
    public const TYPE_STREAM = 'stream';

    protected $table = 'courses_offered_items';

    protected $fillable = [
        'type',
        'code',
        'title',
        'subtitle',
        'image_path',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    protected $appends = [
        'image_full_url',
    ];

    /**
     * Return the fully qualified asset URL for the card background image.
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
     * Validation rules for store / update.
     */
    public static function validationRules(?int $id = null): array
    {
        return [
            'type' => 'required|in:class,stream',
            'code' => 'nullable|string|max:50',
            'title' => 'required|string|max:190',
            'subtitle' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:4096',
            'image_path' => 'nullable|string|max:500',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ];
    }
}
