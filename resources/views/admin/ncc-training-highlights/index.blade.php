@extends('admin.layout')

@section('title', 'NCC Training Highlights')
@section('header', 'Training Highlights')

@section('content')
<div class="space-y-6">

    <!-- Top Action Button -->
    <div class="flex items-center justify-end">
        <a href="{{ route('admin.ncc-training-highlights.create') }}" class="inline-flex items-center justify-center rounded-lg text-xs sm:text-sm font-semibold bg-jrs-red hover:bg-red-700 text-white shadow-xs h-9 px-4 py-2 gap-2 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            <span>Add Highlight</span>
        </a>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-2xs">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-bold text-jrs-navy font-heading text-sm sm:text-base">All Training Highlights ({{ $totalCount }})</h3>
            <span class="text-xs text-slate-400">Ordered by Sequence</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-slate-500 uppercase font-semibold text-[11px] tracking-wider">
                        <th class="py-3 px-4 w-16 text-center">Order</th>
                        <th class="py-3 px-4 w-20 text-center">Icon</th>
                        <th class="py-3 px-4 w-24 text-center">Image</th>
                        <th class="py-3 px-4 min-w-[220px]">Title</th>
                        <th class="py-3 px-4 w-28 text-center">Status</th>
                        <th class="py-3 px-4 w-28 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($highlights as $item)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="py-3.5 px-4 text-center font-bold text-jrs-navy">
                                {{ $item->sort_order }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                @if($item->icon)
                                    <div class="w-9 h-9 rounded-lg bg-rose-50 border border-rose-100 text-jrs-red flex items-center justify-center text-base mx-auto">
                                        <i class="{{ $item->icon }}"></i>
                                    </div>
                                @else
                                    <span class="text-slate-400 text-[11px] italic">—</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                @if($item->image_full_url)
                                    <div class="w-16 h-12 rounded-lg overflow-hidden border border-slate-200 bg-slate-100 mx-auto shadow-2xs">
                                        <img src="{{ $item->image_full_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover">
                                    </div>
                                @else
                                    <span class="text-slate-400 text-[11px] italic">No image</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 font-bold text-slate-800">
                                {{ $item->title }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <form action="{{ route('admin.ncc-training-highlights.toggle', $item->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold border transition-colors cursor-pointer {{ $item->is_active ? 'bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-100' : 'bg-slate-100 text-slate-500 border-slate-200 hover:bg-slate-200' }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $item->is_active ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                        {{ $item->is_active ? 'Active' : 'Inactive' }}
                                    </button>
                                </form>
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <div class="inline-flex items-center gap-1">
                                    <a href="{{ route('admin.ncc-training-highlights.edit', $item->id) }}" class="p-1.5 rounded-md text-slate-600 hover:text-jrs-navy hover:bg-slate-100 transition-colors" title="Edit Highlight">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    <form action="{{ route('admin.ncc-training-highlights.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Delete this training highlight?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors cursor-pointer" title="Delete Highlight">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-slate-400">
                                No training highlights recorded yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($highlights->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                {{ $highlights->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
