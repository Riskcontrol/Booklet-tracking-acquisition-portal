@extends('layouts.staff')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Dashboard</h2>
    <p class="text-sm text-gray-500 mt-1">Welcome back, {{ auth()->user()->name }}</p>
</div>

<!-- Stats Bar -->
<div class="grid grid-cols-3 gap-4 mb-8">
    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-200">
        <p class="text-xs text-gray-500 uppercase tracking-wide">My Total Entries</p>
        <p class="text-3xl font-bold text-gray-800 mt-1">{{ $totalBooklets }}</p>
    </div>
    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-200">
        <p class="text-xs text-gray-500 uppercase tracking-wide">Uploaded</p>
        <p class="text-3xl font-bold text-green-600 mt-1">{{ $totalUploaded }}</p>
    </div>
    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-200">
        <p class="text-xs text-gray-500 uppercase tracking-wide">Not Uploaded</p>
        <p class="text-3xl font-bold text-yellow-500 mt-1">{{ $totalNotUploaded }}</p>
    </div>
</div>

<!-- Recent Entries -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200">
    <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
        <h3 class="text-base font-semibold text-gray-800">Recent Entries</h3>
        <a href="{{ route('staff.booklets.index') }}" class="text-blue-600 text-sm hover:underline">View all</a>
    </div>
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
            <tr>
                <th class="px-6 py-3 text-left">University</th>
                <th class="px-6 py-3 text-left">Session</th>
                <th class="px-6 py-3 text-left">Upload Status</th>
                <th class="px-6 py-3 text-left">Payment</th>
                <th class="px-6 py-3 text-left">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($recentBooklets as $booklet)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 font-medium text-gray-800">{{ $booklet->university->name }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $booklet->session }}</td>
                <td class="px-6 py-4">
                    @if($booklet->upload_status === 'uploaded')
                        <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">Uploaded</span>
                    @else
                        <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-medium">Not Uploaded</span>
                    @endif
                </td>
                <td class="px-6 py-4">
                    @if($booklet->payment?->status === 'paid')
                        <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">Paid</span>
                    @else
                        <span class="px-2 py-1 bg-red-100 text-red-700 rounded-full text-xs font-medium">Unpaid</span>
                    @endif
                </td>
                <td class="px-6 py-4">
                    <a href="{{ route('staff.booklets.show', $booklet) }}"
                       class="text-blue-600 hover:underline text-xs">View</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-8 text-center text-gray-400">No entries yet. Add your first booklet entry.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection