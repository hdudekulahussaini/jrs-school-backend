<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CoursesOfferedItemRequest;
use App\Models\CoursesOfferedItem;
use App\Models\CoursesOfferedSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class CoursesOfferedItemController extends Controller
{
    /**
     * Display a listing of Classes and Intermediate Streams.
     */
    public function index(Request $request)
    {
        $query = CoursesOfferedItem::query();

        if ($request->filled('type') && in_array($request->type, [CoursesOfferedItem::TYPE_CLASS, CoursesOfferedItem::TYPE_STREAM], true)) {
            $query->where('type', $request->type);
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('title', 'like', "%{$search}%")
                  ->orWhere('subtitle', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $items = $query->orderBy('type', 'asc')
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->paginate(15)
            ->withQueryString();

        $totalCount = CoursesOfferedItem::count();
        $classesCount = CoursesOfferedItem::where('type', CoursesOfferedItem::TYPE_CLASS)->count();
        $streamsCount = CoursesOfferedItem::where('type', CoursesOfferedItem::TYPE_STREAM)->count();
        $activeCount = CoursesOfferedItem::where('is_active', true)->count();
        $setting = CoursesOfferedSetting::first();

        return view('admin.courses-offered.index', compact(
            'items',
            'totalCount',
            'classesCount',
            'streamsCount',
            'activeCount',
            'setting'
        ));
    }

    /**
     * Show the form for creating a new item.
     */
    public function create(Request $request)
    {
        $defaultType = in_array($request->query('type'), [CoursesOfferedItem::TYPE_CLASS, CoursesOfferedItem::TYPE_STREAM], true)
            ? $request->query('type')
            : CoursesOfferedItem::TYPE_CLASS;

        $nextClassOrder = (CoursesOfferedItem::where('type', CoursesOfferedItem::TYPE_CLASS)->max('sort_order') ?? 0) + 1;
        $nextStreamOrder = (CoursesOfferedItem::where('type', CoursesOfferedItem::TYPE_STREAM)->max('sort_order') ?? 0) + 1;
        $nextOrder = $defaultType === CoursesOfferedItem::TYPE_STREAM ? $nextStreamOrder : $nextClassOrder;

        return view('admin.courses-offered.create', compact('defaultType', 'nextOrder', 'nextClassOrder', 'nextStreamOrder'));
    }

    /**
     * Store a newly created item in storage.
     */
    public function store(CoursesOfferedItemRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->uploadImage($request->file('image'));
        }

        $data['is_active'] = $request->has('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        CoursesOfferedItem::create($data);

        flash()->success('Courses Offered item created successfully.');

        return redirect()->route('admin.courses-offered.index', ['type' => $data['type']])
            ->with('success', 'Courses Offered item created successfully.');
    }

    /**
     * Show the form for editing the specified item.
     */
    public function edit(int $id)
    {
        $item = CoursesOfferedItem::findOrFail($id);

        return view('admin.courses-offered.edit', compact('item'));
    }

    /**
     * Update the specified item in storage.
     */
    public function update(CoursesOfferedItemRequest $request, int $id)
    {
        $item = CoursesOfferedItem::findOrFail($id);
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $this->deleteLocalImage($item->image_path);
            $data['image_path'] = $this->uploadImage($request->file('image'));
        }

        $data['is_active'] = $request->has('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $item->update($data);

        flash()->success('Courses Offered item updated successfully.');

        return redirect()->route('admin.courses-offered.index', ['type' => $item->type])
            ->with('success', 'Courses Offered item updated successfully.');
    }

    /**
     * Remove the specified item from storage.
     */
    public function destroy(int $id)
    {
        $item = CoursesOfferedItem::findOrFail($id);
        $type = $item->type;

        $this->deleteLocalImage($item->image_path);
        $item->delete();

        flash()->success('Courses Offered item deleted successfully.');

        return redirect()->route('admin.courses-offered.index', ['type' => $type])
            ->with('success', 'Courses Offered item deleted successfully.');
    }

    /**
     * Toggle the active status of an item.
     */
    public function toggle(int $id)
    {
        $item = CoursesOfferedItem::findOrFail($id);
        $item->is_active = !$item->is_active;
        $item->save();

        $statusLabel = $item->is_active ? 'Active' : 'Inactive';
        flash()->success("Status for '{$item->title}' changed to {$statusLabel}.");

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'is_active' => $item->is_active,
                'message' => "Status for '{$item->title}' changed to {$statusLabel}",
            ]);
        }

        return redirect()->back()->with('success', "Status for '{$item->title}' updated to {$statusLabel}.");
    }

    /**
     * Save uploaded background image inside public/uploads/courses-offered/.
     */
    private function uploadImage($image): string
    {
        $destinationPath = public_path('uploads/courses-offered');
        if (!File::isDirectory($destinationPath)) {
            File::makeDirectory($destinationPath, 0755, true, true);
        }

        $filename = 'course_' . time() . '_' . Str::random(6) . '.' . $image->getClientOriginalExtension();
        $image->move($destinationPath, $filename);

        return 'uploads/courses-offered/' . $filename;
    }

    /**
     * Delete previously uploaded local image file if located in uploads/.
     */
    private function deleteLocalImage(?string $path): void
    {
        if (!empty($path) && Str::startsWith($path, 'uploads/') && File::exists(public_path($path))) {
            File::delete(public_path($path));
        }
    }
}
