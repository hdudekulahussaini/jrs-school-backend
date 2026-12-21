@extends('admin.layout')

@section('title', 'Add Courses Offered Item')
@section('header', 'Add Course Item')

@section('content')
<div class="space-y-6 w-full max-w-4xl">

    <!-- Header Navigation -->
    <div>
        <a href="{{ route('admin.courses-offered.index') }}" class="text-xs font-semibold text-slate-500 hover:text-jrs-navy inline-flex items-center gap-1 transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            <span>Back to Courses Offered</span>
        </a>
        <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-jrs-navy font-heading mt-1">Add Class or Intermediate Stream</h2>
        <p class="text-xs sm:text-sm text-slate-500">Add a row to the Classes column (e.g. Pre-Primary) or Intermediate Streams column (e.g. MPC).</p>
    </div>

    <form action="{{ route('admin.courses-offered.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- Item Details -->
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs space-y-5">
            <div class="border-b border-slate-100 pb-3">
                <h3 class="text-base font-bold text-jrs-navy font-heading">1. Item Details</h3>
                <p class="text-xs text-slate-500">Choose section type and enter label details.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Type -->
                <div>
                    <label for="type" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Section Type <span class="text-jrs-red">*</span>
                    </label>
                    <select name="type" id="type" required class="flex h-9 w-full rounded-md border {{ $errors->has('type') ? 'border-jrs-red' : 'border-slate-200' }} bg-white px-3 py-1 text-xs sm:text-sm shadow-xs focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-jrs-navy">
                        <option value="class" {{ old('type', $defaultType) === 'class' ? 'selected' : '' }}>Class (Left Column)</option>
                        <option value="stream" {{ old('type', $defaultType) === 'stream' ? 'selected' : '' }}>Intermediate Stream (Right Column)</option>
                    </select>
                    @error('type')
                        <p class="text-xs text-jrs-red mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Code -->
                <div>
                    <label for="code" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Number / Stream Code
                    </label>
                    <input type="text" name="code" id="code" value="{{ old('code') }}" placeholder="e.g. 01 or MPC" class="flex h-9 w-full rounded-md border border-slate-200 bg-white px-3 py-1 text-xs sm:text-sm shadow-xs focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-jrs-navy">
                    <span id="codeHint" class="text-[11px] text-slate-400">For Classes: 01, 02... For Streams: MPC, BiPC, CEC...</span>
                    @error('code')
                        <p class="text-xs text-jrs-red mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Title -->
                <div>
                    <label for="title" id="titleLabel" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Title / Subjects <span class="text-jrs-red">*</span>
                    </label>
                    <input type="text" name="title" id="title" value="{{ old('title') }}" required placeholder="e.g. Pre-Primary or Mathematics, Physics, Chemistry" class="flex h-9 w-full rounded-md border {{ $errors->has('title') ? 'border-jrs-red' : 'border-slate-200' }} bg-white px-3 py-1 text-xs sm:text-sm shadow-xs focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-jrs-navy">
                    @error('title')
                        <p class="text-xs text-jrs-red mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Subtitle -->
                <div>
                    <label for="subtitle" id="subtitleLabel" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Grade Pill / Subtitle
                    </label>
                    <input type="text" name="subtitle" id="subtitle" value="{{ old('subtitle') }}" placeholder="e.g. Nursery, PP1, PP2 or Engineering & Pure Sciences" class="flex h-9 w-full rounded-md border border-slate-200 bg-white px-3 py-1 text-xs sm:text-sm shadow-xs focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-jrs-navy">
                    @error('subtitle')
                        <p class="text-xs text-jrs-red mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Background Image -->
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs space-y-4">
            <div class="border-b border-slate-100 pb-3">
                <h3 class="text-base font-bold text-jrs-navy font-heading">2. Card Background Image</h3>
                <p class="text-xs text-slate-500">Subtle photo displayed behind the class or stream row.</p>
            </div>

            @include('admin.partials.image-upload', [
                'name' => 'image',
                'id' => 'image',
                'label' => 'Background Image',
                'current' => null,
            ])
        </div>

        <!-- Display & Status -->
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs space-y-4">
            <div class="border-b border-slate-100 pb-3">
                <h3 class="text-base font-bold text-jrs-navy font-heading">3. Display Order &amp; Status</h3>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center">
                <div>
                    <label for="sort_order" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Sort Order
                    </label>
                    <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $nextOrder) }}" min="0" class="flex h-9 w-full rounded-md border border-slate-200 bg-white px-3 py-1 text-xs sm:text-sm font-mono shadow-xs focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-jrs-navy">
                </div>

                <div class="pt-4 sm:pt-0">
                    <label class="flex items-center gap-3 p-3 rounded-lg border border-slate-200 hover:bg-slate-50 cursor-pointer transition-colors">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="h-4 w-4 rounded border-slate-300 text-jrs-red focus:ring-jrs-red">
                        <div class="space-y-0.5">
                            <span class="text-xs font-bold text-slate-700 block">Published / Visible</span>
                            <span class="text-[11px] text-slate-500 block">Show this item in the API response.</span>
                        </div>
                    </label>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('admin.courses-offered.index') }}" class="px-4 py-2 text-xs sm:text-sm font-semibold text-slate-700 hover:bg-slate-100 rounded-md transition-colors">
                Cancel
            </a>
            <button type="submit" class="inline-flex items-center justify-center rounded-md text-xs sm:text-sm font-semibold transition-opacity bg-jrs-red hover:opacity-95 text-white shadow-xs h-10 px-5 py-2 gap-2 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                <span>Save Item</span>
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const typeSelect = document.getElementById('type');
    const codeInput = document.getElementById('code');
    const titleInput = document.getElementById('title');
    const subtitleInput = document.getElementById('subtitle');
    const sortInput = document.getElementById('sort_order');
    const nextClassOrder = {{ (int) $nextClassOrder }};
    const nextStreamOrder = {{ (int) $nextStreamOrder }};

    function syncPlaceholders() {
        if (typeSelect.value === 'stream') {
            codeInput.placeholder = 'e.g. MPC, BiPC, MBiPC, CEC, MEC';
            titleInput.placeholder = 'e.g. Mathematics, Physics, Chemistry';
            subtitleInput.placeholder = 'e.g. Engineering & Pure Sciences';
        } else {
            codeInput.placeholder = 'e.g. 01, 02, 03';
            titleInput.placeholder = 'e.g. Pre-Primary';
            subtitleInput.placeholder = 'e.g. Nursery, PP1, PP2';
        }
    }

    typeSelect.addEventListener('change', function() {
        syncPlaceholders();
        sortInput.value = this.value === 'stream' ? nextStreamOrder : nextClassOrder;
    });

    syncPlaceholders();
});
</script>
@endpush
@endsection
