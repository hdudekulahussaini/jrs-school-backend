<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BeyondClassroom;
use App\Http\Requests\BeyondClassroomRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class BeyondClassroomController extends Controller
{
    /**
     * [READ - Index] Listing of all beyond classroom activities.
     */
    public function index(Request $request)
    {
        $query = BeyondClassroom::query();

        if ($request->filled('search')) {
            $term = $request->search;
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', "%{$term}%")
                  ->orWhere('category', 'like', "%{$term}%")
                  ->orWhere('description', 'like', "%{$term}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $activities = $query->orderBy('sort_order', 'asc')
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        $totalCount = BeyondClassroom::count();
        $activeCount = BeyondClassroom::where('is_active', true)->count();
        $inactiveCount = BeyondClassroom::where('is_active', false)->count();

        return view('admin.beyond.index', compact('activities', 'totalCount', 'activeCount', 'inactiveCount'));
    }

    /**
     * [CREATE - Form] Display form to create a new beyond classroom activity.
     */
    public function create()
    {
        $nextOrder = (BeyondClassroom::max('sort_order') ?? 0) + 1;
        return view('admin.beyond.create', compact('nextOrder'));
    }

    /**
     * [CREATE - Store] Persist a new beyond classroom activity.
     */
    public function store(BeyondClassroomRequest $request)
    {
        $validated = $request->validated();
        $validated['is_active'] = $request->has('is_active') ? $request->boolean('is_active') : true;
        $validated['sort_order'] = $request->input('sort_order', (BeyondClassroom::max('sort_order') ?? 0) + 1);
        $validated['color'] = $request->filled('color') ? $request->input('color') : '#15803d';
        $validated['icon'] = $request->filled('icon') ? $request->input('icon') : 'bi bi-trophy-fill';

        unset($validated['image'], $validated['image_url'], $validated['remove_image'], $validated['video_file'], $validated['remove_video']);

        $validated['image_path'] = $this->syncImage($request, $validated['image_path'] ?? null);
        $validated['video_url'] = $this->syncVideo($request);

        BeyondClassroom::create($validated);

        flash()->success('Beyond Classroom activity created successfully.');

        return redirect()->route('admin.beyond-classrooms.index')
            ->with('success', 'Beyond Classroom activity created successfully.');
    }

    /**
     * [READ - Show] Display activity details.
     */
    public function show($id)
    {
        $activity = BeyondClassroom::findOrFail($id);
        return view('admin.beyond.show', compact('activity'));
    }

    /**
     * [UPDATE - Form] Display edit form.
     */
    public function edit($id)
    {
        $activity = BeyondClassroom::findOrFail($id);
        return view('admin.beyond.edit', compact('activity'));
    }

    /**
     * [UPDATE - Action] Save updates to an existing activity.
     */
    public function update(BeyondClassroomRequest $request, $id)
    {
        $activity = BeyondClassroom::findOrFail($id);
        $validated = $request->validated();

        if ($request->has('is_active')) {
            $validated['is_active'] = $request->boolean('is_active');
        }
        if ($request->has('sort_order')) {
            $validated['sort_order'] = $request->input('sort_order');
        }
        $validated['color'] = $request->filled('color') ? $request->input('color') : $activity->color;
        $validated['icon'] = $request->filled('icon') ? $request->input('icon') : $activity->icon;

        unset($validated['image'], $validated['image_url'], $validated['remove_image'], $validated['video_file'], $validated['remove_video']);

        $validated['image_path'] = $this->syncImage($request, $activity->image_path);
        $validated['video_url'] = $this->syncVideo($request, $activity->video_url);

        $activity->update($validated);

        flash()->success('Beyond Classroom activity updated successfully.');

        return redirect()->route('admin.beyond-classrooms.index')
            ->with('success', 'Beyond Classroom activity updated successfully.');
    }

    /**
     * [STATUS TOGGLE] Quick switch between active and inactive.
     */
    public function toggle($id)
    {
        $activity = BeyondClassroom::findOrFail($id);
        $activity->is_active = !$activity->is_active;
        $activity->save();

        if ($activity->is_active) {
            flash()->success('Beyond Classroom status changed to Active.');
        } else {
            flash()->success('Beyond Classroom status changed to Inactive.');
        }

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'is_active' => $activity->is_active,
                'message' => 'Status changed to ' . ($activity->is_active ? 'Active' : 'Inactive')
            ]);
        }

        return redirect()->back()
            ->with('success', 'Beyond Classroom activity status changed to ' . ($activity->is_active ? 'Active' : 'Inactive') . '.');
    }

    /**
     * [DELETE] Remove activity and its uploaded asset.
     */
    public function destroy($id)
    {
        $activity = BeyondClassroom::findOrFail($id);

        $this->deleteLocalAsset($activity->image_path);
        $this->deleteLocalAsset($activity->video_url);

        $activity->delete();

        flash()->success('Beyond Classroom activity deleted successfully.');

        return redirect()->route('admin.beyond-classrooms.index')
            ->with('success', 'Beyond Classroom activity deleted successfully.');
    }

    /**
     * Handle image upload, URL fallback, or removal.
     */
    private function syncImage(BeyondClassroomRequest $request, ?string $currentPath = null): ?string
    {
        if ($request->boolean('remove_image')) {
            $this->deleteLocalAsset($currentPath);
            $currentPath = null;
        }

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            if ($file && $file->isValid()) {
                $this->deleteLocalAsset($currentPath);

                $uploadDir = public_path('uploads/beyond');
                if (!File::exists($uploadDir)) {
                    File::makeDirectory($uploadDir, 0755, true);
                }

                $filename = 'beyond_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
                $file->move($uploadDir, $filename);

                return 'uploads/beyond/' . $filename;
            }
        } elseif ($request->filled('image_url')) {
            $this->deleteLocalAsset($currentPath);
            return trim((string) $request->input('image_url'));
        }

        return $currentPath;
    }

    /**
     * Handle video file upload, YouTube/external URL, or removal.
     */
    private function syncVideo(BeyondClassroomRequest $request, ?string $currentPath = null): ?string
    {
        if ($request->boolean('remove_video')) {
            $this->deleteLocalAsset($currentPath);
            $currentPath = null;
        }

        if ($request->hasFile('video_file')) {
            $file = $request->file('video_file');
            if ($file && $file->isValid()) {
                $this->deleteLocalAsset($currentPath);

                $uploadDir = public_path('uploads/beyond/videos');
                if (!File::exists($uploadDir)) {
                    File::makeDirectory($uploadDir, 0755, true);
                }

                $filename = 'beyond_vid_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
                $file->move($uploadDir, $filename);

                return 'uploads/beyond/videos/' . $filename;
            }
        } elseif ($request->exists('video_url')) {
            $url = trim((string) $request->input('video_url', ''));
            if ($url !== '') {
                if ($url !== $currentPath) {
                    $this->deleteLocalAsset($currentPath);
                }
                return $url;
            }

            // Clearing the URL input clears external URLs while keeping uploaded files unless remove_video is checked.
            if ($currentPath && Str::startsWith($currentPath, ['http://', 'https://'])) {
                return null;
            }
        }

        return $currentPath;
    }

    /**
     * Delete a locally uploaded Beyond Classroom asset if present on disk.
     */
    private function deleteLocalAsset(?string $path): void
    {
        if (!empty($path) && Str::startsWith(ltrim($path, '/'), 'uploads/beyond/')) {
            $fullPath = public_path(ltrim($path, '/'));
            if (File::exists($fullPath)) {
                File::delete($fullPath);
            }
        }
    }
}
