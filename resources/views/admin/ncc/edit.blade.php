@extends('admin.layout')

@section('title', 'Edit NCC Wing Section')
@section('header', 'Edit NCC Wing Section')

@section('content')
@php
    $featuresList = old('features', $ncc->features ?? []);
    if (!is_array($featuresList)) {
        $featuresList = [];
    }

    $iconPresets = [
        'bi bi-people' => 'Leadership',
        'fa-solid fa-dumbbell' => 'Fitness',
        'bi bi-shield-check' => 'Civic Shield',
        'bi bi-flag' => 'Flag',
        'bi bi-award' => 'Award',
        'bi bi-trophy' => 'Trophy',
        'bi bi-heart-pulse' => 'Health',
        'bi bi-compass' => 'Discipline',
        'bi bi-star' => 'Excellence',
        'bi bi-bullseye' => 'Target',
    ];
@endphp

<div class="space-y-6 w-full max-w-4xl">

    <!-- Back Navigation -->
    <div>
        <a href="{{ route('admin.ncc.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-jrs-navy transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            <span>Back to NCC Wing Sections</span>
        </a>
    </div>

    <!-- Edit Card -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-red-600 tracking-wider uppercase font-heading">Beyond Classroom · NCC</span>
                <h3 class="font-bold text-jrs-navy font-heading text-base">Edit NCC Wing Section</h3>
            </div>
            <span class="text-xs text-slate-400">ID #{{ $ncc->id }}</span>
        </div>

        <form action="{{ route('admin.ncc.update', $ncc->id) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
            @csrf
            @method('PUT')

            <!-- Heading & Highlighted Heading -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="heading" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Heading <span class="text-jrs-red">*</span>
                    </label>
                    <input type="text" name="heading" id="heading" value="{{ old('heading', $ncc->heading) }}" required placeholder="e.g. About Our" class="w-full px-3.5 py-2 rounded-xl text-sm border {{ $errors->has('heading') ? 'border-jrs-red' : 'border-slate-200' }} focus:border-jrs-navy focus:ring-1 focus:ring-jrs-navy outline-none transition-colors text-slate-800">
                    @error('heading')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="highlighted_heading" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Highlighted Heading <span class="text-slate-400 font-normal normal-case">(Red text)</span>
                    </label>
                    <input type="text" name="highlighted_heading" id="highlighted_heading" value="{{ old('highlighted_heading', $ncc->highlighted_heading) }}" placeholder="e.g. NCC Wing" class="w-full px-3.5 py-2 rounded-xl text-sm border {{ $errors->has('highlighted_heading') ? 'border-jrs-red' : 'border-slate-200' }} focus:border-jrs-navy focus:ring-1 focus:ring-jrs-navy outline-none transition-colors text-jrs-red font-semibold">
                    @error('highlighted_heading')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Description
                </label>
                <textarea name="description" id="description" rows="4" placeholder="Enter NCC wing description..." class="w-full px-3.5 py-2.5 rounded-xl text-sm border {{ $errors->has('description') ? 'border-jrs-red' : 'border-slate-200' }} focus:border-jrs-navy focus:ring-1 focus:ring-jrs-navy outline-none transition-colors text-slate-800 leading-relaxed">{{ old('description', $ncc->description) }}</textarea>
                @error('description')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="border-t border-slate-100"></div>

            <!-- Image Upload & Optional URL -->
            <div class="space-y-4">
                @include('admin.partials.image-upload', [
                    'name' => 'image',
                    'id' => 'image',
                    'label' => 'Section Image',
                    'current' => $ncc->image_full_url,
                ])

                <div>
                    <label for="image_path" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Or Image Path / URL
                    </label>
                    <input type="text" name="image_path" id="image_path" value="{{ old('image_path', $ncc->image_path) }}" placeholder="uploads/ncc/ncc-parade.jpg or https://..." class="w-full px-3.5 py-2 rounded-xl text-xs sm:text-sm font-mono border {{ $errors->has('image_path') ? 'border-jrs-red' : 'border-slate-200' }} focus:border-jrs-navy focus:ring-1 focus:ring-jrs-navy outline-none transition-colors text-slate-700">
                    @error('image_path')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                @if($ncc->image_path)
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remove_image" value="1" class="h-4 w-4 rounded border-slate-300 text-jrs-red focus:ring-jrs-red">
                        <span class="text-xs font-semibold text-red-600">Remove current image on save</span>
                    </label>
                @endif
            </div>

            <div class="border-t border-slate-100"></div>

            <!-- Features JSON Repeater -->
            <div class="space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <span class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Features (JSON)</span>
                        <p class="text-[11px] text-slate-400 mt-0.5">Each feature stores an icon class (Bootstrap Icons / FontAwesome) and a title.</p>
                    </div>

                    <button type="button" id="add-feature-btn" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-jrs-navy hover:bg-slate-800 text-white text-xs font-bold transition-colors shadow-xs cursor-pointer shrink-0">
                        <i class="bi bi-plus-lg"></i>
                        <span>Add Feature</span>
                    </button>
                </div>

                @error('features')
                    <p class="text-xs text-red-600">{{ $message }}</p>
                @enderror
                @error('features.*.title')
                    <p class="text-xs text-red-600">{{ $message }}</p>
                @enderror

                <div id="features-container" class="space-y-3">
                    @forelse($featuresList as $index => $feature)
                        <div class="feature-item p-4 rounded-xl border border-slate-200 bg-slate-50/70 space-y-3">
                            <div class="flex items-center justify-between pb-2 border-b border-slate-200/80">
                                <span class="feature-badge-num text-[11px] font-bold text-slate-500 uppercase tracking-wider">Feature #{{ $loop->iteration }}</span>
                                <button type="button" class="remove-feature-btn text-slate-400 hover:text-red-600 text-xs font-semibold px-2 py-1 rounded-md hover:bg-red-50 transition-colors inline-flex items-center gap-1 cursor-pointer">
                                    <i class="bi bi-trash3"></i>
                                    <span>Remove</span>
                                </button>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-start">
                                <div class="md:col-span-7">
                                    <label class="block text-[11px] font-bold text-slate-700 uppercase mb-1">Feature Title *</label>
                                    <input type="text" name="features[{{ $index }}][title]" required value="{{ $feature['title'] ?? '' }}" placeholder="e.g. Leadership Development" class="feature-title-input w-full h-10 px-3 rounded-lg text-sm border border-slate-200 bg-white text-slate-800 focus:border-jrs-navy focus:outline-none">
                                </div>

                                <div class="md:col-span-5">
                                    <label class="block text-[11px] font-bold text-slate-700 uppercase mb-1">Icon Class</label>
                                    <div class="flex items-center gap-2">
                                        <div class="icon-preview-box w-10 h-10 rounded-full bg-rose-50 border border-rose-200 flex items-center justify-center text-jrs-red text-base shrink-0">
                                            <i class="{{ !empty($feature['icon']) ? $feature['icon'] : 'bi bi-check-circle' }}"></i>
                                        </div>
                                        <input type="text" name="features[{{ $index }}][icon]" value="{{ $feature['icon'] ?? 'bi bi-check-circle' }}" placeholder="bi bi-people" class="feature-icon-input w-full h-10 px-3 rounded-lg text-xs font-mono border border-slate-200 bg-white text-slate-800 focus:border-jrs-navy focus:outline-none">
                                    </div>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-1.5 pt-2 border-t border-dashed border-slate-200">
                                <span class="text-[10px] font-semibold text-slate-400 mr-1">Presets:</span>
                                @foreach($iconPresets as $presetClass => $presetLabel)
                                    <button type="button" class="preset-icon-btn px-2 py-1 rounded-md text-[11px] bg-white border border-slate-200 text-slate-600 hover:border-jrs-navy hover:text-jrs-navy transition-colors inline-flex items-center gap-1 cursor-pointer" data-icon="{{ $presetClass }}">
                                        <i class="{{ $presetClass }}"></i>
                                        <span>{{ $presetLabel }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @empty
                        <div id="no-features-msg" class="p-6 rounded-xl border border-dashed border-slate-200 text-center text-xs text-slate-400">
                            No features added yet. Click <span class="font-bold text-jrs-navy">Add Feature</span> to create one.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Form Actions -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.ncc.index') }}" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 transition-colors">Cancel</a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-jrs-red hover:bg-red-700 text-white text-xs font-bold transition-all shadow-md shadow-red-600/20 cursor-pointer">
                    Update NCC Section
                </button>
            </div>
        </form>
    </div>
</div>

<template id="feature-row-template">
    <div class="feature-item p-4 rounded-xl border border-slate-200 bg-slate-50/70 space-y-3">
        <div class="flex items-center justify-between pb-2 border-b border-slate-200/80">
            <span class="feature-badge-num text-[11px] font-bold text-slate-500 uppercase tracking-wider">Feature #</span>
            <button type="button" class="remove-feature-btn text-slate-400 hover:text-red-600 text-xs font-semibold px-2 py-1 rounded-md hover:bg-red-50 transition-colors inline-flex items-center gap-1 cursor-pointer">
                <i class="bi bi-trash3"></i>
                <span>Remove</span>
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-start">
            <div class="md:col-span-7">
                <label class="block text-[11px] font-bold text-slate-700 uppercase mb-1">Feature Title *</label>
                <input type="text" data-field="title" required value="" placeholder="e.g. Leadership Development" class="feature-title-input w-full h-10 px-3 rounded-lg text-sm border border-slate-200 bg-white text-slate-800 focus:border-jrs-navy focus:outline-none">
            </div>

            <div class="md:col-span-5">
                <label class="block text-[11px] font-bold text-slate-700 uppercase mb-1">Icon Class</label>
                <div class="flex items-center gap-2">
                    <div class="icon-preview-box w-10 h-10 rounded-full bg-rose-50 border border-rose-200 flex items-center justify-center text-jrs-red text-base shrink-0">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <input type="text" data-field="icon" value="bi bi-check-circle" placeholder="bi bi-people" class="feature-icon-input w-full h-10 px-3 rounded-lg text-xs font-mono border border-slate-200 bg-white text-slate-800 focus:border-jrs-navy focus:outline-none">
                </div>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-1.5 pt-2 border-t border-dashed border-slate-200">
            <span class="text-[10px] font-semibold text-slate-400 mr-1">Presets:</span>
            @foreach($iconPresets as $presetClass => $presetLabel)
                <button type="button" class="preset-icon-btn px-2 py-1 rounded-md text-[11px] bg-white border border-slate-200 text-slate-600 hover:border-jrs-navy hover:text-jrs-navy transition-colors inline-flex items-center gap-1 cursor-pointer" data-icon="{{ $presetClass }}">
                    <i class="{{ $presetClass }}"></i>
                    <span>{{ $presetLabel }}</span>
                </button>
            @endforeach
        </div>
    </div>
</template>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('features-container');
    const addBtn = document.getElementById('add-feature-btn');
    const template = document.getElementById('feature-row-template');

    function setIconElement(box, iconClass) {
        box.textContent = '';
        const icon = document.createElement('i');
        const cleaned = (iconClass || 'bi bi-check-circle').trim().replace(/[^a-zA-Z0-9\-\s_]/g, '');
        icon.className = cleaned || 'bi bi-check-circle';
        box.appendChild(icon);
    }

    function reindexFeatures() {
        const rows = container.querySelectorAll('.feature-item');

        rows.forEach((row, index) => {
            const badge = row.querySelector('.feature-badge-num');
            if (badge) badge.textContent = 'Feature #' + (index + 1);

            const titleInput = row.querySelector('.feature-title-input');
            const iconInput = row.querySelector('.feature-icon-input');

            if (titleInput) titleInput.name = `features[${index}][title]`;
            if (iconInput) iconInput.name = `features[${index}][icon]`;
        });

        const emptyMsg = document.getElementById('no-features-msg');
        if (rows.length === 0 && !emptyMsg) {
            const msg = document.createElement('div');
            msg.id = 'no-features-msg';
            msg.className = 'p-6 rounded-xl border border-dashed border-slate-200 text-center text-xs text-slate-400';
            msg.textContent = 'No features added yet. Click Add Feature to create one.';
            container.appendChild(msg);
        } else if (rows.length > 0 && emptyMsg) {
            emptyMsg.remove();
        }
    }

    function bindRow(row) {
        const iconInput = row.querySelector('.feature-icon-input');
        const previewBox = row.querySelector('.icon-preview-box');
        const removeBtn = row.querySelector('.remove-feature-btn');

        if (iconInput && previewBox) {
            iconInput.addEventListener('input', function () {
                setIconElement(previewBox, this.value);
            });
        }

        row.querySelectorAll('.preset-icon-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                const iconVal = this.getAttribute('data-icon');
                if (iconInput) {
                    iconInput.value = iconVal;
                    setIconElement(previewBox, iconVal);
                }
            });
        });

        if (removeBtn) {
            removeBtn.addEventListener('click', function () {
                row.remove();
                reindexFeatures();
            });
        }
    }

    container.querySelectorAll('.feature-item').forEach(bindRow);

    if (addBtn && template) {
        addBtn.addEventListener('click', function () {
            const clone = template.content.firstElementChild.cloneNode(true);
            container.appendChild(clone);
            bindRow(clone);
            reindexFeatures();
            const titleInput = clone.querySelector('.feature-title-input');
            if (titleInput) titleInput.focus();
        });
    }

    reindexFeatures();
});
</script>
@endpush
@endsection
