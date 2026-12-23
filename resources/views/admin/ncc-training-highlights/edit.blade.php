@extends('admin.layout')

@section('title', 'Edit Training Highlight')
@section('header', 'Edit Training Highlight')

@section('content')
@php
    $iconPresets = [
        'bi bi-bullseye' => 'Drill / Target',
        'bi bi-activity' => 'Endurance',
        'fa-solid fa-mountain' => 'Obstacle',
        'bi bi-people' => 'Teamwork',
        'bi bi-award' => 'Leadership',
        'fa-solid fa-leaf' => 'Social Service',
        'bi bi-shield-check' => 'Discipline',
        'bi bi-flag' => 'Flag',
        'bi bi-heart-pulse' => 'Fitness',
        'bi bi-trophy' => 'Achievement',
    ];
    $iconVal = old('icon', $highlight->icon ?: 'bi bi-bullseye');
@endphp

<div class="space-y-6 w-full max-w-4xl">

    <!-- Back Navigation -->
    <div>
        <a href="{{ route('admin.ncc-training-highlights.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-jrs-navy transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            <span>Back to Training Highlights</span>
        </a>
    </div>

    <!-- Edit Card -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-red-600 tracking-wider uppercase font-heading">Beyond Classroom · NCC</span>
                <h3 class="font-bold text-jrs-navy font-heading text-base">Edit Training Highlight</h3>
            </div>
            <span class="text-xs text-slate-400">ID #{{ $highlight->id }}</span>
        </div>

        <form action="{{ route('admin.ncc-training-highlights.update', $highlight->id) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
            @csrf
            @method('PUT')

            <!-- Title & Sort Order -->
            <div class="grid grid-cols-1 sm:grid-cols-12 gap-4">
                <div class="sm:col-span-9">
                    <label for="title" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Title <span class="text-jrs-red">*</span>
                    </label>
                    <input type="text" name="title" id="title" value="{{ old('title', $highlight->title) }}" required placeholder="e.g. Drill & Parade Training" class="w-full px-3.5 py-2 rounded-xl text-sm border {{ $errors->has('title') ? 'border-jrs-red' : 'border-slate-200' }} focus:border-jrs-navy focus:ring-1 focus:ring-jrs-navy outline-none transition-colors text-slate-800">
                    @error('title')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="sm:col-span-3">
                    <label for="sort_order" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Sort Order
                    </label>
                    <input type="number" name="sort_order" id="sort_order" min="0" max="999" value="{{ old('sort_order', $highlight->sort_order) }}" class="w-full px-3.5 py-2 rounded-xl text-sm border border-slate-200 focus:border-jrs-navy focus:ring-1 focus:ring-jrs-navy outline-none transition-colors text-slate-800">
                    @error('sort_order')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Icon Class Picker -->
            <div class="space-y-3">
                <label for="icon" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                    Icon Class (Bootstrap Icons / FontAwesome)
                </label>

                <div class="flex items-center gap-3">
                    <div id="icon-preview-box" class="w-11 h-11 rounded-xl bg-rose-50 border border-rose-200 flex items-center justify-center text-jrs-red text-xl shrink-0">
                        <i class="{{ $iconVal }}"></i>
                    </div>
                    <input type="text" name="icon" id="icon" value="{{ $iconVal }}" placeholder="bi bi-bullseye" class="w-full px-3.5 py-2 rounded-xl text-xs sm:text-sm font-mono border border-slate-200 focus:border-jrs-navy focus:ring-1 focus:ring-jrs-navy outline-none transition-colors text-slate-800">
                </div>
                @error('icon')
                    <p class="text-xs text-red-600">{{ $message }}</p>
                @enderror

                <div class="flex flex-wrap gap-1.5">
                    @foreach($iconPresets as $presetClass => $presetLabel)
                        <button type="button" class="preset-icon-btn px-2.5 py-1 rounded-lg text-[11px] bg-white border border-slate-200 text-slate-600 hover:border-jrs-navy hover:text-jrs-navy transition-colors inline-flex items-center gap-1.5 cursor-pointer" data-icon="{{ $presetClass }}">
                            <i class="{{ $presetClass }}"></i>
                            <span>{{ $presetLabel }}</span>
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="border-t border-slate-100"></div>

            <!-- Background / Hover Image -->
            <div class="space-y-4">
                @include('admin.partials.image-upload', [
                    'name' => 'image',
                    'id' => 'image',
                    'label' => 'Card Background / Hover Image',
                    'current' => $highlight->image_full_url,
                ])

                <div>
                    <label for="image_path" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Or Image Path / URL
                    </label>
                    <input type="text" name="image_path" id="image_path" value="{{ old('image_path', $highlight->image_path) }}" placeholder="uploads/ncc-training/drill.jpg or https://..." class="w-full px-3.5 py-2 rounded-xl text-xs sm:text-sm font-mono border {{ $errors->has('image_path') ? 'border-jrs-red' : 'border-slate-200' }} focus:border-jrs-navy focus:ring-1 focus:ring-jrs-navy outline-none transition-colors text-slate-700">
                    @error('image_path')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                @if($highlight->image_path)
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remove_image" value="1" class="h-4 w-4 rounded border-slate-300 text-jrs-red focus:ring-jrs-red">
                        <span class="text-xs font-semibold text-red-600">Remove current image on save</span>
                    </label>
                @endif
            </div>

            <!-- Active Status -->
            <label class="inline-flex items-center gap-2.5 cursor-pointer pt-1">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $highlight->is_active) ? 'checked' : '' }} class="h-4 w-4 rounded border-slate-300 text-jrs-red focus:ring-jrs-red">
                <span class="text-xs font-bold text-slate-700">Active (visible in API)</span>
            </label>

            <!-- Buttons -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.ncc-training-highlights.index') }}" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 transition-colors">Cancel</a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-jrs-red hover:bg-red-700 text-white text-xs font-bold transition-all shadow-md shadow-red-600/20 cursor-pointer">
                    Update Highlight
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const iconInput = document.getElementById('icon');
    const previewBox = document.getElementById('icon-preview-box');

    function setIcon(val) {
        previewBox.textContent = '';
        const i = document.createElement('i');
        const cleaned = (val || 'bi bi-bullseye').trim().replace(/[^a-zA-Z0-9\-\s_]/g, '');
        i.className = cleaned || 'bi bi-bullseye';
        previewBox.appendChild(i);
    }

    if (iconInput) {
        iconInput.addEventListener('input', function () {
            setIcon(this.value);
        });
    }

    document.querySelectorAll('.preset-icon-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const val = this.getAttribute('data-icon');
            iconInput.value = val;
            setIcon(val);
        });
    });
});
</script>
@endpush
@endsection
