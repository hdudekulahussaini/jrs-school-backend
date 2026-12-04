@extends('admin.layout')

@section('title', 'Edit Event Sub-tab')
@section('header', 'Edit Sub-tab & Media (Level 2 & 3)')

@section('content')
<div class="space-y-6 w-full max-w-4xl mx-auto">

    <!-- Breadcrumb -->
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-2 text-sm text-slate-500">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-slate-900 transition-colors">Dashboard</a>
            <span>/</span>
            <a href="{{ route('admin.event-sub-tabs.index') }}" class="hover:text-slate-900 transition-colors">Sub-tabs & Media</a>
            <span>/</span>
            <span class="text-slate-900 font-medium">Edit #{{ $subTab->id }}</span>
        </div>
        <a href="{{ route('admin.event-sub-tabs.index', ['tab_id' => $subTab->event_tab_id]) }}" class="inline-flex items-center justify-center rounded-md text-xs font-medium border border-slate-200 bg-white px-3 h-8 text-slate-700 hover:bg-slate-50 transition-colors">
            &larr; Back to list
        </a>
    </div>

    <!-- Single Form Card -->
    <div class="rounded-xl border border-slate-200 bg-white shadow-xs">
        <div class="p-6 border-b border-slate-100">
            <h3 class="text-lg font-semibold leading-none tracking-tight text-slate-900 font-heading">Edit Sub-tab & Media</h3>
        </div>

        <form action="{{ route('admin.event-sub-tabs.update', $subTab->id) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
            @csrf
            @method('PUT')

            @include('admin.events-page.sub-tabs._form')

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2">
                <a href="{{ route('admin.event-sub-tabs.index', ['tab_id' => $subTab->event_tab_id]) }}" class="px-4 py-2 rounded-lg text-xs font-semibold text-slate-600 border border-slate-200 bg-white hover:bg-slate-50 transition-colors">
                    Cancel
                </a>
                <button type="submit" class="px-5 py-2 rounded-lg text-xs font-semibold bg-jrs-red hover:bg-red-700 text-white shadow-xs transition-colors cursor-pointer">
                    Update Sub-tab
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
