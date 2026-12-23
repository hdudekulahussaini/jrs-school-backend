<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\NccActivityRequest;
use App\Models\NccActivity;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class NccActivityController extends Controller
{
    /**
     * [READ - Index] Display all NCC activity images with pagination.
     */
    public function index()
    {
        $activities = NccActivity::orderBy('sort_order', 'asc')
            ->orderBy('id', 'desc')
            ->paginate(12);

        $totalCount = NccActivity::count();

        return view('admin.ncc-activities.index', compact('activities', 'totalCount'));
    }

    /**
     * [CREATE - Form] Show form to upload multiple NCC activity images.
     */
    public function create()
    {
        return view('admin.ncc-activities.create');
    }

    /**
     * [CREATE - Store] Save multiple uploaded NCC activity images.
     */
    public function store(NccActivityRequest $request)
    {
        $uploadDir = public_path('uploads/ncc-activities');
        if (!File::exists($uploadDir)) {
            File::makeDirectory($uploadDir, 0755, true);
        }

        $isActive = $request->has('is_active') ? (bool) $request->input('is_active') : false;
        $nextOrder = (NccActivity::max('sort_order') ?? 0) + 1;
        $uploadedCount = 0;

        foreach ($request->file('images', []) as $file) {
            if (!$file || !$file->isValid()) {
                continue;
            }

            $filename = 'activity_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);

            NccActivity::create([
                'image_path' => 'uploads/ncc-activities/' . $filename,
                'sort_order' => $nextOrder++,
                'is_active' => $isActive,
            ]);

            $uploadedCount++;
        }

        flash()->success($uploadedCount . ' NCC activity ' . Str::plural('image', $uploadedCount) . ' uploaded successfully.');

        return redirect()->route('admin.ncc-activities.index')
            ->with('success', $uploadedCount . ' NCC activity ' . Str::plural('image', $uploadedCount) . ' uploaded successfully.');
    }

    /**
     * [DELETE - Destroy] Delete an NCC activity image and its local file.
     */
    public function destroy($id)
    {
        $activity = NccActivity::findOrFail($id);
        $this->deleteLocalImage($activity->image_path);
        $activity->delete();

        flash()->success('NCC activity image deleted successfully.');

        return redirect()->route('admin.ncc-activities.index')
            ->with('success', 'NCC activity image deleted successfully.');
    }

    /**
     * Delete a locally stored activity image file if it exists on disk.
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
