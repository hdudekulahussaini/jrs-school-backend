<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\NewsTicker;
use App\Http\Requests\NewsTickerRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class NewsTickerApiController extends Controller
{
    /**
     * Public endpoint for React frontend ticker: GET /api/news-ticker
     */
    public function getTickers(): JsonResponse
    {
        return $this->getActiveTickers();
    }

    public function getActiveTickers(): JsonResponse
    {
        $tickers = NewsTicker::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function (NewsTicker $ticker) {
                $data = $ticker->toArray();
                $pdfUrl = $ticker->pdf_full_url;
                $data['pdf_url'] = $pdfUrl;
                $data['link_url'] = $ticker->link_url ?: $pdfUrl;
                return $data;
            })
            ->values();

        return response()->json([
            'success' => true,
            'count' => $tickers->count(),
            'data' => $tickers
        ], 200, [], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    }

    /**
     * List all tickers (CRUD): GET /api/news-tickers
     */
    public function index(Request $request): JsonResponse
    {
        $query = NewsTicker::query();

        if ($request->has('active')) {
            $query->where('is_active', filter_var($request->active, FILTER_VALIDATE_BOOLEAN));
        }

        $tickers = $query->orderBy('sort_order', 'asc')
            ->orderBy('id', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'count' => $tickers->count(),
            'data' => $tickers
        ], 200);
    }

    /**
     * Store a new ticker: POST /api/news-tickers
     */
    public function store(NewsTickerRequest $request): JsonResponse
    {
        $validated = $request->validated();
        if (!isset($validated['is_active'])) {
            $validated['is_active'] = true;
        }
        if (!isset($validated['badge_text']) || empty($validated['badge_text'])) {
            $validated['badge_text'] = 'NEWS';
        }

        $ticker = NewsTicker::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'News ticker item created successfully',
            'data' => $ticker
        ], 201);
    }

    /**
     * Display a specific ticker: GET /api/news-tickers/{id}
     */
    public function show($id): JsonResponse
    {
        $ticker = NewsTicker::find($id);

        if (!$ticker) {
            return response()->json([
                'success' => false,
                'message' => 'News ticker item not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $ticker
        ], 200);
    }

    /**
     * Update ticker: PUT /api/news-tickers/{id}
     */
    public function update(NewsTickerRequest $request, $id): JsonResponse
    {
        $ticker = NewsTicker::find($id);

        if (!$ticker) {
            return response()->json([
                'success' => false,
                'message' => 'News ticker item not found'
            ], 404);
        }

        $validated = $request->validated();
        $ticker->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'News ticker updated successfully',
            'data' => $ticker
        ], 200);
    }

    /**
     * Toggle active state: PATCH /api/news-tickers/{id}/toggle
     */
    public function toggle($id): JsonResponse
    {
        $ticker = NewsTicker::find($id);

        if (!$ticker) {
            return response()->json([
                'success' => false,
                'message' => 'News ticker item not found'
            ], 404);
        }

        $ticker->is_active = !$ticker->is_active;
        $ticker->save();

        return response()->json([
            'success' => true,
            'message' => 'Ticker status toggled to ' . ($ticker->is_active ? 'active' : 'inactive'),
            'is_active' => $ticker->is_active,
            'data' => $ticker
        ], 200);
    }

    /**
     * Remove ticker: DELETE /api/news-tickers/{id}
     */
    public function destroy($id): JsonResponse
    {
        $ticker = NewsTicker::find($id);

        if (!$ticker) {
            return response()->json([
                'success' => false,
                'message' => 'News ticker item not found'
            ], 404);
        }

        $ticker->delete();

        return response()->json([
            'success' => true,
            'message' => 'News ticker item deleted successfully'
        ], 200);
    }
}
