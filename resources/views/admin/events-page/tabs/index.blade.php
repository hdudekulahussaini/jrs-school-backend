@extends('admin.layout')

@section('title', 'JRS Schools Events - Tabs')
@section('header', 'Events Page — Tabs (Level 1)')

@section('content')
<div class="space-y-6">

    <!-- Top Actions -->
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-lg font-bold text-slate-900 font-heading">JRS Schools — Level 1 Tabs</h2>
            <p class="text-xs text-slate-500 mt-0.5">Manage main tabs with slug, sort order, and active status.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.event-sub-tabs.index') }}" class="inline-flex items-center justify-center rounded-lg text-xs sm:text-sm font-semibold border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 shadow-xs h-9 px-4 py-2 gap-2 transition-colors">
                <span>All Sub-tabs & Media</span>
            </a>
            <a href="{{ route('admin.event-tabs.create') }}" class="inline-flex items-center justify-center rounded-lg text-xs sm:text-sm font-semibold bg-jrs-red hover:bg-red-700 text-white shadow-xs h-9 px-4 py-2 gap-2 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                <span>Add Tab</span>
            </a>
        </div>
    </div>

    <!-- Toolbar: Search -->
    <div class="flex items-center justify-between gap-3">
        <form action="{{ route('admin.event-tabs.index') }}" method="GET" class="flex items-center gap-2 w-full sm:w-80">
            <div class="relative w-full">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search tabs by name or slug..." class="flex h-9 w-full rounded-md border border-slate-200 bg-white pl-9 pr-3 py-1 text-xs sm:text-sm shadow-xs transition-colors placeholder:text-slate-400 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-slate-950">
            </div>
            @if(request('search'))
                <a href="{{ route('admin.event-tabs.index') }}" class="inline-flex items-center justify-center rounded-md text-xs font-medium border border-slate-200 bg-white px-2.5 h-9 text-slate-600 hover:bg-slate-50 transition-colors">
                    Reset
                </a>
            @endif
        </form>
        <span class="text-xs text-slate-500 font-medium hidden sm:inline-block">Total: {{ $totalCount }} tabs</span>
    </div>

    <!-- Tabs Table -->
    <div class="rounded-xl border border-slate-200 bg-white shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full caption-bottom text-sm text-left">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50/75 text-slate-500 font-medium text-xs">
                        <th class="h-10 px-4 w-20 text-center">Order</th>
                        <th class="h-10 px-4 min-w-[200px]">Tab Name</th>
                        <th class="h-10 px-4 min-w-[160px]">Slug</th>
                        <th class="h-10 px-4 w-36 text-center">Sub-tabs</th>
                        <th class="h-10 px-4 w-28 text-center">Status</th>
                        <th class="h-10 px-4 w-36 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($tabs as $tab)
                        <tr class="transition-colors hover:bg-slate-50/60">
                            <td class="p-4 align-middle text-center font-mono text-xs text-slate-500">
                                #{{ $tab->sort_order }}
                            </td>
                            <td class="p-4 align-middle font-semibold text-slate-900 font-heading">
                                {{ $tab->name }}
                            </td>
                            <td class="p-4 align-middle">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-mono bg-slate-100 text-slate-700 border border-slate-200">
                                    {{ $tab->slug }}
                                </span>
                            </td>
                            <td class="p-4 align-middle text-center">
                                <a href="{{ route('admin.event-sub-tabs.index', ['tab_id' => $tab->id]) }}" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-semibold bg-sky-50 text-sky-700 border border-sky-200 hover:bg-sky-100 transition-colors">
                                    <span>{{ $tab->sub_tabs_count }} Sub-tabs</span>
                                </a>
                            </td>
                            <td class="p-4 align-middle text-center">
                                <form action="{{ route('admin.event-tabs.toggle', $tab->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold cursor-pointer transition-colors {{ $tab->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100' : 'bg-slate-100 text-slate-500 border border-slate-200 hover:bg-slate-200' }}">
                                        {{ $tab->is_active ? 'Active' : 'Inactive' }}
                                    </button>
                                </form>
                            </td>
                            <td class="p-4 align-middle text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('admin.event-sub-tabs.create', ['tab_id' => $tab->id]) }}" class="p-1.5 text-sky-600 hover:text-sky-800 hover:bg-sky-50 rounded-md transition-colors" title="Add Sub-tab">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                                    </a>
                                    <a href="{{ route('admin.event-tabs.edit', $tab->id) }}" class="p-1.5 text-slate-500 hover:text-slate-900 hover:bg-slate-100 rounded-md transition-colors" title="Edit Tab">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    </a>
                                    <form action="{{ route('admin.event-tabs.destroy', $tab->id) }}" method="POST" onsubmit="return confirm('Delete this tab and all of its sub-tabs, images, and videos?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-md transition-colors" title="Delete Tab">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-slate-500 text-sm">
                                No tabs found. Click "Add Tab" to create the first Level 1 tab.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($tabs->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $tabs->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
