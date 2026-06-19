@extends('layouts.admin')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Universities</h2>
        <p class="text-sm text-gray-500 mt-1">Manage university records</p>
    </div>
    <a href="{{ route('admin.universities.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700">Add University</a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-200">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
            <tr>
                <th class="px-6 py-3 text-left">Name</th>
                <th class="px-6 py-3 text-left">Abbreviation</th>
                <th class="px-6 py-3 text-left">Total Booklets</th>
                <th class="px-6 py-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($universities as $university)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 font-medium text-gray-800">{{ $university->name }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $university->abbreviation ?? '—' }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $university->booklet_entries_count }}</td>
                <td class="px-6 py-4 flex gap-3">
                    <a href="{{ route('admin.universities.edit', $university) }}"
                       class="text-yellow-600 hover:underline text-xs">Edit</a>
                    <form method="POST" action="{{ route('admin.universities.destroy', $university) }}"
                          onsubmit="return confirm('Delete this university?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-500 hover:underline text-xs">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-6 py-8 text-center text-gray-400">No universities found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4 border-t border-gray-200">
        {{ $universities->links() }}
    </div>
</div>
@endsection