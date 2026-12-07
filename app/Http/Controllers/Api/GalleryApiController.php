<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\GalleryAlbum;
use App\Models\GalleryItem;
use Illuminate\Http\JsonResponse;

class GalleryApiController extends Controller
{
    /**
     * Separate GET endpoint for Photo Gallery: GET /api/photo-gallery
     */
    public function getPhotoGallery(): JsonResponse
    {
        $items = GalleryItem::where('is_active', true)
            ->whereNotNull('image_path')
            ->where('image_path', '!=', '')
            ->where(function ($q) {
                $q->whereNull('video_url')->orWhere('video_url', '');
            })
            ->whereHas('album', function ($q) {
                $q->where('is_active', true)
                    ->where('slug', '!=', '360-degree-campus')
                    ->where('media_type', '!=', 'video');
            })
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $formatted = $this->formatPhotoItems($items);

        return response()->json([
            'success' => true,
            'message' => 'Photo gallery retrieved successfully',
            'count' => count($formatted),
            'data' => $formatted,
        ], 200, [], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    }

    /**
     * Separate GET endpoint for Video Gallery: GET /api/video-gallery
     */
    public function getVideoGallery(): JsonResponse
    {
        $items = GalleryItem::where('is_active', true)
            ->whereNotNull('video_url')
            ->where('video_url', '!=', '')
            ->whereHas('album', function ($q) {
                $q->where('is_active', true);
            })
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->get()
            ->map(fn (GalleryItem $item) => [
                'id' => $item->id,
                'gallery_album_id' => $item->gallery_album_id,
                'caption' => $item->caption,
                'video_url' => $item->video_url,
                'video_full_url' => $item->video_full_url,
                'is_external_video' => $item->is_external_video,
                'youtube_embed_url' => $item->youtube_embed_url,
                'thumbnail_url' => $item->image_full_url,
                'sort_order' => $item->sort_order,
            ])
            ->values()
            ->all();

        return response()->json([
            'success' => true,
            'message' => 'Video gallery retrieved successfully',
            'count' => count($items),
            'data' => $items,
        ], 200, [], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    }

    /**
     * Separate GET endpoint for 360 Deg Campus: GET /api/360-campus
     */
    public function get360Campus(): JsonResponse
    {
        $album = GalleryAlbum::where('slug', '360-degree-campus')
            ->where('is_active', true)
            ->first();

        if (!$album) {
            return response()->json([
                'success' => true,
                'message' => '360 campus gallery retrieved successfully',
                'album' => null,
                'count' => 0,
                'data' => [],
            ], 200, [], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
        }

        $items = $album->activeItems()
            ->whereNotNull('image_path')
            ->where('image_path', '!=', '')
            ->get();

        $formatted = $this->formatPhotoItems($items);

        return response()->json([
            'success' => true,
            'message' => '360 campus gallery retrieved successfully',
            'album' => [
                'id' => $album->id,
                'slug' => $album->slug,
                'badge' => $album->badge,
                'title' => $album->title,
                'highlight_text' => $album->highlight_text,
                'description' => $album->description,
            ],
            'count' => count($formatted),
            'data' => $formatted,
        ], 200, [], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    }

    /**
     * Format photo items consistently for Photo Gallery and 360 Campus APIs.
     *
     * @param \Illuminate\Support\Collection<int, GalleryItem> $items
     * @return array<int, array<string, mixed>>
     */
    private function formatPhotoItems($items): array
    {
        return $items->map(fn (GalleryItem $item) => [
            'id' => $item->id,
            'gallery_album_id' => $item->gallery_album_id,
            'caption' => $item->caption,
            'image_path' => $item->image_path,
            'image_url' => $item->image_full_url,
            'sort_order' => $item->sort_order,
        ])->values()->all();
    }
}
