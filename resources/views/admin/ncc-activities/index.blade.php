@extends('admin.layout')

@section('title', 'NCC Activities')
@section('header', 'NCC Activities')

@section('content')
<div class="space-y-6">

    <!-- Top Action Button -->
    <div class="flex items-center justify-end">
        <a href="{{ route('admin.ncc-activities.create') }}" class="inline-flex items-center justify-center rounded-lg text-xs sm:text-sm font-semibold bg-jrs-red hover:bg-red-700 text-white shadow-xs h-9 px-4 py-2 gap-2 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            <span>Add Images</span>
        </a>
    </div>

    <!-- Gallery Grid -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-2xs">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-bold text-jrs-navy font-heading text-sm sm:text-base">Glimpses of NCC Activities ({{ $totalCount }})</h3>
            <span class="text-xs text-slate-400">Page {{ $activities->currentPage() }} of {{ $activities->lastPage() }}</span>
        </div>

        <div class="p-5">
            @if($activities->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach($activities as $activity)
                        <div class="group relative rounded-xl border border-slate-200 bg-white p-2 shadow-2xs overflow-hidden">
                            <div class="aspect-[16/10] w-full rounded-lg overflow-hidden bg-slate-100">
                                @if($activity->image_full_url)
                                    <img src="{{ $activity->image_full_url }}" alt="NCC Activity #{{ $activity->id }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-slate-400 text-xs italic">
                                        No image
                                    </div>
                                @endif
                            </div>

                            <div class="flex items-center justify-between pt-2.5 px-1">
                                <span class="text-[11px] font-semibold text-slate-500">#{{ $activity->id }}</span>
                                <form action="{{ route('admin.ncc-activities.destroy', $activity->id) }}" method="POST" onsubmit="return confirm('Delete this NCC activity image?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-semibold text-red-600 bg-red-50 hover:bg-red-100 border border-red-200 transition-colors cursor-pointer" title="Delete Image">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        <span>Delete</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="py-12 text-center text-slate-400 text-xs space-y-2">
                    <p>No NCC activity images uploaded yet.</p>
                    <a href="{{ route('admin.ncc-activities.create') }}" class="inline-flex items-center gap-1 text-jrs-red font-semibold hover:underline">
                        Upload multiple images
                    </a>
                </div>
            @endif
        </div>

        @if($activities->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                {{ $activities->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
