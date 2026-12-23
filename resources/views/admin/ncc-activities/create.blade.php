@extends('admin.layout')

@section('title', 'Add NCC Activity Images')
@section('header', 'Add NCC Activity Images')

@section('content')
<div class="space-y-6 w-full max-w-4xl">

    <!-- Back Navigation -->
    <div>
        <a href="{{ route('admin.ncc-activities.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-jrs-navy transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            <span>Back to NCC Activities</span>
        </a>
    </div>

    <!-- Upload Card -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 bg-slate-50/50">
            <span class="text-[11px] font-bold text-red-600 tracking-wider uppercase font-heading">Beyond Classroom · NCC</span>
            <h3 class="font-bold text-jrs-navy font-heading text-base">Upload Multiple Activity Images</h3>
        </div>

        <form action="{{ route('admin.ncc-activities.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
            @csrf

            <!-- Multiple Image Input -->
            <div class="space-y-3">
                <label for="images" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                    Select Images <span class="text-jrs-red">*</span>
                </label>

                <label for="images" class="flex flex-col items-center justify-center w-full p-8 border-2 border-dashed {{ $errors->has('images') || $errors->has('images.*') ? 'border-jrs-red bg-red-50/40' : 'border-slate-300 bg-slate-50 hover:bg-slate-100/70' }} rounded-2xl cursor-pointer transition-colors">
                    <div class="w-12 h-12 rounded-full bg-rose-50 text-jrs-red flex items-center justify-center text-xl mb-3">
                        <i class="bi bi-images"></i>
                    </div>
                    <p class="text-sm font-bold text-jrs-navy">Click to select multiple images</p>
                    <p class="text-xs text-slate-500 mt-1">JPEG, PNG, JPG, or WEBP (max 5MB each)</p>
                    <span id="selected-count" class="mt-3 inline-flex items-center px-3 py-1 rounded-full text-[11px] font-semibold bg-white border border-slate-200 text-slate-600 hidden"></span>
                    <input type="file" name="images[]" id="images" accept=".jpeg,.jpg,.png,.webp,image/jpeg,image/png,image/webp" multiple required class="sr-only">
                </label>

                @error('images')
                    <p class="text-xs text-red-600">{{ $message }}</p>
                @enderror
                @error('images.*')
                    <p class="text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Selected Thumbnails Preview -->
            <div id="preview-grid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3 hidden"></div>

            <!-- Active Checkbox -->
            <label class="inline-flex items-center gap-2.5 cursor-pointer">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="h-4 w-4 rounded border-slate-300 text-jrs-red focus:ring-jrs-red">
                <span class="text-xs font-bold text-slate-700">Active (visible in API)</span>
            </label>

            <!-- Buttons -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.ncc-activities.index') }}" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 transition-colors">Cancel</a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-jrs-red hover:bg-red-700 text-white text-xs font-bold transition-all shadow-md shadow-red-600/20 cursor-pointer">
                    Upload Images
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('images');
    const previewGrid = document.getElementById('preview-grid');
    const selectedCount = document.getElementById('selected-count');

    if (!input || !previewGrid || !selectedCount) return;

    input.addEventListener('change', function () {
        const files = Array.from(this.files || []);
        previewGrid.textContent = '';

        if (files.length === 0) {
            previewGrid.classList.add('hidden');
            selectedCount.classList.add('hidden');
            return;
        }

        selectedCount.textContent = files.length + (files.length === 1 ? ' image selected' : ' images selected');
        selectedCount.classList.remove('hidden');
        previewGrid.classList.remove('hidden');

        files.forEach(function (file) {
            const card = document.createElement('div');
            card.className = 'rounded-xl overflow-hidden border border-slate-200 bg-slate-100 aspect-[16/10] relative shadow-2xs';

            const img = document.createElement('img');
            img.className = 'w-full h-full object-cover';
            img.alt = file.name;

            const reader = new FileReader();
            reader.onload = function (e) {
                img.src = e.target.result;
            };
            reader.readAsDataURL(file);

            card.appendChild(img);
            previewGrid.appendChild(card);
        });
    });
});
</script>
@endpush
@endsection
