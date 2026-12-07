@extends('admin.layout')

@section('title', 'Edit Admission Process Step #' . $step->step_number)
@section('header', 'Edit Admission Step')

@section('content')
<div class="space-y-6 w-full">

    <!-- Back Navigation -->
    <div>
        <a href="{{ route('admin.admission-steps.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-jrs-navy transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            <span>Back to Admission Process Steps</span>
        </a>
    </div>

    <!-- Edit Card -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-red-600 tracking-wider uppercase font-heading">Steps of Admission Process</span>
                <h3 class="font-bold text-jrs-navy font-heading text-base">Edit Step {{ $step->badge_number }}</h3>
            </div>
            <span class="text-xs text-slate-400">ID #{{ $step->id }}</span>
        </div>

        <form action="{{ route('admin.admission-steps.update', $step->id) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
            @csrf
            @method('PUT')

            <!-- Step Number -->
            <div class="max-w-xs">
                <label for="step_number" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Step Number *</label>
                <input type="number" name="step_number" id="step_number" required min="1" max="20" value="{{ old('step_number', $step->step_number) }}" class="w-full px-3.5 py-2 rounded-xl text-sm border border-slate-200 focus:border-jrs-navy focus:ring-1 focus:ring-jrs-navy outline-none transition-colors text-slate-800">
                @error('step_number') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Step Title -->
            <div>
                <label for="title" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Step Title *</label>
                <input type="text" name="title" id="title" required value="{{ old('title', $step->title) }}" placeholder="e.g. Meet The Admission Officer" class="w-full px-3.5 py-2 rounded-xl text-sm border border-slate-200 focus:border-jrs-navy focus:ring-1 focus:ring-jrs-navy outline-none transition-colors text-slate-800">
                @error('title') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Step Guidance / Description</label>
                <textarea name="description" id="description" rows="3" placeholder="e.g. Visit the school campus and meet our admission officer for guidance." class="w-full px-3.5 py-2.5 rounded-xl text-sm border border-slate-200 focus:border-jrs-navy focus:ring-1 focus:ring-jrs-navy outline-none transition-colors text-slate-800 leading-relaxed">{{ old('description', $step->description) }}</textarea>
                @error('description') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Divider -->
            <div class="border-t border-slate-100"></div>

            <!-- Step Image Upload -->
            <div class="space-y-3 pt-1">
                @include('admin.partials.image-upload', [
                    'name' => 'image',
                    'id' => 'image',
                    'label' => 'Step Image',
                    'current' => $step->image_full_url,
                ])

                @if($step->image_full_url)
                    <label class="inline-flex items-center gap-2 text-xs font-medium text-red-600 cursor-pointer select-none">
                        <input type="checkbox" name="remove_image" value="1" class="h-3.5 w-3.5 rounded border-slate-300 text-red-600 focus:ring-red-600">
                        <span>Remove current uploaded image</span>
                    </label>
                @endif

                <p class="text-[11px] text-slate-400">Accepted: JPEG, PNG, JPG, WEBP up to 5MB.</p>
            </div>

            <!-- Buttons -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.admission-steps.index') }}" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 transition-colors">Cancel</a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-jrs-red hover:bg-red-700 text-white text-xs font-bold transition-all shadow-md shadow-red-600/20">Save Changes</button>
            </div>
        </form>
    </div>
</div>
@endsection
