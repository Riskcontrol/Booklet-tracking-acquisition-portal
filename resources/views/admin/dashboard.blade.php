@extends('layouts.admin')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Dashboard</h2>
    <p class="text-sm text-gray-500 mt-1">Overview of all booklet acquisitions</p>
</div>

<div class="grid grid-cols-3 gap-4 mb-8">
    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-200">
        <p class="text-xs text-gray-500 uppercase tracking-wide">Total Booklets</p>
        <p class="text-3xl font-bold text-gray-800 mt-1">{{ $totalBooklets }}</p>
    </div>
    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-200">
        <p class="text-xs text-gray-500 uppercase tracking-wide">Uploaded</p>
        <p class="text-3xl font-bold text-blue-600 mt-1">{{ $totalUploaded }}</p>
    </div>
    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-200">
        <p class="text-xs text-gray-500 uppercase tracking-wide">Not Uploaded</p>
        <p class="text-3xl font-bold text-yellow-500 mt-1">{{ $totalNotUploaded }}</p>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-200">
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-base font-semibold text-gray-800">Booklet Count by University</h3>
    </div>
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
            <tr>
                <th class="px-6 py-3 text-left">University</th>
                <th class="px-6 py-3 text-left">Abbreviation</th>
                <th class="px-6 py-3 text-left">Total Booklets</th>
                <th class="px-6 py-3 text-left">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($universities as $university)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 font-medium text-gray-800">{{ $university->name }}</td>
                <td class="px-6 py-4 text-gray-500">{{ $university->abbreviation ?? '—' }}</td>
                <td class="px-6 py-4 text-gray-800">{{ $university->booklet_entries_count }}</td>
                <td class="px-6 py-4">
                    <a href="{{ route('admin.booklets.index', ['university_id' => $university->id]) }}"
                       class="text-blue-600 hover:underline text-xs">View Booklets</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-6 py-4 text-center text-gray-400">No universities found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection