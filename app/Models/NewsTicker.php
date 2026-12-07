<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class NewsTicker extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'badge_text',
        'link_url',
        'pdf_path',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected $appends = [
        'pdf_url',
    ];

    /**
     * Full URL for the uploaded circular/PDF/document file, if present.
     */
    public function getPdfFullUrlAttribute(): ?string
    {
        if (empty($this->pdf_path)) {
            return null;
        }

        if (Str::startsWith($this->pdf_path, ['http://', 'https://'])) {
            return $this->pdf_path;
        }

        return url(ltrim($this->pdf_path, '/'));
    }

    /**
     * Alias accessor so $ticker->pdf_url matches the API/Swagger field name.
     */
    public function getPdfUrlAttribute(): ?string
    {
        return $this->pdf_full_url;
    }

    /**
     * Validation rules for news ticker creation/updating.
     */
    public static function validationRules($id = null): array
    {
        return [
            'title' => 'required|string|max:500',
            'badge_text' => 'nullable|string|max:50',
            'link_url' => 'nullable|string|max:1000',
            'pdf_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp,doc,docx|max:10240',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ];
    }
}
