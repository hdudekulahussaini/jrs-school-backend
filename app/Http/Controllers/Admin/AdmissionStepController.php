<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdmissionStepRequest;
use App\Models\AdmissionStep;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class AdmissionStepController extends Controller
{
    /**
     * [READ - Index] Listing of all Admission Process steps.
     */
    public function index(Request $request)
    {
        $query = AdmissionStep::query();

        if ($request->filled('search')) {
            $term = $request->search;
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', "%{$term}%")
                  ->orWhere('description', 'like', "%{$term}%")
                  ->orWhere('step_number', 'like', "%{$term}%");
            });
        }

        $steps = $query->orderBy('step_number', 'asc')
            ->paginate(15)
            ->withQueryString();

        $totalCount = AdmissionStep::count();

        return view('admin.admission-steps.index', compact('steps', 'totalCount'));
    }

    /**
     * [CREATE - Form] Display form to create a new step.
     */
    public function create()
    {
        $nextStep = (AdmissionStep::max('step_number') ?? 0) + 1;
        return view('admin.admission-steps.create', compact('nextStep'));
    }

    /**
     * [CREATE - Store] Persist a new step.
     */
    public function store(AdmissionStepRequest $request)
    {
        $validated = $request->validated();
        unset($validated['image'], $validated['remove_image']);
        $validated['image_path'] = $this->syncImageUpload($request);

        AdmissionStep::create($validated);

        flash()->success('Admission process step created successfully.');

        return redirect()->route('admin.admission-steps.index')
            ->with('success', 'Admission process step created successfully.');
    }

    /**
     * Redirect show action to edit.
     */
    public function show($id)
    {
        return redirect()->route('admin.admission-steps.edit', $id);
    }

    /**
     * [UPDATE - Form] Display edit form.
     */
    public function edit($id)
    {
        $step = AdmissionStep::findOrFail($id);
        return view('admin.admission-steps.edit', compact('step'));
    }

    /**
     * [UPDATE - Save] Update step.
     */
    public function update(AdmissionStepRequest $request, $id)
    {
        $step = AdmissionStep::findOrFail($id);
        $validated = $request->validated();
        unset($validated['image'], $validated['remove_image']);
        $validated['image_path'] = $this->syncImageUpload($request, $step);

        $step->update($validated);

        flash()->success('Admission process step updated successfully.');

        return redirect()->route('admin.admission-steps.index')
            ->with('success', 'Admission process step updated successfully.');
    }

    /**
     * [DELETE] Remove step.
     */
    public function destroy($id)
    {
        $step = AdmissionStep::findOrFail($id);
        $this->deleteLocalImage($step->image_path);
        $step->delete();

        flash()->success('Admission process step deleted successfully.');

        return redirect()->route('admin.admission-steps.index')
            ->with('success', 'Admission process step deleted successfully.');
    }

    /**
     * Handle optional image upload or removal for an admission step.
     */
    private function syncImageUpload(AdmissionStepRequest $request, ?AdmissionStep $existing = null): ?string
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

                $uploadDir = public_path('uploads/admission-steps');
                if (!File::exists($uploadDir)) {
                    File::makeDirectory($uploadDir, 0755, true);
                }

                $filename = 'step_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
                $file->move($uploadDir, $filename);

                return 'uploads/admission-steps/' . $filename;
            }
        }

        return $currentPath;
    }

    /**
     * Delete a locally stored step image file if it exists on disk.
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
