@extends('layouts.admin')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Payment History</h2>
    <p class="text-sm text-gray-500 mt-1">All confirmed payments — filterable by university, month and year</p>
</div>

<!-- Filters -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 mb-6">
    <form method="GET" action="{{ route('admin.payment.history') }}" class="grid grid-cols-4 gap-4">
        <select name="university_id" class="border border-gray-300 rounded-lg px-3 py-2 text-sm">
            <option value="">All Universities</option>
            @foreach($universities as $university)
                <option value="{{ $university->id }}" {{ request('university_id') == $university->id ? 'selected' : '' }}>
                    {{ $university->name }}
                </option>
            @endforeach
        </select>
        <select name="month" class="border border-gray-300 rounded-lg px-3 py-2 text-sm">
            <option value="">All Months</option>
            @foreach(range(1,12) as $month)
                <option value="{{ $month }}" {{ request('month') == $month ? 'selected' : '' }}>
                    {{ date('F', mktime(0,0,0,$month,1)) }}
                </option>
            @endforeach
        </select>
        <select name="year" class="border border-gray-300 rounded-lg px-3 py-2 text-sm">
            <option value="">All Years</option>
            @foreach($years as $year)
                <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>{{ $year }}</option>
            @endforeach
        </select>
        <div class="flex gap-2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700">Filter</button>
            <a href="{{ route('admin.payment.history') }}" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-200">Reset</a>
        </div>
    </form>
</div>

<!-- Table -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
            <tr>
                <th class="px-6 py-3 text-left">University</th>
                <th class="px-6 py-3 text-left">Session</th>
                <th class="px-6 py-3 text-left">Convocation</th>
                <th class="px-6 py-3 text-left">Degree Level</th>
                <th class="px-6 py-3 text-left">Requested By</th>
                <th class="px-6 py-3 text-left">Paid By</th>
                <th class="px-6 py-3 text-left">Paid At</th>
                <th class="px-6 py-3 text-left">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($payments as $payment)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 font-medium text-gray-800">{{ $payment->bookletEntry->university->name }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $payment->bookletEntry->session }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $payment->bookletEntry->convocation ?? '—' }}</td>
                <td class="px-6 py-4 text-gray-600">{{ ucfirst($payment->bookletEntry->degree_level ?? '—') }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $payment->requestedBy->name ?? '—' }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $payment->paidBy->name ?? '—' }}</td>
                <td class="px-6 py-4 text-gray-600 whitespace-nowrap">{{ $payment->paid_at?->format('d M Y, h:i A') ?? '—' }}</td>
                <td class="px-6 py-4">
                    <a href="{{ route('admin.booklets.show', $payment->bookletEntry) }}"
                       class="text-blue-600 hover:underline text-xs">View Entry</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="px-6 py-8 text-center text-gray-400">No paid payments found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4 border-t border-gray-200">
        {{ $payments->withQueryString()->links() }}
    </div>
</div>
@endsection