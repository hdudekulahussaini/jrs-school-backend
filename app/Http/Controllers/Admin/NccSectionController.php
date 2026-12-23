<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\NccSectionRequest;
use App\Models\NccSection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class NccSectionController extends Controller
{
    /**
     * [READ - Index] Display all NCC Wing section records in a table.
     */
    public function index()
    {
        $sections = NccSection::orderBy('id', 'desc')
            ->paginate(10);

        $totalCount = NccSection::count();

        return view('admin.ncc.index', compact('sections', 'totalCount'));
    }

    /**
     * [CREATE - Form] Show form to create a new NCC Wing section.
     */
    public function create()
    {
        if (NccSection::exists()) {
            flash()->warning('An NCC Wing section already exists. Edit or delete it first.');

            return redirect()->route('admin.ncc.index');
        }

        $ncc = new NccSection([
            'heading' => '',
            'highlighted_heading' => '',
            'description' => '',
            'image_path' => null,
            'features' => [],
        ]);

        return view('admin.ncc.create', compact('ncc'));
    }

    /**
     * [CREATE - Store] Persist a newly created NCC Wing section.
     */
    public function store(NccSectionRequest $request)
    {
        if (NccSection::exists()) {
            flash()->warning('An NCC Wing section already exists. Edit or delete it first.');

            return redirect()->route('admin.ncc.index');
        }

        $validated = $request->validated();

        $data = [
            'heading' => $validated['heading'],
            'highlighted_heading' => $validated['highlighted_heading'] ?? null,
            'description' => $validated['description'] ?? null,
            'image_path' => $this->syncImageUpload($request),
            'features' => array_values($validated['features'] ?? []),
        ];

        NccSection::create($data);

        flash()->success('NCC Wing section created successfully.');

        return redirect()->route('admin.ncc.index')
            ->with('success', 'NCC Wing section created successfully.');
    }

    /**
     * [UPDATE - Form] Show form to edit an existing NCC Wing section.
     */
    public function edit($id)
    {
        $ncc = NccSection::findOrFail($id);

        return view('admin.ncc.edit', compact('ncc'));
    }

    /**
     * [UPDATE - Save] Update an existing NCC Wing section.
     */
    public function update(NccSectionRequest $request, $id)
    {
        $ncc = NccSection::findOrFail($id);
        $validated = $request->validated();

        $data = [
            'heading' => $validated['heading'],
            'highlighted_heading' => $validated['highlighted_heading'] ?? null,
            'description' => $validated['description'] ?? null,
            'image_path' => $this->syncImageUpload($request, $ncc),
            'features' => array_values($validated['features'] ?? []),
        ];

        $ncc->update($data);

        flash()->success('NCC Wing section updated successfully.');

        return redirect()->route('admin.ncc.index')
            ->with('success', 'NCC Wing section updated successfully.');
    }

    /**
     * [DELETE - Destroy] Delete an NCC Wing section and its local image file.
     */
    public function destroy($id)
    {
        $ncc = NccSection::findOrFail($id);
        $this->deleteLocalImage($ncc->image_path);
        $ncc->delete();

        flash()->success('NCC Wing section deleted successfully.');

        return redirect()->route('admin.ncc.index')
            ->with('success', 'NCC Wing section deleted successfully.');
    }

    /**
     * Handle image upload, manual image path/URL update, or removal.
     */
    private function syncImageUpload(NccSectionRequest $request, ?NccSection $existing = null): ?string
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

                $uploadDir = public_path('uploads/ncc');
                if (!File::exists($uploadDir)) {
                    File::makeDirectory($uploadDir, 0755, true);
                }

                $filename = 'ncc_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
                $file->move($uploadDir, $filename);

                return 'uploads/ncc/' . $filename;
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
     * Delete a locally stored NCC image file if it exists on disk.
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
