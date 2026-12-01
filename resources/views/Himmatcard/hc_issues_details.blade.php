@extends('layouts.app')

@section('content')
<div class="container mx-auto p-8">
    <h1 class="text-4xl font-bold text-center mb-6 text-indigo-700">{{ $title }}</h1>
    <div class="bg-white rounded-xl shadow-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white">
                    <tr>
                        <th class="px-6 py-4">Name</th>
                        <th class="px-6 py-4">Phone</th>
                        <th class="px-6 py-4">CNIC</th>
                        <th class="px-6 py-4">Issue</th>
                        <th class="px-6 py-4">Tehsil</th>
                        <th class="px-6 py-4">District</th>
                        <th class="px-6 py-4">Account No</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($results as $r)
                    <tr class="hover:bg-gray-50 border-b">
                        <td class="px-6 py-4">{{ $r->name }}</td>
                        <td class="px-6 py-4">{{ $r->phone }}</td>
                        <td class="px-6 py-4 font-mono">{{ $r->cnic }}</td>
                        <td class="px-6 py-4 text-red-600 font-semibold">{{ $r->issue_name }}</td>
                        <td class="px-6 py-4">{{ $r->tehsil }}</td>
                        <td class="px-6 py-4">{{ $r->district }}</td>
                        <td class="px-6 py-4 font-mono">{{ $r->account_no }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-10 text-gray-500">No records found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="text-center mt-6">
        <a href="{{ url()->previous() }}" class="btn bg-gray-500 text-white px-6 py-3 rounded">Back</a>
    </div>
</div>
@endsection