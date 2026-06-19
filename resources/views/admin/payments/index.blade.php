@extends('layouts.admin')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Payments</h2>
    <p class="text-sm text-gray-500 mt-1">Track and confirm booklet payment records</p>
</div>

<!-- Filters -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 mb-6">
    <form method="GET" action="{{ route('admin.payments.index') }}" class="grid grid-cols-5 gap-4">
        <select name="status" class="border border-gray-300 rounded-lg px-3 py-2 text-sm">
            <option value="">All Statuses</option>
            <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
            <option value="unpaid" {{ request('status') == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
        </select>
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
            <a href="{{ route('admin.payments.index') }}" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-200">Reset</a>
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
                <th class="px-6 py-3 text-left">Status</th>
                <th class="px-6 py-3 text-left">Amount</th>
                <th class="px-6 py-3 text-left">Reference</th>
                <th class="px-6 py-3 text-left">Payment Date</th>
                <th class="px-6 py-3 text-left">Confirmed By</th>
                <th class="px-6 py-3 text-left">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($payments as $payment)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 font-medium text-gray-800">
                    {{ $payment->bookletEntry->university->name }}
                </td>
                <td class="px-6 py-4 text-gray-600">{{ $payment->bookletEntry->session }}</td>
                <td class="px-6 py-4">
                    @if($payment->status === 'paid')
                        <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">Paid</span>
                    @else
                        <span class="px-2 py-1 bg-red-100 text-red-700 rounded-full text-xs font-medium">Unpaid</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-gray-600">
                    {{ $payment->amount ? '₦' . number_format($payment->amount, 2) : '—' }}
                </td>
                <td class="px-6 py-4 text-gray-600">{{ $payment->reference_number ?? '—' }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $payment->payment_date?->format('d M Y') ?? '—' }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $payment->confirmedBy?->name ?? '—' }}</td>
                <td class="px-6 py-4">
                    @if($payment->status === 'unpaid')
                        <button onclick="openModal({{ $payment->id }})"
                                class="bg-green-600 text-white px-3 py-1 rounded-lg text-xs font-medium hover:bg-green-700">
                            Mark Paid
                        </button>
                    @else
                        <span class="text-gray-400 text-xs">Confirmed</span>
                    @endif
                </td>
            </tr>

            <!-- Mark Paid Modal -->
            @if($payment->status === 'unpaid')
            <tr id="modal-{{ $payment->id }}" class="hidden">
                <td colspan="8" class="px-6 py-4 bg-blue-50 border border-blue-200">
                    <form method="POST" action="{{ route('admin.payments.markPaid', $payment) }}" class="flex items-end gap-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Amount (₦)</label>
                            <input type="number" name="amount" step="0.01" min="0" required
                                   class="border border-gray-300 rounded-lg px-3 py-2 text-sm w-40">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Reference Number</label>
                            <input type="text" name="reference_number"
                                   class="border border-gray-300 rounded-lg px-3 py-2 text-sm w-48">
                        </div>
                        <button type="submit"
                                class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-green-700">
                            Confirm Payment
                        </button>
                        <button type="button" onclick="closeModal({{ $payment->id }})"
                                class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-200">
                            Cancel
                        </button>
                    </form>
                </td>
            </tr>
            @endif
            @empty
            <tr>
                <td colspan="8" class="px-6 py-8 text-center text-gray-400">No payment records found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4 border-t border-gray-200">
        {{ $payments->withQueryString()->links() }}
    </div>
</div>

<script>
    function openModal(id) {
        document.getElementById('modal-' + id).classList.remove('hidden');
    }
    function closeModal(id) {
        document.getElementById('modal-' + id).classList.add('hidden');
    }
</script>
@endsection
