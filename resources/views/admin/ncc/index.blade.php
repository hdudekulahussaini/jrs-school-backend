@extends('admin.layout')

@section('title', 'NCC Wing Sections')
@section('header', 'NCC Wing')

@section('content')
<div class="space-y-6">

    <!-- Top Action Bar -->
    @if($totalCount === 0)
        <div class="flex items-center justify-end">
            <a href="{{ route('admin.ncc.create') }}" class="inline-flex items-center justify-center rounded-lg text-xs sm:text-sm font-semibold bg-jrs-red hover:bg-red-700 text-white shadow-xs h-9 px-4 py-2 gap-2 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                <span>Add NCC Section</span>
            </a>
        </div>
    @endif

    <!-- Data Table -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-2xs">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-bold text-jrs-navy font-heading text-sm sm:text-base">All NCC Wing Sections ({{ $totalCount }})</h3>
            <span class="text-xs text-slate-400">Latest first</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-slate-500 uppercase font-semibold text-[11px] tracking-wider">
                        <th class="py-3 px-4 w-14 text-center">#</th>
                        <th class="py-3 px-4 w-24 text-center">Image</th>
                        <th class="py-3 px-4 min-w-[200px]">Heading</th>
                        <th class="py-3 px-4 min-w-[220px]">Description</th>
                        <th class="py-3 px-4 min-w-[180px]">Features</th>
                        <th class="py-3 px-4 w-28 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($sections as $section)
                        @php
                            $features = is_array($section->features) ? $section->features : [];
                        @endphp
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="py-3.5 px-4 text-center font-bold text-slate-500">
                                {{ $section->id }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                @if($section->image_full_url)
                                    <div class="w-16 h-12 rounded-lg overflow-hidden border border-slate-200 bg-slate-100 mx-auto shadow-2xs">
                                        <img src="{{ $section->image_full_url }}" alt="{{ $section->heading }}" class="w-full h-full object-cover">
                                    </div>
                                @else
                                    <span class="text-slate-400 text-[11px] italic">No image</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-bold text-jrs-navy">{{ $section->heading }}</span>
                                @if($section->highlighted_heading)
                                    <span class="font-bold text-jrs-red"> {{ $section->highlighted_heading }}</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-slate-500 max-w-sm">
                                <p class="line-clamp-2">{{ $section->description ?: '—' }}</p>
                            </td>
                            <td class="py-3.5 px-4">
                                @if(count($features) > 0)
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach($features as $feature)
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-medium bg-rose-50 text-jrs-red border border-rose-100">
                                                @if(!empty($feature['icon']))
                                                    <i class="{{ $feature['icon'] }}"></i>
                                                @endif
                                                <span class="text-slate-700">{{ $feature['title'] ?? '' }}</span>
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-slate-400 italic">No features</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <div class="inline-flex items-center gap-1">
                                    <a href="{{ route('admin.ncc.edit', $section->id) }}" class="p-1.5 rounded-md text-slate-600 hover:text-jrs-navy hover:bg-slate-100 transition-colors" title="Edit NCC Section">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    <form action="{{ route('admin.ncc.destroy', $section->id) }}" method="POST" onsubmit="return confirm('Delete this NCC section?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors cursor-pointer" title="Delete NCC Section">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-slate-400 space-y-2">
                                <p>No NCC Wing sections recorded yet.</p>
                                <a href="{{ route('admin.ncc.create') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-jrs-red hover:underline">
                                    <span>Create your first NCC section</span>
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($sections->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                {{ $sections->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
