@php
    $isEdit = isset($subTab);
    $currentTabId = old('event_tab_id', $isEdit ? $subTab->event_tab_id : ($selectedTabId ?? null));
    $currentName = old('name', $isEdit ? $subTab->name : '');
    $currentOrder = old('sort_order', $isEdit ? $subTab->sort_order : ($nextOrder ?? 1));
    $currentActive = old('is_active', $isEdit ? $subTab->is_active : true);
    $existingImages = $isEdit && is_array($subTab->images) ? $subTab->images : [];
    $existingVideos = $isEdit && is_array($subTab->videos) ? $subTab->videos : [];
@endphp

<!-- Basic Sub-tab Info -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="space-y-2">
        <label for="event_tab_id" class="text-sm font-medium text-slate-700">Parent Tab (Level 1) <span class="text-red-500">*</span></label>
        <select name="event_tab_id" id="event_tab_id" required class="flex h-9 w-full rounded-md border @error('event_tab_id') border-red-500 @else border-slate-200 @enderror bg-white px-3 py-1 text-sm shadow-xs focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-slate-950">
            @foreach($tabs as $t)
                <option value="{{ $t->id }}" {{ (string) $currentTabId === (string) $t->id ? 'selected' : '' }}>
                    {{ $t->name }} ({{ $t->slug }})
                </option>
            @endforeach
        </select>
        @error('event_tab_id')
            <p class="text-xs text-red-600 font-medium">{{ $message }}</p>
        @enderror
    </div>

    <div class="space-y-2">
        <label for="name" class="text-sm font-medium text-slate-700">Sub-tab Name <span class="text-red-500">*</span></label>
        <input type="text" name="name" id="name" required value="{{ $currentName }}" placeholder="e.g. Annual Sports Day" class="flex h-9 w-full rounded-md border @error('name') border-red-500 @else border-slate-200 @enderror bg-white px-3 py-1 text-sm shadow-xs focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-slate-950">
        @error('name')
            <p class="text-xs text-red-600 font-medium">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div class="space-y-2">
        <label for="sort_order" class="text-sm font-medium text-slate-700">Sort Order</label>
        <input type="number" name="sort_order" id="sort_order" min="0" value="{{ $currentOrder }}" class="flex h-9 w-full rounded-md border border-slate-200 bg-white px-3 py-1 text-sm shadow-xs focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-slate-950">
    </div>

    <div class="space-y-2">
        <label class="text-sm font-medium text-slate-700 block">Status</label>
        <label class="inline-flex items-center gap-2.5 h-9 cursor-pointer select-none">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1" {{ $currentActive ? 'checked' : '' }} class="h-4 w-4 rounded border-slate-300 text-jrs-red focus:ring-jrs-red">
            <span class="text-sm text-slate-700 font-medium">Active</span>
        </label>
    </div>
</div>

<!-- Images Section (+ Add option) -->
<div class="pt-4 border-t border-slate-100 space-y-3">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <div>
            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700">Images</h4>
            <p class="text-[11px] text-slate-400">Add as many images as needed (JPG, PNG, WEBP, SVG up to 10MB each).</p>
        </div>
        <button type="button" onclick="addImageRow()" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-indigo-200 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-semibold transition-colors cursor-pointer">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            <span>Add Image</span>
        </button>
    </div>

    @if(!empty($existingImages))
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            @foreach($existingImages as $idx => $imgPath)
                @php
                    $imgUrl = str_starts_with($imgPath, 'http') ? $imgPath : url(ltrim($imgPath, '/'));
                @endphp
                <div class="relative rounded-xl overflow-hidden aspect-video bg-slate-100 border border-slate-200 shadow-2xs">
                    <img src="{{ $imgUrl }}" alt="Event Image {{ $idx + 1 }}" class="w-full h-full object-cover">
                    <input type="hidden" name="existing_images[]" value="{{ $imgPath }}">
                    <button type="button" onclick="this.parentElement.remove()" class="absolute top-1.5 right-1.5 w-6 h-6 rounded-md bg-red-600/90 hover:bg-red-700 text-white text-xs font-bold flex items-center justify-center shadow-xs cursor-pointer" title="Remove Image">&times;</button>
                </div>
            @endforeach
        </div>
    @endif

    <div id="newImagesContainer" class="space-y-2.5"></div>

    @error('images.*')
        <p class="text-xs text-red-600 font-medium">{{ $message }}</p>
    @enderror
</div>

<!-- Videos Section (+ Add option) -->
<div class="pt-4 border-t border-slate-100 space-y-3">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <div>
            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700">Videos</h4>
            <p class="text-[11px] text-slate-400">Upload video files (MP4, WebM, MOV up to 100MB) or add video URLs.</p>
        </div>
        <div class="flex items-center gap-2">
            <button type="button" onclick="addVideoFileRow()" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold transition-colors cursor-pointer">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                <span>Add Video File</span>
            </button>
            <button type="button" onclick="addVideoUrlRow()" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-700 text-xs font-semibold transition-colors cursor-pointer">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                <span>Add Video URL</span>
            </button>
        </div>
    </div>

    @if(!empty($existingVideos))
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
            @foreach($existingVideos as $idx => $vidPath)
                @php
                    $vidUrl = str_starts_with($vidPath, 'http') ? $vidPath : url(ltrim($vidPath, '/'));
                    $ytEmbed = null;
                    if (preg_match('/(?:youtu\.be\/|youtube\.com\/(?:embed\/|v\/|watch\?v=|watch\?.+&v=))([\w-]{11})/', $vidPath, $m)) {
                        $ytEmbed = 'https://www.youtube.com/embed/' . $m[1];
                    }
                @endphp
                <div class="relative rounded-xl overflow-hidden bg-slate-950 border border-slate-200 shadow-2xs">
                    <input type="hidden" name="existing_videos[]" value="{{ $vidPath }}">
                    <button type="button" onclick="this.parentElement.remove()" class="absolute top-1.5 right-1.5 z-10 w-6 h-6 rounded-md bg-red-600/90 hover:bg-red-700 text-white text-xs font-bold flex items-center justify-center shadow-xs cursor-pointer" title="Remove Video">&times;</button>
                    <div class="aspect-video bg-black flex items-center justify-center">
                        @if($ytEmbed)
                            <iframe src="{{ $ytEmbed }}" class="w-full h-full" frameborder="0" allowfullscreen></iframe>
                        @else
                            <video controls preload="metadata" class="w-full h-full object-contain">
                                <source src="{{ $vidUrl }}">
                            </video>
                        @endif
                    </div>
                    <div class="px-2.5 py-1.5 text-[11px] text-white/80 truncate bg-slate-900">
                        {{ basename($vidPath) }}
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <div id="newVideosContainer" class="space-y-2.5"></div>

    @error('videos.*')
        <p class="text-xs text-red-600 font-medium">{{ $message }}</p>
    @enderror
    @error('video_urls.*')
        <p class="text-xs text-red-600 font-medium">{{ $message }}</p>
    @enderror
</div>

<script>
function addImageRow() {
    const container = document.getElementById('newImagesContainer');
    const row = document.createElement('div');
    row.className = 'flex items-center gap-3 p-2.5 rounded-lg border border-slate-200 bg-slate-50/70';

    const preview = document.createElement('img');
    preview.className = 'w-14 h-10 rounded object-cover border border-slate-200 bg-white hidden shrink-0';

    const input = document.createElement('input');
    input.type = 'file';
    input.name = 'images[]';
    input.accept = 'image/*';
    input.className = 'flex-1 text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-indigo-100 file:text-indigo-700 hover:file:bg-indigo-200 cursor-pointer';
    input.onchange = function () {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
            };
            reader.readAsDataURL(input.files[0]);
        }
    };

    const removeBtn = document.createElement('button');
    removeBtn.type = 'button';
    removeBtn.className = 'px-2.5 py-1 rounded-md text-xs font-semibold text-red-600 hover:bg-red-50 cursor-pointer';
    removeBtn.textContent = 'Remove';
    removeBtn.onclick = function () { row.remove(); };

    row.appendChild(preview);
    row.appendChild(input);
    row.appendChild(removeBtn);
    container.appendChild(row);
}

function addVideoFileRow() {
    const container = document.getElementById('newVideosContainer');
    const row = document.createElement('div');
    row.className = 'flex items-center gap-3 p-2.5 rounded-lg border border-slate-200 bg-slate-50/70';

    const input = document.createElement('input');
    input.type = 'file';
    input.name = 'videos[]';
    input.accept = 'video/mp4,video/webm,video/ogg,video/quicktime,video/x-matroska,video/*';
    input.className = 'flex-1 text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-rose-100 file:text-rose-700 hover:file:bg-rose-200 cursor-pointer';

    const removeBtn = document.createElement('button');
    removeBtn.type = 'button';
    removeBtn.className = 'px-2.5 py-1 rounded-md text-xs font-semibold text-red-600 hover:bg-red-50 cursor-pointer';
    removeBtn.textContent = 'Remove';
    removeBtn.onclick = function () { row.remove(); };

    row.appendChild(input);
    row.appendChild(removeBtn);
    container.appendChild(row);
}

function addVideoUrlRow() {
    const container = document.getElementById('newVideosContainer');
    const row = document.createElement('div');
    row.className = 'flex items-center gap-3 p-2.5 rounded-lg border border-slate-200 bg-slate-50/70';

    const input = document.createElement('input');
    input.type = 'url';
    input.name = 'video_urls[]';
    input.placeholder = 'https://www.youtube.com/watch?v=... or direct video URL';
    input.className = 'flex-1 h-8 rounded-md border border-slate-200 bg-white px-3 text-xs text-slate-700 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-slate-950';

    const removeBtn = document.createElement('button');
    removeBtn.type = 'button';
    removeBtn.className = 'px-2.5 py-1 rounded-md text-xs font-semibold text-red-600 hover:bg-red-50 cursor-pointer';
    removeBtn.textContent = 'Remove';
    removeBtn.onclick = function () { row.remove(); };

    row.appendChild(input);
    row.appendChild(removeBtn);
    container.appendChild(row);
}

@if(!$isEdit)
document.addEventListener('DOMContentLoaded', function () {
    addImageRow();
    addVideoFileRow();
});
@endif
</script>
