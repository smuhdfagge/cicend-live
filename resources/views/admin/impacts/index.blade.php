@extends('layouts.admin')

@section('title', 'Community Impacts - CICEND Admin')

@section('content')
<div class="flex items-center justify-between mb-8">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Community Impacts</h1>
        <p class="text-gray-600">Track and showcase your community impact.</p>
    </div>
    <a href="{{ route('admin.impacts.create') }}" class="bg-emerald-600 text-white px-6 py-3 rounded-lg font-medium hover:bg-emerald-700 transition flex items-center">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Add Impact
    </a>
</div>

@if(session('success'))
    <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
        <span class="text-green-800">{{ session('success') }}</span>
    </div>
@endif

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    @if($impacts->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr class="text-left text-xs text-gray-500 uppercase">
                        <th class="px-6 py-4">Impact</th>
                        <th class="px-6 py-4">Location</th>
                        <th class="px-6 py-4">Type</th>
                        <th class="px-6 py-4">Beneficiaries</th>
                        <th class="px-6 py-4">Program</th>
                        <th class="px-6 py-4">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($impacts as $impact)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="font-medium text-gray-900">{{ $impact->title }}</div>
                            </td>
                            <td class="px-6 py-4 text-gray-600">{{ $impact->location }}</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 text-xs font-medium bg-emerald-100 text-emerald-800 rounded-full">
                                    {{ $impact->impact_type ?? 'General' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-600">{{ $impact->beneficiaries_count ? number_format($impact->beneficiaries_count) : '-' }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $impact->program?->title ?? '-' }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-3">
                                    <a href="{{ route('admin.impacts.edit', $impact) }}" class="text-blue-600 hover:text-blue-800">Edit</a>
                                    <form action="{{ route('admin.impacts.destroy', $impact) }}" method="POST" class="inline" onsubmit="return confirm('Delete this impact?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t">{{ $impacts->links() }}</div>
    @else
        <div class="text-center py-12">
            <h3 class="text-lg font-medium text-gray-900 mb-2">No impacts found</h3>
            <a href="{{ route('admin.impacts.create') }}" class="text-emerald-600 hover:text-emerald-700">Add your first impact</a>
        </div>
    @endif
</div>
@endsection
