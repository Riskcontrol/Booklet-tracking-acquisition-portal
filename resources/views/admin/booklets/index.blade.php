@extends('layouts.admin')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Booklet Entries</h2>
        <p class="text-sm text-gray-500 mt-1">All booklet acquisition records</p>
    </div>
    <a href="{{ route('admin.booklets.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700">Add New Entry</a>
</div>

<!-- Filters -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 mb-6">
    <form method="GET" action="{{ route('admin.booklets.index') }}" class="grid grid-cols-3 gap-4">
        <select name="university_id" class="border border-gray-300 rounded-lg px-3 py-2 text-sm">
            <option value="">All Universities</option>
            @foreach($universities as $university)
                <option value="{{ $university->id }}" {{ request('university_id') == $university->id ? 'selected' : '' }}>
                    {{ $university->name }}
                </option>
            @endforeach
        </select>
        <select name="session_year" class="border border-gray-300 rounded-lg px-3 py-2 text-sm">
            <option value="">All Years</option>
            @foreach($years as $year)
                <option value="{{ $year }}" {{ request('session_year') == $year ? 'selected' : '' }}>{{ $year }}</option>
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
        <select name="upload_status" class="border border-gray-300 rounded-lg px-3 py-2 text-sm">
            <option value="">All Statuses</option>
            <option value="uploaded" {{ request('upload_status') == 'uploaded' ? 'selected' : '' }}>Uploaded</option>
            <option value="not_uploaded" {{ request('upload_status') == 'not_uploaded' ? 'selected' : '' }}>Not Uploaded</option>
        </select>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..."
               class="border border-gray-300 rounded-lg px-3 py-2 text-sm">
        <div class="flex gap-2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700">Filter</button>
            <a href="{{ route('admin.booklets.index') }}" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-200">Reset</a>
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
                <th class="px-6 py-3 text-left">Year</th>
                <th class="px-6 py-3 text-left">Vendor</th>
                <th class="px-6 py-3 text-left">Upload Status</th>
                <th class="px-6 py-3 text-left">Payment</th>
                <th class="px-6 py-3 text-left">Date Acquired</th>
                <th class="px-6 py-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($booklets as $booklet)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 font-medium text-gray-800">{{ $booklet->university->name }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $booklet->session }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $booklet->session_year }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $booklet->vendor->name }}</td>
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
                    @elseif($booklet->payment?->status === 'pending')
                        <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-medium">Pending</span>
                    @else
                        <span class="px-2 py-1 bg-gray-200 text-gray-600 rounded-full text-xs font-medium">Not Requested</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-gray-600">{{ $booklet->date_acquired?->format('d M Y') ?? '—' }}</td>
                <td class="px-6 py-4 flex gap-3">
                    <a href="{{ route('admin.booklets.show', $booklet) }}" class="text-blue-600 hover:underline text-xs">View</a>
                    <a href="{{ route('admin.booklets.edit', $booklet) }}" class="text-yellow-600 hover:underline text-xs">Edit</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="px-6 py-8 text-center text-gray-400">No booklet entries found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4 border-t border-gray-200">
        {{ $booklets->withQueryString()->links() }}
    </div>
</div>
@endsection