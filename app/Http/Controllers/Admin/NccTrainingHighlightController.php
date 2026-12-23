<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\NccTrainingHighlightRequest;
use App\Models\NccTrainingHighlight;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class NccTrainingHighlightController extends Controller
{
    /**
     * [READ - Index] Display all NCC training highlights ordered by sequence.
     */
    public function index()
    {
        $highlights = NccTrainingHighlight::orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->paginate(15);

        $totalCount = NccTrainingHighlight::count();

        return view('admin.ncc-training-highlights.index', compact('highlights', 'totalCount'));
    }

    /**
     * [CREATE - Form] Show form to add a new training highlight.
     */
    public function create()
    {
        $nextOrder = (NccTrainingHighlight::max('sort_order') ?? 0) + 1;

        return view('admin.ncc-training-highlights.create', compact('nextOrder'));
    }

    /**
     * [CREATE - Store] Persist a new training highlight.
     */
    public function store(NccTrainingHighlightRequest $request)
    {
        $validated = $request->validated();

        NccTrainingHighlight::create([
            'title' => $validated['title'],
            'icon' => $validated['icon'] ?? null,
            'image_path' => $this->syncImageUpload($request),
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->has('is_active') ? (bool) $request->input('is_active') : false,
        ]);

        flash()->success('Training highlight created successfully.');

        return redirect()->route('admin.ncc-training-highlights.index')
            ->with('success', 'Training highlight created successfully.');
    }

    /**
     * [UPDATE - Form] Show form to edit an existing training highlight.
     */
    public function edit($id)
    {
        $highlight = NccTrainingHighlight::findOrFail($id);

        return view('admin.ncc-training-highlights.edit', compact('highlight'));
    }

    /**
     * [UPDATE - Save] Update an existing training highlight.
     */
    public function update(NccTrainingHighlightRequest $request, $id)
    {
        $highlight = NccTrainingHighlight::findOrFail($id);
        $validated = $request->validated();

        $highlight->update([
            'title' => $validated['title'],
            'icon' => $validated['icon'] ?? null,
            'image_path' => $this->syncImageUpload($request, $highlight),
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->has('is_active') ? (bool) $request->input('is_active') : false,
        ]);

        flash()->success('Training highlight updated successfully.');

        return redirect()->route('admin.ncc-training-highlights.index')
            ->with('success', 'Training highlight updated successfully.');
    }

    /**
     * [DELETE - Destroy] Delete a training highlight and its local image file.
     */
    public function destroy($id)
    {
        $highlight = NccTrainingHighlight::findOrFail($id);
        $this->deleteLocalImage($highlight->image_path);
        $highlight->delete();

        flash()->success('Training highlight deleted successfully.');

        return redirect()->route('admin.ncc-training-highlights.index')
            ->with('success', 'Training highlight deleted successfully.');
    }

    /**
     * [UPDATE - Toggle] Toggle active/inactive status.
     */
    public function toggle($id)
    {
        $highlight = NccTrainingHighlight::findOrFail($id);
        $highlight->is_active = !$highlight->is_active;
        $highlight->save();

        flash()->success('Training highlight status updated.');

        return redirect()->route('admin.ncc-training-highlights.index');
    }

    /**
     * Handle image upload, manual image path/URL update, or removal.
     */
    private function syncImageUpload(NccTrainingHighlightRequest $request, ?NccTrainingHighlight $existing = null): ?string
    {
        $currentPath = $existing?->image_path;

        if ($request->boolean('remove_image')) {
            $this->deleteLocalImage($currentPath);
            $currentPath = null;
        }

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            if ($file && $file->isValid()) {
                $this->deleteLocalImage($currentPath);

                $uploadDir = public_path('uploads/ncc-training');
                if (!File::exists($uploadDir)) {
                    File::makeDirectory($uploadDir, 0755, true);
                }

                $filename = 'highlight_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
                $file->move($uploadDir, $filename);

                return 'uploads/ncc-training/' . $filename;
            }
        }

        if ($request->filled('image_path')) {
            $submittedPath = trim((string) $request->input('image_path'));
            if ($submittedPath !== $currentPath) {
                $this->deleteLocalImage($currentPath);
                return $submittedPath;
            }
        }

        return $currentPath;
    }

    /**
     * Delete a locally stored highlight image file if it exists on disk.
     */
    private function deleteLocalImage(?string $path): void
    {
        if (!empty($path) && !Str::startsWith($path, ['http://', 'https://'])) {
            $fullPath = public_path(ltrim($path, '/'));
            if (File::exists($fullPath)) {
                File::delete($fullPath);
            }
        }
    }
}
