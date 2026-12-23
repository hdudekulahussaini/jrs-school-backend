<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class NccSection extends Model
{
    use HasFactory;

    protected $table = 'ncc_sections';

    protected $fillable = [
        'heading',
        'highlighted_heading',
        'description',
        'image_path',
        'features',
    ];

    protected $casts = [
        'features' => 'array',
    ];

    /**
     * Full URL accessor for the NCC section image.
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

    /**
     * Default content matching the About Our NCC Wing design.
     */
    public static function defaults(): array
    {
        return [
            'heading' => 'About Our',
            'highlighted_heading' => 'NCC Wing',
            'description' => 'From this year, we are going to start the NCC training (2026-2027). At JRS International School, the NCC wing provides structured training to develop disciplined, confident and responsible citizens equipped with leadership and life skills.',
            'image_path' => null,
            'features' => [
                [
                    'icon' => 'bi bi-people',
                    'title' => 'Leadership Development',
                ],
                [
                    'icon' => 'fa-solid fa-dumbbell',
                    'title' => 'Physical Fitness',
                ],
                [
                    'icon' => 'bi bi-shield-check',
                    'title' => 'Nation Building & Civic Responsibility',
                ],
            ],
        ];
    }
}
