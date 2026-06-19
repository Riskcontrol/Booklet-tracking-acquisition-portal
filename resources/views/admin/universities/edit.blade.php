@extends('layouts.admin')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Edit University</h2>
    </div>
    <a href="{{ route('admin.universities.index') }}"
       class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-200">Back</a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 max-w-lg">
    <form method="POST" action="{{ route('admin.universities.update', $university) }}">
        @csrf
        @method('PUT')
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">University Name</label>
                <input type="text" name="name" value="{{ old('name', $university->name) }}" required
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Abbreviation</label>
                <input type="text" name="abbreviation" value="{{ old('abbreviation', $university->abbreviation) }}"
                       placeholder="e.g. UNILAG"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                @error('abbreviation') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>
        <div class="mt-6 flex gap-3">
            <button type="submit"
                    class="bg-blue-600 text-white px-6 py-2 rounded-lg text-sm font-medium hover:bg-blue-700">
                Save Changes
            </button>
            <a href="{{ route('admin.universities.index') }}"
               class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg text-sm font-medium hover:bg-gray-200">Cancel</a>
        </div>
    </form>
</div>
@endsection