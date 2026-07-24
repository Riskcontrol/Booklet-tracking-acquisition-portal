@extends('layouts.admin')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Audit Log</h2>
    <p class="text-sm text-gray-500 mt-1">Read-only record of all actions performed by admin and staff</p>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-200">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
            <tr>
                <th class="px-6 py-3 text-left">Timestamp</th>
                <th class="px-6 py-3 text-left">User</th>
                <th class="px-6 py-3 text-left">Action</th>
                <th class="px-6 py-3 text-left">Record Type</th>
                <th class="px-6 py-3 text-left">Record ID</th>
                <th class="px-6 py-3 text-left">Details</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($logs as $log)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 text-gray-600 whitespace-nowrap">
                    {{ $log->performed_at->format('d M Y, h:i:s A') }}
                </td>
                <td class="px-6 py-4 font-medium text-gray-800">
                    {{ $log->user->name ?? '—' }}
                    <span class="text-xs text-gray-400 block">{{ $log->user->role ?? '' }}</span>
                </td>
                <td class="px-6 py-4">
                    @php
                        $actionColors = [
                            'created'          => 'bg-blue-100 text-blue-700',
                            'updated'          => 'bg-yellow-100 text-yellow-700',
                            'marked_paid'      => 'bg-green-100 text-green-700',
                            'reverted_payment' => 'bg-orange-100 text-orange-700',
                            'deleted'          => 'bg-red-100 text-red-700',
                        ];
                        $color = $actionColors[$log->action] ?? 'bg-gray-100 text-gray-700';
                    @endphp
                    <span class="px-2 py-1 rounded-full text-xs font-medium {{ $color }}">
                        {{ ucwords(str_replace('_', ' ', $log->action)) }}
                    </span>
                </td>
                <td class="px-6 py-4 text-gray-600">{{ $log->model_type }}</td>
                <td class="px-6 py-4 text-gray-600">#{{ $log->model_id }}</td>
                <td class="px-6 py-4 text-gray-500 text-xs max-w-xs">
                    @if($log->changes)
                        @if(isset($log->changes['action']))
                            {{ $log->changes['action'] }}
                        @elseif(isset($log->changes['status']))
                            Status: {{ $log->changes['status'] }}
                            @if(isset($log->changes['timestamp']))
                                at {{ $log->changes['timestamp'] }}
                            @endif
                        @else
                            <span class="text-gray-400">See record #{{ $log->model_id }}</span>
                        @endif
                    @else
                        —
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-8 text-center text-gray-400">No audit logs found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4 border-t border-gray-200">
        {{ $logs->links() }}
    </div>
</div>
@endsection