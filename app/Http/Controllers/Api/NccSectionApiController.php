<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\NccSection;
use Illuminate\Http\JsonResponse;

class NccSectionApiController extends Controller
{
    /**
     * Public GET endpoint for frontend: GET /api/ncc
     */
    public function index(): JsonResponse
    {
        $ncc = NccSection::first();

        if (!$ncc) {
            return response()->json([
                'success' => false,
                'message' => 'No NCC section content found.',
                'data' => null,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'NCC section fetched successfully.',
            'data' => [
                'id' => $ncc->id,
                'heading' => $ncc->heading,
                'highlighted_heading' => $ncc->highlighted_heading,
                'description' => $ncc->description,
                'image_path' => $ncc->image_path,
                'image_url' => $ncc->image_full_url,
                'features' => is_array($ncc->features) ? array_values($ncc->features) : [],
                'created_at' => $ncc->created_at,
                'updated_at' => $ncc->updated_at,
            ],
        ], 200, [], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    }
}
