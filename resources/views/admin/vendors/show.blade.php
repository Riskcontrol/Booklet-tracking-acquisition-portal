@extends('layouts.admin')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">{{ $vendor->name }}</h2>
        <p class="text-sm text-gray-500 mt-1">Vendor details and contacts</p>
    </div>
    <div class="flex gap-3">
        <a href="{{ route('admin.vendors.edit', $vendor) }}"
           class="bg-yellow-500 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-yellow-600">Edit</a>
        <a href="{{ route('admin.vendors.index') }}"
           class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-200">Back</a>
    </div>
</div>

<div class="grid grid-cols-2 gap-6">
    <!-- Contacts List -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide mb-4">Contacts</h3>
        @forelse($vendor->contacts as $contact)
        <div class="py-3 border-b border-gray-100 last:border-0">
            <p class="text-sm font-medium text-gray-800">{{ $contact->phone }}</p>
            <p class="text-sm text-gray-500">{{ $contact->email }}</p>
            <p class="text-xs text-gray-400 mt-1">Added {{ $contact->created_at->format('d M Y') }}</p>
        </div>
        @empty
        <p class="text-sm text-gray-400">No contacts yet.</p>
        @endforelse
    </div>

    <!-- Add Contact Form -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide mb-4">Add New Contact</h3>
        <p class="text-xs text-gray-500 mb-4">Contacts cannot be edited once saved.</p>
        <form method="POST" action="{{ route('admin.vendors.contacts.store', $vendor) }}">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                    @error('phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                    @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="mt-6">
                <button type="submit"
                        class="bg-blue-600 text-white px-6 py-2 rounded-lg text-sm font-medium hover:bg-blue-700">
                    Add Contact
                </button>
            </div>
        </form>
    </div>
</div>
@endsection