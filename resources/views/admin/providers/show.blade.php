@extends('layouts.admin')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">{{ $provider->name }}</h2>
        <p class="text-sm text-gray-500 mt-1">Provider details</p>
    </div>
    <div class="flex gap-3">
        <a href="{{ route('admin.providers.edit', $provider) }}"
           class="bg-yellow-500 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-yellow-600">Edit</a>
        <a href="{{ route('admin.providers.index') }}"
           class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-200">Back</a>
    </div>
</div>

<div class="grid grid-cols-2 gap-6">
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide mb-4">Provider Info</h3>
        <p class="text-sm font-medium text-gray-800">{{ $provider->name }}</p>
        <p class="text-sm text-gray-500 mt-2">{{ $provider->details ?? '—' }}</p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide mb-4">Linked Booklets</h3>
        @forelse($provider->bookletEntries as $entry)
        <div class="py-3 border-b border-gray-100 last:border-0">
            <p class="text-sm font-medium text-gray-800">{{ $entry->university->name }}</p>
            <p class="text-xs text-gray-500">{{ $entry->session }} — {{ $entry->session_year }}</p>
        </div>
        @empty
        <p class="text-sm text-gray-400">No booklets linked to this provider.</p>
        @endforelse
    </div>
</div>
@endsection