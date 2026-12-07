@php
    $isEdit = isset($activity);
    $currentImageUrl = $isEdit ? $activity->image_full_url : null;
    $currentVideoUrl = $isEdit ? $activity->video_url : null;
    $currentVideoFullUrl = $isEdit ? $activity->video_full_url : null;
    $youtubeEmbed = $isEdit ? $activity->youtube_embed_url : null;
    $videoInputVal = old('video_url', ($isEdit && $activity->is_external_video) ? $activity->video_url : '');
@endphp

<!-- 3. Image Upload Card -->
<div class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs space-y-4">
    <div class="border-b border-slate-100 pb-3">
        <h3 class="text-base font-bold text-jrs-navy font-heading">Activity Image</h3>
        <p class="text-xs text-slate-500">Upload a photograph representing this activity (optional).</p>
    </div>

    @include('admin.partials.image-upload', [
        'name' => 'image',
        'id' => 'image',
        'label' => 'Activity Photograph',
        'current' => $currentImageUrl,
        'aspect' => 'video',
        'help' => 'Supported: WEBP, JPG, PNG up to 5MB (recommended 16:9 landscape).',
    ])

    @if($currentImageUrl)
        <label class="inline-flex items-center gap-2 text-xs font-medium text-red-600 cursor-pointer select-none">
            <input type="checkbox" name="remove_image" value="1" class="h-3.5 w-3.5 rounded border-slate-300 text-red-600 focus:ring-red-600">
            <span>Remove current uploaded image</span>
        </label>
    @endif
</div>

<!-- 4. Video Upload / YouTube URL Card -->
<div class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs space-y-4">
    <div class="border-b border-slate-100 pb-3">
        <h3 class="text-base font-bold text-jrs-navy font-heading">Activity Video / YouTube URL</h3>
        <p class="text-xs text-slate-500">Add a YouTube link or upload a video file for this activity (optional).</p>
    </div>

    @if($currentVideoFullUrl)
        <div class="space-y-2.5">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-semibold text-slate-600">Current Video Preview</span>
                <label class="inline-flex items-center gap-1.5 text-xs font-medium text-red-600 cursor-pointer select-none">
                    <input type="checkbox" name="remove_video" value="1" class="h-3.5 w-3.5 rounded border-slate-300 text-red-600 focus:ring-red-600">
                    <span>Remove current video</span>
                </label>
            </div>
            <div class="max-w-md aspect-video rounded-xl overflow-hidden bg-slate-950 border border-slate-200 shadow-xs">
                @if($youtubeEmbed)
                    <iframe src="{{ $youtubeEmbed }}" class="w-full h-full" frameborder="0" allowfullscreen></iframe>
                @elseif($activity->is_external_video)
                    <div class="w-full h-full flex flex-col items-center justify-center p-4 text-center text-xs text-white/80 gap-2">
                        <span>External Video Link:</span>
                        <a href="{{ $currentVideoFullUrl }}" target="_blank" class="underline text-sky-300 break-all">{{ $currentVideoFullUrl }}</a>
                    </div>
                @else
                    <video controls preload="metadata" class="w-full h-full object-contain">
                        <source src="{{ $currentVideoFullUrl }}">
                    </video>
                @endif
            </div>
            <div class="text-[11px] text-slate-500 break-all">
                Current source: <span class="font-mono text-slate-700">{{ $currentVideoUrl }}</span>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label for="video_url" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                YouTube / Video URL <span class="text-slate-400 font-normal lowercase">(optional)</span>
            </label>
            <input type="url" name="video_url" id="video_url" value="{{ $videoInputVal }}" placeholder="https://www.youtube.com/watch?v=..." class="flex h-9 w-full rounded-md border {{ $errors->has('video_url') ? 'border-jrs-red ring-1 ring-jrs-red' : 'border-slate-200' }} bg-white px-3 py-1 text-xs sm:text-sm shadow-xs transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-jrs-navy">
            @error('video_url')
                <p class="text-xs text-jrs-red mt-1">{{ $message }}</p>
            @enderror
            <p class="text-[11px] text-slate-400 mt-1">Paste any YouTube watch/share/Shorts link or direct MP4 URL.</p>
        </div>

        <div>
            <label for="video_file" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                Or Upload Video File <span class="text-slate-400 font-normal lowercase">(optional)</span>
            </label>
            <input type="file" name="video_file" id="video_file" accept="video/mp4,video/webm,video/ogg,video/quicktime,video/x-matroska,video/*" onchange="showSelectedBeyondVideo(this)" class="block w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border file:border-slate-200 file:text-xs file:font-semibold file:bg-slate-50 file:text-slate-700 hover:file:bg-slate-100 cursor-pointer">
            <span id="selectedBeyondVideoName" class="text-[11px] text-emerald-700 font-medium hidden mt-1 block"></span>
            @error('video_file')
                <p class="text-xs text-jrs-red mt-1">{{ $message }}</p>
            @enderror
            <p class="text-[11px] text-slate-400 mt-1">Supported: MP4, WebM, OGG, MOV, MKV up to 100MB.</p>
        </div>
    </div>
</div>

<script>
function showSelectedBeyondVideo(input) {
    const el = document.getElementById('selectedBeyondVideoName');
    if (!el) return;
    if (input.files && input.files[0]) {
        el.textContent = 'Selected: ' + input.files[0].name;
        el.classList.remove('hidden');
    } else {
        el.textContent = '';
        el.classList.add('hidden');
    }
}
</script>
