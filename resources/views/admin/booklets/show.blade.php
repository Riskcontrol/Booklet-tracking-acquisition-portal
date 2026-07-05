@extends('layouts.admin')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Booklet Entry Details</h2>
        <p class="text-sm text-gray-500 mt-1">{{ $bookletEntry->university->name }} — {{ $bookletEntry->session }}</p>
    </div>
    <div class="flex gap-3">
        <a href="{{ route('admin.booklets.edit', $bookletEntry) }}"
           class="bg-yellow-500 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-yellow-600">Edit Entry</a>
        <a href="{{ route('admin.booklets.index') }}"
           class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-200">Back</a>
    </div>
</div>

<div class="grid grid-cols-3 gap-6">
    <div class="col-span-2 space-y-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide mb-4">Booklet Information</h3>
            <dl class="grid grid-cols-2 gap-4">
                <div>
                    <dt class="text-xs text-gray-500">University</dt>
                    <dd class="text-sm font-medium text-gray-800 mt-1">{{ $bookletEntry->university->name }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-gray-500">Session</dt>
                    <dd class="text-sm font-medium text-gray-800 mt-1">{{ $bookletEntry->session }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-gray-500">Session Year</dt>
                    <dd class="text-sm font-medium text-gray-800 mt-1">{{ $bookletEntry->session_year }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-gray-500">Convocation</dt>
                    <dd class="text-sm font-medium text-gray-800 mt-1">{{ $bookletEntry->convocation ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-gray-500">Degree Level</dt>
                    <dd class="text-sm font-medium text-gray-800 mt-1">{{ ucfirst($bookletEntry->degree_level ?? '—') }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-gray-500">Date Acquired</dt>
                    <dd class="text-sm font-medium text-gray-800 mt-1">{{ $bookletEntry->date_acquired?->format('d M Y') ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-gray-500">Upload Status</dt>
                    <dd class="mt-1">
                        @if($bookletEntry->upload_status === 'uploaded')
                            <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">Uploaded</span>
                        @else
                            <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-medium">Not Uploaded</span>
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="text-xs text-gray-500">Booklet Link</dt>
                    <dd class="text-sm mt-1">
                        @if($bookletEntry->booklet_link)
                            <a href="{{ $bookletEntry->booklet_link }}" target="_blank" class="text-blue-600 hover:underline">Open Link</a>
                        @else
                            <span class="text-gray-400">—</span>
                        @endif
                    </dd>
                </div>
                <div class="col-span-2">
                    <dt class="text-xs text-gray-500">Remarks</dt>
                    <dd class="text-sm font-medium text-gray-800 mt-1">{{ $bookletEntry->remarks ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-gray-500">Created By</dt>
                    <dd class="text-sm font-medium text-gray-800 mt-1">{{ $bookletEntry->createdBy->name }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-gray-500">Created At</dt>
                    <dd class="text-sm font-medium text-gray-800 mt-1">{{ $bookletEntry->created_at->format('d M Y, h:i A') }}</dd>
                </div>
            </dl>
        </div>
    </div>

    <div class="space-y-6">
        <!-- Payment -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide mb-4">Payment Status</h3>

            @if($bookletEntry->payment?->status === 'paid')
                <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">Paid</span>
                <p class="text-xs text-gray-500 mt-2">Paid by {{ $bookletEntry->payment->paidBy->name ?? '—' }} on {{ $bookletEntry->payment->paid_at?->format('d M Y') }}</p>

                <form method="POST" action="{{ route('admin.booklets.revertPaid', $bookletEntry) }}" class="mt-4">
                    @csrf
                    <button type="submit" class="bg-gray-200 text-gray-700 px-3 py-1.5 rounded-lg text-xs font-medium hover:bg-gray-300">
                        Revert to Pending
                    </button>
                </form>
            @elseif($bookletEntry->payment?->status === 'pending')
                <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-medium">Pending</span>
                <p class="text-xs text-gray-500 mt-2">Requested by {{ $bookletEntry->payment->requestedBy->name ?? '—' }} on {{ $bookletEntry->payment->requested_at?->format('d M Y') }}</p>

                <form method="POST" action="{{ route('admin.booklets.markPaid', $bookletEntry) }}" class="mt-4">
                    @csrf
                    <button type="submit" class="bg-green-600 text-white px-3 py-1.5 rounded-lg text-xs font-medium hover:bg-green-700">
                        Mark as Paid
                    </button>
                </form>
            @else
                <span class="px-2 py-1 bg-gray-200 text-gray-700 rounded-full text-xs font-medium">Not Requested</span>
            @endif
        </div>

        <!-- Vendor -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide mb-4">Vendor</h3>
            <p class="text-sm font-medium text-gray-800">{{ $bookletEntry->vendor->name }}</p>
            @foreach($bookletEntry->vendor->contacts as $contact)
                <div class="mt-3 pt-3 border-t border-gray-100">
                    <p class="text-xs text-gray-500">{{ $contact->phone }}</p>
                    <p class="text-xs text-gray-500">{{ $contact->email }}</p>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
