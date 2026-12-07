@php
    $currentLink = old('link_url', isset($ticker) ? $ticker->link_url : '');
    $currentPdfUrl = isset($ticker) ? $ticker->pdf_url : null;
    $currentPdfPath = isset($ticker) ? $ticker->pdf_path : null;
@endphp

<!-- Target Click URL & Optional File Upload -->
<div class="rounded-xl border border-slate-200/80 bg-slate-50/50 p-4 sm:p-5 space-y-4">
    <div>
        <label for="link_url" class="block text-xs font-semibold text-slate-700 mb-1.5">
            Target Click URL / Web Link <span class="text-slate-400 font-normal lowercase">(optional)</span>
        </label>
        <input type="text" name="link_url" id="link_url" value="{{ $currentLink }}" placeholder="https://jrs-school.vercel.app/admissions" class="flex h-9 w-full rounded-md border {{ $errors->has('link_url') ? 'border-red-500 ring-1 ring-red-500' : 'border-slate-200' }} bg-white px-3 py-1 text-sm shadow-xs transition-colors placeholder:text-slate-400 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-slate-950">
        @error('link_url')
            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror
        <p class="text-[11px] text-slate-400 mt-1.5">If set, clicking the announcement in the marquee opens this web page.</p>
    </div>

    <div class="pt-3 border-t border-slate-200/70 space-y-2.5">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <label for="pdf_file" class="block text-xs font-semibold text-slate-700">
                Or Upload Circular / PDF / Image <span class="text-slate-400 font-normal lowercase">(optional)</span>
            </label>
            <span class="text-[11px] text-slate-400">PDF, JPG, PNG, WEBP, DOC, DOCX up to 10MB</span>
        </div>

        @if($currentPdfUrl)
            <div class="flex flex-wrap items-center justify-between gap-3 rounded-lg border border-indigo-200 bg-indigo-50/60 px-3.5 py-2.5">
                <div class="flex items-center gap-2 min-w-0">
                    <svg class="w-4 h-4 text-indigo-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    <span class="text-xs font-medium text-indigo-900 truncate">{{ basename($currentPdfPath) }}</span>
                </div>
                <div class="flex items-center gap-3 shrink-0">
                    <a href="{{ $currentPdfUrl }}" target="_blank" class="inline-flex items-center gap-1 text-xs font-semibold text-indigo-700 hover:text-indigo-900 underline">
                        View File
                    </a>
                    <label class="inline-flex items-center gap-1.5 text-xs font-medium text-red-600 cursor-pointer select-none">
                        <input type="checkbox" name="remove_pdf" value="1" class="h-3.5 w-3.5 rounded border-slate-300 text-red-600 focus:ring-red-600">
                        <span>Remove file</span>
                    </label>
                </div>
            </div>
        @endif

        <div class="flex flex-col sm:flex-row sm:items-center gap-2.5">
            <input type="file" name="pdf_file" id="pdf_file" accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx" onchange="showSelectedTickerFile(this)" class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-md file:border file:border-slate-200 file:text-xs file:font-semibold file:bg-white file:text-slate-700 hover:file:bg-slate-100 cursor-pointer">
            <span id="selectedTickerFileName" class="text-xs text-slate-500 hidden shrink-0"></span>
        </div>

        @error('pdf_file')
            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror
        <p class="text-[11px] text-slate-400">Upload a circular, notice PDF, or image attachment so the frontend receives its download/view URL (<code class="text-[10px]">pdf_url</code>).</p>
    </div>
</div>

@push('scripts')
<script>
    function showSelectedTickerFile(input) {
        const label = document.getElementById('selectedTickerFileName');
        if (!label) return;
        if (input.files && input.files[0]) {
            label.textContent = 'Selected: ' + input.files[0].name;
            label.classList.remove('hidden');
        } else {
            label.textContent = '';
            label.classList.add('hidden');
        }
    }
</script>
@endpush
