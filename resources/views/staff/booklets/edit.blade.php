@extends('layouts.staff')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Edit Booklet Entry</h2>
        <p class="text-sm text-gray-500 mt-1">{{ $bookletEntry->university->name }} — {{ $bookletEntry->session }}</p>
    </div>
    <a href="{{ route('staff.booklets.index') }}"
       class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-200">Back</a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
    <form method="POST" action="{{ route('staff.booklets.update', $bookletEntry) }}">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">University</label>
                <select name="university_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                    @foreach($universities as $university)
                        <option value="{{ $university->id }}" {{ $bookletEntry->university_id == $university->id ? 'selected' : '' }}>
                            {{ $university->name }}
                        </option>
                    @endforeach
                </select>
                @error('university_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Session</label>
                <input type="text" name="session" value="{{ old('session', $bookletEntry->session) }}"
                       placeholder="e.g. 2023/2024"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                @error('session') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Session Year</label>
                <select name="session_year" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                    @foreach(range(1970, date('Y')) as $year)
                        <option value="{{ $year }}" {{ $bookletEntry->session_year == $year ? 'selected' : '' }}>{{ $year }}</option>
                    @endforeach
                </select>
                @error('session_year') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Convocation</label>
                <select name="convocation" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                    <option value="">Select Convocation</option>
                    @for($c = 1; $c <= 1000; $c++)
                        @php
                            $suffix = match(true) {
                                $c % 100 >= 11 && $c % 100 <= 13 => 'th',
                                $c % 10 === 1 => 'st',
                                $c % 10 === 2 => 'nd',
                                $c % 10 === 3 => 'rd',
                                default => 'th'
                            };
                        @endphp
                        <option value="{{ $c }}" {{ $bookletEntry->convocation == $c ? 'selected' : '' }}>
                            {{ $c }}{{ $suffix }} Convocation
                        </option>
                    @endfor
                </select>
                @error('convocation') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Degree Level</label>
                <select name="degree_level" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                    <option value="">Select Degree Level</option>
                    <option value="undergraduate" {{ $bookletEntry->degree_level == 'undergraduate' ? 'selected' : '' }}>Undergraduate</option>
                    <option value="postgraduate" {{ $bookletEntry->degree_level == 'postgraduate' ? 'selected' : '' }}>Postgraduate</option>
                    <option value="both" {{ $bookletEntry->degree_level == 'both' ? 'selected' : '' }}>Both</option>
                </select>
                @error('degree_level') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Booklet Link</label>
                <input type="url" name="booklet_link" value="{{ old('booklet_link', $bookletEntry->booklet_link) }}"
                       placeholder="https://..."
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                @error('booklet_link') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Vendor</label>
                <select name="vendor_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                    @foreach($vendors as $vendor)
                        <option value="{{ $vendor->id }}" {{ $bookletEntry->vendor_id == $vendor->id ? 'selected' : '' }}>
                            {{ $vendor->name }}
                        </option>
                    @endforeach
                </select>
                @error('vendor_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Upload Status</label>
                <select name="upload_status" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                    <option value="not_uploaded" {{ $bookletEntry->upload_status == 'not_uploaded' ? 'selected' : '' }}>Not Uploaded</option>
                    <option value="uploaded" {{ $bookletEntry->upload_status == 'uploaded' ? 'selected' : '' }}>Uploaded</option>
                </select>
                @error('upload_status') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Date Acquired</label>
                <input type="date" name="date_acquired" value="{{ old('date_acquired', $bookletEntry->date_acquired?->format('Y-m-d')) }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                @error('date_acquired') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Remarks</label>
                <textarea name="remarks" rows="3"
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">{{ old('remarks', $bookletEntry->remarks) }}</textarea>
                @error('remarks') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <!-- Payment Request -->
        <div class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
            <p class="text-sm font-medium text-gray-800 mb-2">
                Payment Status:
                @if($bookletEntry->payment?->status === 'paid')
                    <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">Paid</span>
                @elseif($bookletEntry->payment?->status === 'pending')
                    <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-medium">Pending</span>
                @else
                    <span class="px-2 py-1 bg-gray-200 text-gray-700 rounded-full text-xs font-medium">Not Requested</span>
                @endif
            </p>

            @if($bookletEntry->payment?->status !== 'paid' && $bookletEntry->payment?->status !== 'pending')
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="request_payment" value="1" class="w-4 h-4">
                    <span class="text-sm font-medium text-gray-800">Request payment for this booklet entry now</span>
                </label>
                <p class="text-xs text-gray-500 mt-1 ml-6">This will notify the admin to review and approve payment.</p>
            @endif
        </div>

        <div class="mt-6 flex gap-3">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg text-sm font-medium hover:bg-blue-700">
                Save Changes
            </button>
            <a href="{{ route('staff.booklets.index') }}"
               class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg text-sm font-medium hover:bg-gray-200">Cancel</a>
        </div>
    </form>
</div>
@endsection