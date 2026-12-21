<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CoursesOfferedItem;
use App\Models\CoursesOfferedSetting;
use Illuminate\Http\JsonResponse;

class CoursesOfferedApiController extends Controller
{
    /**
     * Get active Courses Offered section settings along with Classes and Intermediate Streams.
     * GET /api/courses-offered
     */
    public function index(): JsonResponse
    {
        $setting = CoursesOfferedSetting::first();

        $classes = CoursesOfferedItem::where('type', CoursesOfferedItem::TYPE_CLASS)
            ->where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->get()
            ->map(fn (CoursesOfferedItem $item) => $this->formatItem($item))
            ->values();

        $streams = CoursesOfferedItem::where('type', CoursesOfferedItem::TYPE_STREAM)
            ->where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->get()
            ->map(fn (CoursesOfferedItem $item) => $this->formatItem($item))
            ->values();

        return response()->json([
            'success' => true,
            'message' => 'Courses offered fetched successfully',
            'data' => [
                'settings' => $setting ? [
                    'title' => $setting->title,
                    'subtitle' => $setting->subtitle,
                    'featured_badge' => [
                        'title' => $setting->badge_title,
                        'subtitle' => $setting->badge_subtitle,
                        'icon' => $setting->badge_icon,
                    ],
                    'classes_header' => [
                        'heading' => $setting->classes_heading,
                        'badge' => $setting->classes_badge,
                        'icon' => $setting->classes_icon,
                    ],
                    'streams_header' => [
                        'heading' => $setting->streams_heading,
                        'badge' => $setting->streams_badge,
                        'icon' => $setting->streams_icon,
                    ],
                    'is_active' => $setting->is_active,
                    'updated_at' => $setting->updated_at,
                ] : null,
                'classes' => $classes,
                'streams' => $streams,
            ],
            'counts' => [
                'classes' => $classes->count(),
                'streams' => $streams->count(),
                'total' => $classes->count() + $streams->count(),
            ],
        ], 200, [], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    }

    /**
     * Format a Courses Offered item for JSON response.
     */
    private function formatItem(CoursesOfferedItem $item): array
    {
        return [
            'id' => $item->id,
            'type' => $item->type,
            'code' => $item->code,
            'title' => $item->title,
            'subtitle' => $item->subtitle,
            'image_path' => $item->image_path,
            'image_url' => $item->image_full_url,
            'sort_order' => $item->sort_order,
            'is_active' => $item->is_active,
            'created_at' => $item->created_at,
            'updated_at' => $item->updated_at,
        ];
    }
}
