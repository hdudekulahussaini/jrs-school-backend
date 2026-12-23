<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\NccTrainingHighlight;
use Illuminate\Http\JsonResponse;

class NccTrainingHighlightApiController extends Controller
{
    /**
     * Public GET endpoint for frontend: GET /api/ncc-training-highlights
     */
    public function index(): JsonResponse
    {
        $items = NccTrainingHighlight::active()
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->get()
            ->map(function (NccTrainingHighlight $item) {
                return [
                    'id' => $item->id,
                    'title' => $item->title,
                    'icon' => $item->icon,
                    'image_path' => $item->image_path,
                    'image_url' => $item->image_full_url,
                    'sort_order' => $item->sort_order,
                    'is_active' => $item->is_active,
                    'created_at' => $item->created_at,
                    'updated_at' => $item->updated_at,
                ];
            })
            ->values();

        return response()->json([
            'success' => true,
            'message' => 'NCC training highlights fetched successfully.',
            'count' => $items->count(),
            'data' => $items,
        ], 200, [], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    }
}
