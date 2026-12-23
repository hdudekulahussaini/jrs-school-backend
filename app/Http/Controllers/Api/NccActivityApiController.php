<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\NccActivity;
use Illuminate\Http\JsonResponse;

class NccActivityApiController extends Controller
{
    /**
     * Public GET endpoint for frontend: GET /api/ncc-activities
     */
    public function index(): JsonResponse
    {
        $items = NccActivity::active()
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->get()
            ->map(function (NccActivity $item) {
                return [
                    'id' => $item->id,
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
            'message' => 'NCC activities fetched successfully.',
            'count' => $items->count(),
            'data' => $items,
        ], 200, [], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    }
}
