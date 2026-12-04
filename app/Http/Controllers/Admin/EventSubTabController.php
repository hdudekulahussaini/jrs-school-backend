<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\EventSubTabRequest;
use App\Models\EventSubTab;
use App\Models\EventTab;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class EventSubTabController extends Controller
{
    /**
     * [READ - Index] Single table listing Level 2 Sub-tabs & their media counts.
     */
    public function index(Request $request)
    {
        $tabs = EventTab::orderBy('sort_order', 'asc')->orderBy('id', 'asc')->get();

        $query = EventSubTab::with('tab');

        if ($request->filled('tab_id')) {
            $query->where('event_tab_id', $request->integer('tab_id'));
        }

        if ($request->filled('search')) {
            $term = trim($request->input('search'));
            $query->where('name', 'like', "%{$term}%");
        }

        $subTabs = $query->orderBy('event_tab_id', 'asc')
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->paginate(15)
            ->withQueryString();

        $totalCount = EventSubTab::count();

        return view('admin.events-page.sub-tabs.index', compact('subTabs', 'tabs', 'totalCount'));
    }

    /**
     * [CREATE - Form] Single form for creating a Sub-tab with multiple images and videos.
     */
    public function create(Request $request)
    {
        $tabs = EventTab::orderBy('sort_order', 'asc')->orderBy('id', 'asc')->get();

        if ($tabs->isEmpty()) {
            flash()->warning('Please create at least one Level 1 Tab first.');
            return redirect()->route('admin.event-tabs.create');
        }

        $selectedTabId = $request->integer('tab_id') ?: $tabs->first()->id;
        $nextOrder = (EventSubTab::where('event_tab_id', $selectedTabId)->max('sort_order') ?? 0) + 1;

        return view('admin.events-page.sub-tabs.create', compact('tabs', 'selectedTabId', 'nextOrder'));
    }

    /**
     * [CREATE - Store] Store a Sub-tab along with its multiple images and videos.
     */
    public function store(EventSubTabRequest $request)
    {
        $validated = $request->validated();

        $images = $this->uploadFiles($request->file('images', []), 'uploads/events-page/images', 'img');
        $videos = $this->uploadFiles($request->file('videos', []), 'uploads/events-page/videos', 'vid');

        foreach ((array) $request->input('video_urls', []) as $url) {
            $url = trim((string) $url);
            if ($url !== '') {
                $videos[] = $url;
            }
        }

        EventSubTab::create([
            'event_tab_id' => $validated['event_tab_id'],
            'name' => $validated['name'],
            'images' => array_values(array_unique($images)),
            'videos' => array_values(array_unique($videos)),
            'sort_order' => $request->input('sort_order', 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        flash()->success('Event sub-tab created successfully.');

        return redirect()->route('admin.event-sub-tabs.index', ['tab_id' => $validated['event_tab_id']])
            ->with('success', 'Event sub-tab created successfully.');
    }

    /**
     * [READ - Show] Redirect show route to edit form.
     */
    public function show($id)
    {
        return redirect()->route('admin.event-sub-tabs.edit', $id);
    }

    /**
     * [UPDATE - Form] Single edit form for Sub-tab, its Images, and its Videos.
     */
    public function edit($id)
    {
        $subTab = EventSubTab::findOrFail($id);
        $tabs = EventTab::orderBy('sort_order', 'asc')->orderBy('id', 'asc')->get();

        return view('admin.events-page.sub-tabs.edit', compact('subTab', 'tabs'));
    }

    /**
     * [UPDATE - Save] Update Sub-tab, clean up removed files, and append new images/videos.
     */
    public function update(EventSubTabRequest $request, $id)
    {
        $subTab = EventSubTab::findOrFail($id);
        $validated = $request->validated();

        // Determine kept vs removed images
        $oldImages = is_array($subTab->images) ? $subTab->images : [];
        $keptImages = array_values(array_filter(array_map('trim', (array) $request->input('existing_images', []))));
        foreach (array_diff($oldImages, $keptImages) as $removedImage) {
            $this->deletePhysicalFile($removedImage);
        }

        $newImages = $this->uploadFiles($request->file('images', []), 'uploads/events-page/images', 'img');
        $finalImages = array_values(array_unique(array_merge($keptImages, $newImages)));

        // Determine kept vs removed videos
        $oldVideos = is_array($subTab->videos) ? $subTab->videos : [];
        $keptVideos = array_values(array_filter(array_map('trim', (array) $request->input('existing_videos', []))));
        foreach (array_diff($oldVideos, $keptVideos) as $removedVideo) {
            $this->deletePhysicalFile($removedVideo);
        }

        $newVideos = $this->uploadFiles($request->file('videos', []), 'uploads/events-page/videos', 'vid');
        foreach ((array) $request->input('video_urls', []) as $url) {
            $url = trim((string) $url);
            if ($url !== '') {
                $newVideos[] = $url;
            }
        }
        $finalVideos = array_values(array_unique(array_merge($keptVideos, $newVideos)));

        $subTab->update([
            'event_tab_id' => $validated['event_tab_id'],
            'name' => $validated['name'],
            'images' => $finalImages,
            'videos' => $finalVideos,
            'sort_order' => $request->input('sort_order', 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        flash()->success('Event sub-tab updated successfully.');

        return redirect()->route('admin.event-sub-tabs.index', ['tab_id' => $validated['event_tab_id']])
            ->with('success', 'Event sub-tab updated successfully.');
    }

    /**
     * [UPDATE - Toggle] Toggle active/inactive state of a Sub-tab.
     */
    public function toggle($id)
    {
        $subTab = EventSubTab::findOrFail($id);
        $subTab->is_active = !$subTab->is_active;
        $subTab->save();

        flash()->success('Event sub-tab status updated.');

        return redirect()->back();
    }

    /**
     * [DELETE - Destroy] Delete Sub-tab and remove all associated physical files.
     */
    public function destroy($id)
    {
        $subTab = EventSubTab::findOrFail($id);

        foreach ((array) $subTab->images as $imagePath) {
            $this->deletePhysicalFile($imagePath);
        }
        foreach ((array) $subTab->videos as $videoPath) {
            $this->deletePhysicalFile($videoPath);
        }

        $tabId = $subTab->event_tab_id;
        $subTab->delete();

        flash()->success('Event sub-tab deleted successfully.');

        return redirect()->route('admin.event-sub-tabs.index', ['tab_id' => $tabId])
            ->with('success', 'Event sub-tab deleted successfully.');
    }

    /**
     * Upload an array of files into the specified public directory.
     *
     * @param array<int, \Illuminate\Http\UploadedFile|null> $files
     * @return array<int, string>
     */
    private function uploadFiles(array $files, string $relativeDir, string $prefix): array
    {
        $paths = [];
        $uploadDir = public_path($relativeDir);

        foreach ($files as $file) {
            if ($file && $file->isValid()) {
                if (!File::exists($uploadDir)) {
                    File::makeDirectory($uploadDir, 0755, true);
                }

                $filename = $prefix . '_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
                $file->move($uploadDir, $filename);
                $paths[] = $relativeDir . '/' . $filename;
            }
        }

        return $paths;
    }

    /**
     * Safely delete a physical uploaded file from disk.
     */
    private function deletePhysicalFile(?string $path): void
    {
        if (!empty($path) && !Str::startsWith($path, ['http://', 'https://'])) {
            $fullPath = public_path(ltrim($path, '/'));
            if (File::exists($fullPath)) {
                File::delete($fullPath);
            }
        }
    }
}
