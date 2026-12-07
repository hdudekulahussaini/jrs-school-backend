<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BreadcrumbBannerResource;
use App\Models\BreadcrumbBanner;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BreadcrumbBannerApiController extends Controller
{
    /**
     * Single Public GET Endpoint: GET /api/breadcrumb-banners
     * Returns all breadcrumb banners (or filter by optional ?slug=).
     */
    public function index(Request $request): JsonResponse
    {
        $query = BreadcrumbBanner::with('stats');

        if ($request->filled('slug')) {
            $slug = trim(ltrim((string) $request->query('slug'), '/'));
            $query->where('page_slug', $slug);
        }

        $banners = $query->orderBy('id', 'asc')->get();

        return response()->json([
            'success' => true,
            'count' => $banners->count(),
            'data' => BreadcrumbBannerResource::collection($banners),
        ], 200);
    }
}
