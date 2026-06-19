@extends('layouts.admin')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Providers</h2>
        <p class="text-sm text-gray-500 mt-1">Manage provider records</p>
    </div>
    <a href="{{ route('admin.providers.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700">Add Provider</a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-200">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
            <tr>
                <th class="px-6 py-3 text-left">Name</th>
                <th class="px-6 py-3 text-left">Details</th>
                <th class="px-6 py-3 text-left">Total Booklets</th>
                <th class="px-6 py-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($providers as $provider)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 font-medium text-gray-800">{{ $provider->name }}</td>
                <td class="px-6 py-4 text-gray-600">{{ Str::limit($provider->details, 60) ?? '—' }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $provider->booklet_entries_count }}</td>
                <td class="px-6 py-4 flex gap-3">
                    <a href="{{ route('admin.providers.show', $provider) }}"
                       class="text-blue-600 hover:underline text-xs">View</a>
                    <a href="{{ route('admin.providers.edit', $provider) }}"
                       class="text-yellow-600 hover:underline text-xs">Edit</a>
                    <form method="POST" action="{{ route('admin.providers.destroy', $provider) }}"
                          onsubmit="return confirm('Delete this provider?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-500 hover:underline text-xs">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-6 py-8 text-center text-gray-400">No providers found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4 border-t border-gray-200">
        {{ $providers->links() }}
    </div>
</div>
@endsection