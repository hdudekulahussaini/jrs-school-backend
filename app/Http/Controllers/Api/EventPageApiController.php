<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EventSubTab;
use App\Models\EventTab;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

class EventPageApiController extends Controller
{
    /**
     * Return all active Level 1 Tabs (with slug) and nested Level 2 Sub-tabs + media.
     * GET /api/events-page
     */
    public function index(): JsonResponse
    {
        $tabs = EventTab::where('is_active', true)
            ->with(['activeSubTabs'])
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->get()
            ->map(fn (EventTab $tab) => $this->formatTab($tab))
            ->values();

        return response()->json([
            'success' => true,
            'message' => 'Events page data retrieved successfully',
            'count' => $tabs->count(),
            'data' => $tabs,
        ], 200, [], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    }

    /**
     * Return a single active Level 1 Tab by slug with its active Sub-tabs + media.
     * GET /api/events-page/{slug}
     */
    public function showBySlug(string $slug): JsonResponse
    {
        $tab = EventTab::where('is_active', true)
            ->where('slug', $slug)
            ->with(['activeSubTabs'])
            ->first();

        if (!$tab) {
            return response()->json([
                'success' => false,
                'message' => 'Event tab not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Event tab retrieved successfully',
            'data' => $this->formatTab($tab),
        ], 200, [], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    }

    /**
     * Format a Tab and its active Sub-tabs for JSON output.
     */
    private function formatTab(EventTab $tab): array
    {
        return [
            'id' => $tab->id,
            'name' => $tab->name,
            'slug' => $tab->slug,
            'sort_order' => $tab->sort_order,
            'sub_tabs' => $tab->activeSubTabs->map(fn (EventSubTab $subTab) => [
                'id' => $subTab->id,
                'name' => $subTab->name,
                'sort_order' => $subTab->sort_order,
                'images' => $subTab->image_full_urls,
                'videos' => collect($subTab->video_full_urls)->map(function (string $url) {
                    $embedUrl = $this->extractYoutubeEmbedUrl($url);

                    return [
                        'url' => $url,
                        'is_external' => Str::contains($url, ['youtube.com', 'youtu.be', 'vimeo.com', 'dailymotion.com']),
                        'embed_url' => $embedUrl,
                    ];
                })->values()->all(),
            ])->values()->all(),
        ];
    }

    /**
     * Extract YouTube embed URL when a video link is a YouTube URL.
     */
    private function extractYoutubeEmbedUrl(string $url): ?string
    {
        if (preg_match('/(?:youtu\.be\/|youtube\.com\/(?:embed\/|v\/|watch\?v=|watch\?.+&v=))([\w-]{11})/', $url, $matches)) {
            return 'https://www.youtube.com/embed/' . $matches[1];
        }

        return null;
    }
}
