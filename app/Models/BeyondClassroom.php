<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class BeyondClassroom extends Model
{
    use HasFactory;

    protected $table = 'beyond_classrooms';

    protected $fillable = [
        'title',
        'category',
        'description',
        'icon',
        'color',
        'image_path',
        'video_url',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected $appends = [];

    protected $hidden = [
        'description',
        'color',
    ];

    /**
     * Safely read a trimmed non-empty string attribute without throwing on unselected columns.
     */
    private function cleanAttribute(string $attribute): ?string
    {
        $raw = $this->attributes[$attribute] ?? null;
        if (!is_string($raw)) {
            return null;
        }

        $trimmed = trim($raw);

        return $trimmed === '' ? null : $trimmed;
    }

    /**
     * Resolve a stored local relative path or external URL into a full public URL.
     */
    private function resolveAssetUrl(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        if (Str::startsWith($value, ['http://', 'https://'])) {
            return $value;
        }

        return url(ltrim($value, '/'));
    }

    /**
     * Compute full URL for the activity image.
     */
    public function getImageFullUrlAttribute(): ?string
    {
        return $this->resolveAssetUrl($this->cleanAttribute('image_path'));
    }

    /**
     * Compute full URL for the uploaded video or external video link.
     */
    public function getVideoFullUrlAttribute(): ?string
    {
        return $this->resolveAssetUrl($this->cleanAttribute('video_url'));
    }

    /**
     * Determine whether video_url points to an external video host (YouTube, Vimeo, etc.).
     */
    public function getIsExternalVideoAttribute(): bool
    {
        $videoUrl = $this->cleanAttribute('video_url');
        if ($videoUrl === null) {
            return false;
        }

        return Str::contains(strtolower($videoUrl), ['youtube.com', 'youtu.be', 'youtube-nocookie.com', 'vimeo.com', 'dailymotion.com']);
    }

    /**
     * Convert a YouTube URL into its embeddable iframe URL.
     */
    public function getYoutubeEmbedUrlAttribute(): ?string
    {
        $videoUrl = $this->cleanAttribute('video_url');
        if ($videoUrl === null) {
            return null;
        }

        if (preg_match('/(?:youtu\.be\/|(?:www\.|m\.|music\.)?youtube(?:-nocookie)?\.com\/(?:embed\/|shorts\/|v\/|watch\?v=|watch\?.+&v=))([\w-]{11})/i', $videoUrl, $matches)) {
            return 'https://www.youtube.com/embed/' . $matches[1];
        }

        return null;
    }

    /**
     * Centralized validation rules for Beyond Classroom items.
     */
    public static function validationRules($id = null): array
    {
        return [
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:100',
            'color' => 'nullable|string|max:50',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:5120',
            'image_path' => 'nullable|string|max:1000',
            'video_file' => 'nullable|file|mimes:mp4,webm,ogg,mov,mkv,m4v,avi,wmv|max:102400',
            'video_url' => 'nullable|string|max:1000',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ];
    }
}
