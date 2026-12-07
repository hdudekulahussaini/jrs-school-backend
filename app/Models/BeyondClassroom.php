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
     * Compute full URL for the activity image.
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
     * Compute full URL for the uploaded video or external video link.
     */
    public function getVideoFullUrlAttribute(): ?string
    {
        if (empty($this->video_url)) {
            return null;
        }

        if (Str::startsWith($this->video_url, ['http://', 'https://'])) {
            return $this->video_url;
        }

        return url(ltrim($this->video_url, '/'));
    }

    /**
     * Determine whether video_url points to an external video host (YouTube, Vimeo, etc.).
     */
    public function getIsExternalVideoAttribute(): bool
    {
        if (empty($this->video_url)) {
            return false;
        }

        return Str::contains($this->video_url, ['youtube.com', 'youtu.be', 'vimeo.com', 'dailymotion.com']);
    }

    /**
     * Convert a YouTube URL into its embeddable iframe URL.
     */
    public function getYoutubeEmbedUrlAttribute(): ?string
    {
        if (empty($this->video_url)) {
            return null;
        }

        if (preg_match('/(?:youtu\.be\/|youtube\.com\/(?:embed\/|shorts\/|v\/|watch\?v=|watch\?.+&v=))([\w-]{11})/', $this->video_url, $matches)) {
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
