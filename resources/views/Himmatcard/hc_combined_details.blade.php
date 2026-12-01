@extends('layouts.app')

@section('content')
<script src="https://cdn.tailwindcss.com"></script>

<div class="max-w-7xl mx-auto py-10 px-4">
    <h1 class="text-3xl font-bold text-indigo-800 mb-2">{{ $title }}</h1>
    <p class="mb-6 text-gray-600">Total records: <b>{{ number_format(count($results)) }}</b></p>
    <a href="{{ route('bvs.combined.export', $bvs_id ?? 'all') }}"
   class="inline-block mb-6 px-5 py-2 bg-green-600 text-white font-semibold rounded-lg shadow">
    ⬇ Download this data (CSV)
</a>

    <div class="overflow-x-auto bg-white rounded-xl shadow">
        <table class="w-full text-left text-sm">
            <thead class="bg-indigo-600 text-white">
                <tr>
                    <th class="px-4 py-3">#</th>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Phone</th>
                    <th class="px-4 py-3">CNIC</th>
                    <th class="px-4 py-3">Account No</th>
                    <th class="px-4 py-3">Batch</th>
                    <th class="px-4 py-3">Tranche</th>
                    <th class="px-4 py-3">Issue</th>
                    <th class="px-4 py-3">District</th>
                    <th class="px-4 py-3">Tehsil</th>
                </tr>
            </thead>
            <tbody>
                @foreach($results as $i => $r)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-4 py-2">{{ $i + 1 }}</td>
                        <td class="px-4 py-2">{{ $r->name }}</td>
                        <td class="px-4 py-2">{{ $r->phone }}</td>
                        <td class="px-4 py-2">{{ $r->cnic }}</td>
                        <td class="px-4 py-2">{{ $r->account_no }}</td>
                        <td class="px-4 py-2">{{ $r->batch_no }}</td>
                        <td class="px-4 py-2">{{ $r->trans_send }}</td>
                        <td class="px-4 py-2">{{ $r->issue_name }}</td>
                        <td class="px-4 py-2">{{ $r->district }}</td>
                        <td class="px-4 py-2">{{ $r->tehsil }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection