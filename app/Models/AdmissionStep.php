<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class AdmissionStep extends Model
{
    use HasFactory;

    protected $table = 'admission_steps';

    protected $fillable = [
        'step_number',
        'title',
        'description',
        'image_path',
    ];

    protected $casts = [
        'step_number' => 'integer',
    ];

    /**
     * Full URL for the step image, if uploaded.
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
     * Compute badge number string (e.g. 1 -> "01", 2 -> "02").
     */
    public function getBadgeNumberAttribute(): string
    {
        return str_pad((string)($this->step_number ?? 1), 2, '0', STR_PAD_LEFT);
    }

    /**
     * Compute alternating accent color (odd: navy, even: red).
     */
    public function getAccentColorAttribute(): string
    {
        return ($this->step_number % 2 === 1) ? 'navy' : 'red';
    }
}
