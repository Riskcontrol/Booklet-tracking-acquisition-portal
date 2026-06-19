@extends('layouts.staff')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Booklet Availability Matrix</h2>
        <p class="text-sm text-gray-500 mt-1">AV = Available (click to open booklet link). Blank = Not Available.</p>
    </div>
    <a href="{{ route('staff.booklets.index') }}"
       class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-200">List View</a>
</div>
<div class="mb-4">
    <input type="text" id="matrixSearch" placeholder="Search institution..."
           onkeyup="filterMatrix()"
           class="w-full max-w-md border border-gray-300 rounded-lg px-4 py-2 text-sm">
</div>
<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-x-auto">
    <table class="text-xs border-collapse w-full">
        <thead class="bg-gray-50 sticky top-0">
            <tr>
                <th class="px-3 py-2 text-left border border-gray-200 sticky left-0 bg-gray-50 z-10 min-w-[250px]">Institution</th>
                @foreach($sessions as $session)
                    <th class="px-2 py-2 text-center border border-gray-200 whitespace-nowrap">{{ $session }}</th>
                @endforeach
                <th class="px-3 py-2 text-center border border-gray-200 min-w-[60px]">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($grouped as $zone => $categories)
                <tr>
                    <td colspan="{{ count($sessions) + 2 }}" class="px-3 py-2 bg-gray-800 text-white font-bold sticky left-0">
                        {{ $zone }}
                    </td>
                </tr>
                @foreach($categories as $category => $universities)
                    <tr>
                        <td colspan="{{ count($sessions) + 2 }}" class="px-3 py-2 bg-gray-200 text-gray-700 font-semibold sticky left-0">
                            {{ $category }}
                        </td>
                    </tr>
                    @foreach($universities as $university)
                        <tr class="hover:bg-blue-50 university-row" data-name="{{ strtolower($university->name) }}"> 
                            <td class="px-3 py-2 border border-gray-200 sticky left-0 bg-white font-medium text-gray-800 min-w-[250px]">
                                {{ $university->name }}
                            </td>
                            @php $total = 0; @endphp
                            @foreach($sessions as $session)
                                @php $link = $map[$university->id][$session] ?? null; @endphp
                                @if($link)
                                    @php $total++; @endphp
                                    <td class="px-2 py-2 border border-gray-200 text-center bg-green-100">
                                        <a href="{{ $link }}" target="_blank" class="text-green-700 font-bold hover:underline">AV</a>
                                    </td>
                                @elseif(isset($map[$university->id][$session]))
                                    @php $total++; @endphp
                                    <td class="px-2 py-2 border border-gray-200 text-center bg-green-100 text-green-700 font-bold">AV</td>
                                @else
                                    <td class="px-2 py-2 border border-gray-200 text-center text-gray-300">—</td>
                                @endif
                            @endforeach
                            <td class="px-3 py-2 border border-gray-200 text-center font-bold text-gray-800 bg-gray-50">
                                {{ $total }}
                            </td>
                        </tr>
                    @endforeach
                @endforeach
            @endforeach
        </tbody>
    </table>
</div>
@endsection
<script>
function filterMatrix() {
    const term = document.getElementById('matrixSearch').value.toLowerCase();
    document.querySelectorAll('.university-row').forEach(row => {
        row.style.display = row.dataset.name.includes(term) ? '' : 'none';
    });
}
</script>