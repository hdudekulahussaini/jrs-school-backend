@extends('admin.layout')

@section('title', 'Add Event Tab')
@section('header', 'New Event Tab (Level 1)')

@section('content')
<div class="space-y-6 w-full max-w-2xl mx-auto">

    <!-- Breadcrumb -->
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-2 text-sm text-slate-500">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-slate-900 transition-colors">Dashboard</a>
            <span>/</span>
            <a href="{{ route('admin.event-tabs.index') }}" class="hover:text-slate-900 transition-colors">Event Tabs</a>
            <span>/</span>
            <span class="text-slate-900 font-medium">New Tab</span>
        </div>
        <a href="{{ route('admin.event-tabs.index') }}" class="inline-flex items-center justify-center rounded-md text-xs font-medium border border-slate-200 bg-white px-3 h-8 text-slate-700 hover:bg-slate-50 transition-colors">
            &larr; Back to list
        </a>
    </div>

    <!-- Main Card -->
    <div class="rounded-xl border border-slate-200 bg-white shadow-xs">
        <div class="p-6 border-b border-slate-100">
            <h3 class="text-lg font-semibold leading-none tracking-tight text-slate-900 font-heading">Create Tab</h3>
        </div>

        <form action="{{ route('admin.event-tabs.store') }}" method="POST" class="p-6 space-y-5">
            @csrf

            <div class="space-y-2">
                <label for="name" class="text-sm font-medium text-slate-700">Tab Name <span class="text-red-500">*</span></label>
                <input type="text" name="name" id="name" required value="{{ old('name') }}" placeholder="e.g. Sports Events, Cultural Events" class="flex h-9 w-full rounded-md border @error('name') border-red-500 @else border-slate-200 @enderror bg-white px-3 py-1 text-sm shadow-xs focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-slate-950">
                @error('name')
                    <p class="text-xs text-red-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div class="space-y-2">
                <label for="slug" class="text-sm font-medium text-slate-700">Slug <span class="text-xs text-slate-400 font-normal">(auto-generated if left blank)</span></label>
                <input type="text" name="slug" id="slug" value="{{ old('slug') }}" placeholder="e.g. sports-events" class="flex h-9 w-full rounded-md border @error('slug') border-red-500 @else border-slate-200 @enderror bg-white px-3 py-1 text-sm font-mono shadow-xs focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-slate-950">
                @error('slug')
                    <p class="text-xs text-red-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-2">
                    <label for="sort_order" class="text-sm font-medium text-slate-700">Sort Order</label>
                    <input type="number" name="sort_order" id="sort_order" min="0" value="{{ old('sort_order', $nextOrder) }}" class="flex h-9 w-full rounded-md border border-slate-200 bg-white px-3 py-1 text-sm shadow-xs focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-slate-950">
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-medium text-slate-700 block">Status</label>
                    <label class="inline-flex items-center gap-2.5 h-9 cursor-pointer select-none">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="h-4 w-4 rounded border-slate-300 text-jrs-red focus:ring-jrs-red">
                        <span class="text-sm text-slate-700 font-medium">Active</span>
                    </label>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2">
                <a href="{{ route('admin.event-tabs.index') }}" class="px-4 py-2 rounded-lg text-xs font-semibold text-slate-600 border border-slate-200 bg-white hover:bg-slate-50 transition-colors">
                    Cancel
                </a>
                <button type="submit" class="px-5 py-2 rounded-lg text-xs font-semibold bg-jrs-red hover:bg-red-700 text-white shadow-xs transition-colors cursor-pointer">
                    Save Tab
                </button>
            </div>
        </form>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const nameInput = document.getElementById('name');
    const slugInput = document.getElementById('slug');
    let slugEditedManually = slugInput.value.trim().length > 0;

    slugInput.addEventListener('input', function () {
        slugEditedManually = slugInput.value.trim().length > 0;
    });

    nameInput.addEventListener('input', function () {
        if (!slugEditedManually) {
            slugInput.value = nameInput.value
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');
        }
    });
});
</script>
@endsection
