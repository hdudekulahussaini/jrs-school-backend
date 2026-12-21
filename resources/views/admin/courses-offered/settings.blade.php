@extends('admin.layout')

@section('title', 'Courses Offered Settings')
@section('header', 'Courses Offered Settings')

@section('content')
@php
    $badgePresets = [
        'bi bi-award' => 'Award',
        'bi bi-award-fill' => 'Award Fill',
        'bi bi-trophy-fill' => 'Trophy',
        'bi bi-stars' => 'Sparkles',
        'bi bi-star-fill' => 'Star',
        'bi bi-patch-check-fill' => 'Verified',
        'bi bi-rocket-takeoff-fill' => 'Rocket',
        'bi bi-lightbulb-fill' => 'Lightbulb',
        'bi bi-shield-check' => 'Shield',
    ];
    $classesPresets = [
        'bi bi-book' => 'Book',
        'bi bi-book-half' => 'Open Book',
        'bi bi-journal-bookmark-fill' => 'Journal',
        'bi bi-backpack-fill' => 'Backpack',
        'bi bi-people-fill' => 'Students',
        'bi bi-pencil-square' => 'Learning',
    ];
    $streamsPresets = [
        'bi bi-mortarboard' => 'Graduation Cap',
        'bi bi-mortarboard-fill' => 'Graduation Fill',
        'bi bi-calculator-fill' => 'Maths / MPC',
        'bi bi-heart-pulse-fill' => 'Biology / BiPC',
        'bi bi-cpu-fill' => 'STEM / MBiPC',
        'bi bi-graph-up-arrow' => 'Commerce / MEC',
    ];
    $badgeIconVal = old('badge_icon', $setting->badge_icon ?: 'bi bi-award');
    $classesIconVal = old('classes_icon', $setting->classes_icon ?: 'bi bi-book');
    $streamsIconVal = old('streams_icon', $setting->streams_icon ?: 'bi bi-mortarboard');
@endphp
<div class="space-y-6 w-full max-w-4xl">

    <!-- Header Navigation -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('admin.courses-offered.index') }}" class="text-xs font-semibold text-slate-500 hover:text-jrs-navy inline-flex items-center gap-1 transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                <span>Back to Courses Offered Items</span>
            </a>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-jrs-navy font-heading mt-1">Courses Offered Section Settings</h2>
            <p class="text-xs sm:text-sm text-slate-500">Manage the main heading, subtitle, top-right yellow badge, and column headers.</p>
        </div>
    </div>

    <form action="{{ route('admin.courses-offered.settings.update') }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- SECTION 1: Main Header -->
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs space-y-4">
            <div class="border-b border-slate-100 pb-3">
                <h3 class="text-base font-bold text-jrs-navy font-heading">1. Main Header</h3>
                <p class="text-xs text-slate-500">Displayed at the top-left of the Courses Offered panel.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="title" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Section Title <span class="text-jrs-red">*</span>
                    </label>
                    <input type="text" name="title" id="title" value="{{ old('title', $setting->title) }}" required placeholder="Courses Offered" class="flex h-9 w-full rounded-md border {{ $errors->has('title') ? 'border-jrs-red' : 'border-slate-200' }} bg-white px-3 py-1 text-xs sm:text-sm shadow-xs focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-jrs-navy">
                    @error('title')
                        <p class="text-xs text-jrs-red mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="subtitle" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Subtitle
                    </label>
                    <input type="text" name="subtitle" id="subtitle" value="{{ old('subtitle', $setting->subtitle) }}" placeholder="Every child explores, questions, creates and grows at their own pace." class="flex h-9 w-full rounded-md border border-slate-200 bg-white px-3 py-1 text-xs sm:text-sm shadow-xs focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-jrs-navy">
                    @error('subtitle')
                        <p class="text-xs text-jrs-red mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- SECTION 2: Featured Top-Right Yellow Badge -->
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs space-y-4">
            <div class="border-b border-slate-100 pb-3">
                <h3 class="text-base font-bold text-jrs-navy font-heading">2. Featured Programme Badge (Top-Right)</h3>
                <p class="text-xs text-slate-500">Highlighted yellow pill, e.g. "IIT / JEE & NEET — Foundation Programme".</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="badge_title" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Badge Title
                    </label>
                    <input type="text" name="badge_title" id="badge_title" value="{{ old('badge_title', $setting->badge_title) }}" placeholder="IIT / JEE & NEET" class="flex h-9 w-full rounded-md border border-slate-200 bg-white px-3 py-1 text-xs sm:text-sm shadow-xs focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-jrs-navy">
                </div>

                <div>
                    <label for="badge_subtitle" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Badge Subtitle
                    </label>
                    <input type="text" name="badge_subtitle" id="badge_subtitle" value="{{ old('badge_subtitle', $setting->badge_subtitle) }}" placeholder="Foundation Programme" class="flex h-9 w-full rounded-md border border-slate-200 bg-white px-3 py-1 text-xs sm:text-sm shadow-xs focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-jrs-navy">
                </div>

                <div class="sm:col-span-2 space-y-3 icon-picker-group" data-default-icon="bi bi-award">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                        <label for="badge_icon" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                            Badge Icon (Bootstrap Icon)
                        </label>
                        <span class="text-[11px] text-slate-400">Pick a quick preset or enter any Bootstrap icon class</span>
                    </div>

                    <div class="flex items-center gap-3">
                        <div id="badge_icon_preview" class="icon-preview-box w-11 h-11 rounded-xl bg-rose-50/80 border border-rose-200/80 flex items-center justify-center text-rose-600 text-xl shrink-0 shadow-2xs transition-all">
                            <i class="{{ $badgeIconVal }}"></i>
                        </div>
                        <div class="flex-1">
                            <input type="text" name="badge_icon" id="badge_icon" value="{{ $badgeIconVal }}" placeholder="bi bi-award" class="icon-input flex h-11 w-full rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-sm text-slate-800 shadow-xs transition-colors placeholder:text-slate-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-slate-900 focus-visible:border-transparent font-mono">
                        </div>
                    </div>
                    @error('badge_icon')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror

                    <div class="space-y-2 pt-1">
                        <div class="text-xs font-semibold text-slate-600 flex items-center justify-between">
                            <span>Quick Presets</span>
                            <span class="text-[11px] text-slate-400 font-normal">Click any preset to apply icon</span>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            @foreach($badgePresets as $iconClass => $iconLabel)
                                <button type="button" data-icon="{{ $iconClass }}" class="icon-preset-btn border border-slate-200 bg-white px-3 py-1.5 rounded-full text-xs font-medium text-slate-700 hover:bg-slate-50 hover:border-slate-300 transition-colors inline-flex items-center gap-1.5 cursor-pointer shadow-2xs">
                                    <i class="{{ $iconClass }} text-slate-600"></i>
                                    <span>{{ $iconLabel }}</span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- SECTION 3: Column Headers -->
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs space-y-5">
            <div class="border-b border-slate-100 pb-3">
                <h3 class="text-base font-bold text-jrs-navy font-heading">3. Column Headers</h3>
                <p class="text-xs text-slate-500">Headings and pill badges shown above the left (Classes) and right (Streams) lists.</p>
            </div>

            <!-- Left Column -->
            <div class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="classes_heading" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Classes Heading <span class="text-jrs-red">*</span>
                        </label>
                        <input type="text" name="classes_heading" id="classes_heading" value="{{ old('classes_heading', $setting->classes_heading) }}" required placeholder="CLASSES" class="flex h-9 w-full rounded-md border border-slate-200 bg-white px-3 py-1 text-xs sm:text-sm shadow-xs focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-jrs-navy">
                    </div>

                    <div>
                        <label for="classes_badge" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Classes Pill Badge
                        </label>
                        <input type="text" name="classes_badge" id="classes_badge" value="{{ old('classes_badge', $setting->classes_badge) }}" placeholder="NURSERY – GRADE 12" class="flex h-9 w-full rounded-md border border-slate-200 bg-white px-3 py-1 text-xs sm:text-sm shadow-xs focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-jrs-navy">
                    </div>
                </div>

                <div class="space-y-3 icon-picker-group" data-default-icon="bi bi-book">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                        <label for="classes_icon" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                            Classes Icon (Bootstrap Icon)
                        </label>
                        <span class="text-[11px] text-slate-400">Pick a quick preset or enter any Bootstrap icon class</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div id="classes_icon_preview" class="icon-preview-box w-11 h-11 rounded-xl bg-rose-50/80 border border-rose-200/80 flex items-center justify-center text-rose-600 text-xl shrink-0 shadow-2xs transition-all">
                            <i class="{{ $classesIconVal }}"></i>
                        </div>
                        <div class="flex-1">
                            <input type="text" name="classes_icon" id="classes_icon" value="{{ $classesIconVal }}" placeholder="bi bi-book" class="icon-input flex h-11 w-full rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-sm text-slate-800 shadow-xs transition-colors placeholder:text-slate-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-slate-900 focus-visible:border-transparent font-mono">
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        @foreach($classesPresets as $iconClass => $iconLabel)
                            <button type="button" data-icon="{{ $iconClass }}" class="icon-preset-btn border border-slate-200 bg-white px-3 py-1.5 rounded-full text-xs font-medium text-slate-700 hover:bg-slate-50 hover:border-slate-300 transition-colors inline-flex items-center gap-1.5 cursor-pointer shadow-2xs">
                                <i class="{{ $iconClass }} text-slate-600"></i>
                                <span>{{ $iconLabel }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="space-y-4 pt-4 border-t border-slate-100">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="streams_heading" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Streams Heading <span class="text-jrs-red">*</span>
                        </label>
                        <input type="text" name="streams_heading" id="streams_heading" value="{{ old('streams_heading', $setting->streams_heading) }}" required placeholder="INTERMEDIATE STREAMS" class="flex h-9 w-full rounded-md border border-slate-200 bg-white px-3 py-1 text-xs sm:text-sm shadow-xs focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-jrs-navy">
                    </div>

                    <div>
                        <label for="streams_badge" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Streams Pill Badge
                        </label>
                        <input type="text" name="streams_badge" id="streams_badge" value="{{ old('streams_badge', $setting->streams_badge) }}" placeholder="CLASSES 11–12" class="flex h-9 w-full rounded-md border border-slate-200 bg-white px-3 py-1 text-xs sm:text-sm shadow-xs focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-jrs-navy">
                    </div>
                </div>

                <div class="space-y-3 icon-picker-group" data-default-icon="bi bi-mortarboard">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                        <label for="streams_icon" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                            Streams Icon (Bootstrap Icon)
                        </label>
                        <span class="text-[11px] text-slate-400">Pick a quick preset or enter any Bootstrap icon class</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div id="streams_icon_preview" class="icon-preview-box w-11 h-11 rounded-xl bg-rose-50/80 border border-rose-200/80 flex items-center justify-center text-rose-600 text-xl shrink-0 shadow-2xs transition-all">
                            <i class="{{ $streamsIconVal }}"></i>
                        </div>
                        <div class="flex-1">
                            <input type="text" name="streams_icon" id="streams_icon" value="{{ $streamsIconVal }}" placeholder="bi bi-mortarboard" class="icon-input flex h-11 w-full rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-sm text-slate-800 shadow-xs transition-colors placeholder:text-slate-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-slate-900 focus-visible:border-transparent font-mono">
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        @foreach($streamsPresets as $iconClass => $iconLabel)
                            <button type="button" data-icon="{{ $iconClass }}" class="icon-preset-btn border border-slate-200 bg-white px-3 py-1.5 rounded-full text-xs font-medium text-slate-700 hover:bg-slate-50 hover:border-slate-300 transition-colors inline-flex items-center gap-1.5 cursor-pointer shadow-2xs">
                                <i class="{{ $iconClass }} text-slate-600"></i>
                                <span>{{ $iconLabel }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Visibility -->
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
            <label class="flex items-center gap-3 cursor-pointer">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $setting->is_active) ? 'checked' : '' }} class="h-4 w-4 rounded border-slate-300 text-jrs-red focus:ring-jrs-red">
                <div class="space-y-0.5">
                    <span class="text-xs font-bold text-slate-700 block">Section Enabled / Visible</span>
                    <span class="text-[11px] text-slate-500 block">Controls the active flag returned by GET /api/courses-offered.</span>
                </div>
            </label>
        </div>

        <!-- Save Button -->
        <div class="flex items-center justify-end gap-3 pt-2">
            <button type="submit" class="inline-flex items-center justify-center rounded-md text-xs sm:text-sm font-semibold transition-opacity bg-jrs-red hover:opacity-95 text-white shadow-xs h-10 px-5 py-2 gap-2 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                <span>Save Settings</span>
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const aliasMap = {
        'award': 'bi bi-award',
        'trophy': 'bi bi-trophy-fill',
        'sparkles': 'bi bi-stars',
        'star': 'bi bi-star-fill',
        'book': 'bi bi-book',
        'graduation-cap': 'bi bi-mortarboard-fill',
        'mortarboard': 'bi bi-mortarboard',
        'users': 'bi bi-people-fill',
        'lightbulb': 'bi bi-lightbulb-fill',
        'shield-check': 'bi bi-shield-check',
        'rocket': 'bi bi-rocket-takeoff-fill',
    };

    document.querySelectorAll('.icon-picker-group').forEach(function (group) {
        const iconInput = group.querySelector('.icon-input');
        const previewBox = group.querySelector('.icon-preview-box');
        const presetBtns = group.querySelectorAll('.icon-preset-btn');
        const defaultIcon = group.getAttribute('data-default-icon') || 'bi bi-stars';

        function updatePreview(val) {
            val = (val || '').trim();
            if (!val) {
                previewBox.innerHTML = '<i class="' + defaultIcon + '"></i>';
                presetBtns.forEach(btn => {
                    btn.classList.remove('bg-rose-50', 'border-rose-300', 'text-rose-700', 'font-semibold');
                    btn.classList.add('bg-white', 'text-slate-700');
                });
                return;
            }

            if (val.startsWith('<')) {
                previewBox.innerHTML = val;
                return;
            }

            let iconClass = val;
            if (aliasMap[val]) {
                iconClass = aliasMap[val];
            } else if (!val.includes(' ') && !val.includes('-')) {
                iconClass = 'bi bi-' + val;
            }

            previewBox.innerHTML = '<i class="' + iconClass + '"></i>';

            presetBtns.forEach(btn => {
                const dataIcon = btn.getAttribute('data-icon');
                if (dataIcon === val || dataIcon === iconClass) {
                    btn.classList.add('bg-rose-50', 'border-rose-300', 'text-rose-700', 'font-semibold');
                    btn.classList.remove('bg-white', 'text-slate-700');
                } else {
                    btn.classList.remove('bg-rose-50', 'border-rose-300', 'text-rose-700', 'font-semibold');
                    btn.classList.add('bg-white', 'text-slate-700');
                }
            });
        }

        presetBtns.forEach(btn => {
            btn.addEventListener('click', function () {
                const iconVal = this.getAttribute('data-icon');
                iconInput.value = iconVal;
                updatePreview(iconVal);
            });
        });

        if (iconInput) {
            iconInput.addEventListener('input', function () {
                updatePreview(this.value);
            });
            updatePreview(iconInput.value);
        }
    });
});
</script>
@endpush
@endsection
