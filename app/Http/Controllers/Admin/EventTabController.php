<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\EventTabRequest;
use App\Models\EventTab;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class EventTabController extends Controller
{
    /**
     * [READ - Index] Display listing of Level 1 Event Tabs.
     */
    public function index(Request $request)
    {
        $query = EventTab::withCount('subTabs');

        if ($request->filled('search')) {
            $term = trim($request->input('search'));
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                  ->orWhere('slug', 'like', "%{$term}%");
            });
        }

        $tabs = $query->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->paginate(15)
            ->withQueryString();

        $totalCount = EventTab::count();

        return view('admin.events-page.tabs.index', compact('tabs', 'totalCount'));
    }

    /**
     * [CREATE - Form] Show form to create a new Level 1 Tab.
     */
    public function create()
    {
        $nextOrder = (EventTab::max('sort_order') ?? 0) + 1;

        return view('admin.events-page.tabs.create', compact('nextOrder'));
    }

    /**
     * [CREATE - Store] Store a new Level 1 Tab.
     */
    public function store(EventTabRequest $request)
    {
        $validated = $request->validated();
        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $request->input('sort_order', 0);

        if (empty($validated['slug'])) {
            $validated['slug'] = EventTab::generateUniqueSlug($validated['name']);
        }

        EventTab::create($validated);

        flash()->success('Event tab created successfully.');

        return redirect()->route('admin.event-tabs.index')
            ->with('success', 'Event tab created successfully.');
    }

    /**
     * [READ - Show] Redirect show route to edit form.
     */
    public function show($id)
    {
        return redirect()->route('admin.event-tabs.edit', $id);
    }

    /**
     * [UPDATE - Form] Show edit form for a Level 1 Tab.
     */
    public function edit($id)
    {
        $tab = EventTab::findOrFail($id);

        return view('admin.events-page.tabs.edit', compact('tab'));
    }

    /**
     * [UPDATE - Save] Update an existing Level 1 Tab.
     */
    public function update(EventTabRequest $request, $id)
    {
        $tab = EventTab::findOrFail($id);
        $validated = $request->validated();
        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $request->input('sort_order', 0);

        if (empty($validated['slug'])) {
            $validated['slug'] = EventTab::generateUniqueSlug($validated['name'], $tab->id);
        }

        $tab->update($validated);

        flash()->success('Event tab updated successfully.');

        return redirect()->route('admin.event-tabs.index')
            ->with('success', 'Event tab updated successfully.');
    }

    /**
     * [UPDATE - Toggle] Toggle active/inactive state of a Tab.
     */
    public function toggle($id)
    {
        $tab = EventTab::findOrFail($id);
        $tab->is_active = !$tab->is_active;
        $tab->save();

        flash()->success('Event tab status updated.');

        return redirect()->back();
    }

    /**
     * [DELETE - Destroy] Delete Tab and clean up all child Sub-tabs' physical media files.
     */
    public function destroy($id)
    {
        $tab = EventTab::with('subTabs')->findOrFail($id);

        foreach ($tab->subTabs as $subTab) {
            $this->deleteMediaList($subTab->images);
            $this->deleteMediaList($subTab->videos);
        }

        $tab->delete();

        flash()->success('Event tab deleted successfully.');

        return redirect()->route('admin.event-tabs.index')
            ->with('success', 'Event tab deleted successfully.');
    }

    /**
     * Delete physical local files for an array of paths.
     */
    private function deleteMediaList(?array $paths): void
    {
        if (!is_array($paths)) {
            return;
        }

        foreach ($paths as $path) {
            if (!empty($path) && !Str::startsWith($path, ['http://', 'https://'])) {
                $fullPath = public_path(ltrim($path, '/'));
                if (File::exists($fullPath)) {
                    File::delete($fullPath);
                }
            }
        }
    }
}
