@extends('admin.layout')

@section('title', 'JRS Schools Events - Sub-tabs & Media')
@section('header', 'Events Page — Sub-tabs & Media (Level 2 & 3)')

@section('content')
<div class="space-y-6">

    <!-- Top Actions -->
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-lg font-bold text-slate-900 font-heading">Sub-tabs, Images & Videos</h2>
            <p class="text-xs text-slate-500 mt-0.5">Manage Sub-tabs along with multiple images and videos in one place.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.event-tabs.index') }}" class="inline-flex items-center justify-center rounded-lg text-xs sm:text-sm font-semibold border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 shadow-xs h-9 px-4 py-2 gap-2 transition-colors">
                <span>&larr; Level 1 Tabs</span>
            </a>
            <a href="{{ route('admin.event-sub-tabs.create', request()->only('tab_id')) }}" class="inline-flex items-center justify-center rounded-lg text-xs sm:text-sm font-semibold bg-jrs-red hover:bg-red-700 text-white shadow-xs h-9 px-4 py-2 gap-2 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                <span>Add Sub-tab</span>
            </a>
        </div>
    </div>

    <!-- Toolbar: Filter by Tab & Search -->
    <div class="flex flex-wrap items-center justify-between gap-3">
        <form action="{{ route('admin.event-sub-tabs.index') }}" method="GET" class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
            <select name="tab_id" onchange="this.form.submit()" class="h-9 rounded-md border border-slate-200 bg-white px-3 text-xs sm:text-sm text-slate-700 shadow-xs focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-slate-950">
                <option value="">All Level 1 Tabs</option>
                @foreach($tabs as $t)
                    <option value="{{ $t->id }}" {{ (string) request('tab_id') === (string) $t->id ? 'selected' : '' }}>
                        {{ $t->name }} ({{ $t->slug }})
                    </option>
                @endforeach
            </select>

            <div class="relative w-full sm:w-64">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search sub-tab name..." class="flex h-9 w-full rounded-md border border-slate-200 bg-white pl-9 pr-3 py-1 text-xs sm:text-sm shadow-xs transition-colors placeholder:text-slate-400 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-slate-950">
            </div>

            @if(request('search') || request('tab_id'))
                <a href="{{ route('admin.event-sub-tabs.index') }}" class="inline-flex items-center justify-center rounded-md text-xs font-medium border border-slate-200 bg-white px-2.5 h-9 text-slate-600 hover:bg-slate-50 transition-colors">
                    Reset
                </a>
            @endif
        </form>
        <span class="text-xs text-slate-500 font-medium hidden sm:inline-block">Total: {{ $totalCount }} sub-tabs</span>
    </div>

    <!-- Single Table for Level 2 & 3 -->
    <div class="rounded-xl border border-slate-200 bg-white shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full caption-bottom text-sm text-left">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50/75 text-slate-500 font-medium text-xs">
                        <th class="h-10 px-4 w-20 text-center">Order</th>
                        <th class="h-10 px-4 min-w-[180px]">Tab (Level 1)</th>
                        <th class="h-10 px-4 min-w-[200px]">Sub-tab Name</th>
                        <th class="h-10 px-4 w-28 text-center">Images</th>
                        <th class="h-10 px-4 w-28 text-center">Videos</th>
                        <th class="h-10 px-4 w-28 text-center">Status</th>
                        <th class="h-10 px-4 w-28 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($subTabs as $subTab)
                        @php
                            $imageCount = is_array($subTab->images) ? count($subTab->images) : 0;
                            $videoCount = is_array($subTab->videos) ? count($subTab->videos) : 0;
                        @endphp
                        <tr class="transition-colors hover:bg-slate-50/60">
                            <td class="p-4 align-middle text-center font-mono text-xs text-slate-500">
                                #{{ $subTab->sort_order }}
                            </td>
                            <td class="p-4 align-middle">
                                <div class="text-xs font-semibold text-slate-800">{{ $subTab->tab->name ?? '—' }}</div>
                                @if($subTab->tab)
                                    <span class="text-[11px] font-mono text-slate-400">{{ $subTab->tab->slug }}</span>
                                @endif
                            </td>
                            <td class="p-4 align-middle font-semibold text-slate-900 font-heading">
                                {{ $subTab->name }}
                            </td>
                            <td class="p-4 align-middle text-center">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                    {{ $imageCount }} {{ $imageCount === 1 ? 'Image' : 'Images' }}
                                </span>
                            </td>
                            <td class="p-4 align-middle text-center">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                    {{ $videoCount }} {{ $videoCount === 1 ? 'Video' : 'Videos' }}
                                </span>
                            </td>
                            <td class="p-4 align-middle text-center">
                                <form action="{{ route('admin.event-sub-tabs.toggle', $subTab->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold cursor-pointer transition-colors {{ $subTab->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100' : 'bg-slate-100 text-slate-500 border border-slate-200 hover:bg-slate-200' }}">
                                        {{ $subTab->is_active ? 'Active' : 'Inactive' }}
                                    </button>
                                </form>
                            </td>
                            <td class="p-4 align-middle text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('admin.event-sub-tabs.edit', $subTab->id) }}" class="p-1.5 text-slate-500 hover:text-slate-900 hover:bg-slate-100 rounded-md transition-colors" title="Edit Sub-tab & Media">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    </a>
                                    <form action="{{ route('admin.event-sub-tabs.destroy', $subTab->id) }}" method="POST" onsubmit="return confirm('Delete this sub-tab and all of its images and videos?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-md transition-colors" title="Delete Sub-tab">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-8 text-center text-slate-500 text-sm">
                                No sub-tabs found. Click "Add Sub-tab" to add a sub-tab with images and videos.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($subTabs->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $subTabs->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
