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

<!-- Pending Payment Requests -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-8">
    <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
        <h3 class="text-base font-semibold text-gray-800">Pending Payment Requests</h3>
        <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-medium">{{ $pendingPayments->count() }} pending</span>
    </div>
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
            <tr>
                <th class="px-6 py-3 text-left">University</th>
                <th class="px-6 py-3 text-left">Session</th>
                <th class="px-6 py-3 text-left">Requested By</th>
                <th class="px-6 py-3 text-left">Requested At</th>
                <th class="px-6 py-3 text-left">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($pendingPayments as $payment)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 font-medium text-gray-800">{{ $payment->bookletEntry->university->name }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $payment->bookletEntry->session }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $payment->requestedBy->name ?? '—' }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $payment->requested_at?->format('d M Y, h:i A') }}</td>
                <td class="px-6 py-4 flex gap-3">
                    <a href="{{ route('admin.booklets.show', $payment->bookletEntry) }}" class="text-blue-600 hover:underline text-xs">View</a>
                    <form method="POST" action="{{ route('admin.booklets.markPaid', $payment->bookletEntry) }}">
                        @csrf
                        <button type="submit" class="bg-green-600 text-white px-3 py-1 rounded-lg text-xs font-medium hover:bg-green-700">
                            Mark as Paid
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-8 text-center text-gray-400">No pending payment requests.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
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