@extends('layouts.admin')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Vendors</h2>
        <p class="text-sm text-gray-500 mt-1">Manage vendor records</p>
    </div>
    <a href="{{ route('admin.vendors.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700">Add Vendor</a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-200">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
            <tr>
                <th class="px-6 py-3 text-left">Name</th>
                <th class="px-6 py-3 text-left">Status</th>
                <th class="px-6 py-3 text-left">Contacts</th>
                <th class="px-6 py-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($vendors as $vendor)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 font-medium text-gray-800">{{ $vendor->name }}</td>
                <td class="px-6 py-4">
                    @if($vendor->status === 'active')
                        <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">Active</span>
                    @else
                        <span class="px-2 py-1 bg-red-100 text-red-700 rounded-full text-xs font-medium">Inactive</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-gray-600">{{ $vendor->contacts_count }}</td>
                <td class="px-6 py-4 flex gap-3">
                    <a href="{{ route('admin.vendors.show', $vendor) }}"
                       class="text-blue-600 hover:underline text-xs">View</a>
                    <a href="{{ route('admin.vendors.edit', $vendor) }}"
                       class="text-yellow-600 hover:underline text-xs">Edit</a>
                    <form method="POST" action="{{ route('admin.vendors.destroy', $vendor) }}"
                          onsubmit="return confirm('Delete this vendor?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-500 hover:underline text-xs">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-6 py-8 text-center text-gray-400">No vendors found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4 border-t border-gray-200">
        {{ $vendors->links() }}
    </div>
</div>
@endsection