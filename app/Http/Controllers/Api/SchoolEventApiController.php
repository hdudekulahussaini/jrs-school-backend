<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SchoolEvent;
use Illuminate\Http\JsonResponse;

class SchoolEventApiController extends Controller
{
    /**
     * Public endpoint for frontend: GET /api/events
     */
    public function getActiveEvents(): JsonResponse
    {
        $events = SchoolEvent::where('is_active', true)
            ->with(['linkedTab:id,name,slug,is_active'])
            ->orderBy('sort_order', 'asc')
            ->orderBy('event_date', 'desc')
            ->orderBy('id', 'desc')
            ->get()
            ->map(function (SchoolEvent $event) {
                $tab = $event->linkedTab;
                $event->unsetRelation('linkedTab');

                $data = $event->toArray();
                $data['linked_tab'] = ($tab && $tab->is_active) ? [
                    'id' => $tab->id,
                    'name' => $tab->name,
                    'slug' => $tab->slug,
                ] : null;

                return $data;
            })
            ->values();

        return response()->json([
            'success' => true,
            'count' => $events->count(),
            'data' => $events
        ], 200);
    }
}
