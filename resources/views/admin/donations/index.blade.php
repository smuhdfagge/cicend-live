@extends('layouts.admin')

@section('title', 'Manage Donations - CICEND Admin')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-900">Donations</h1>
    <p class="text-gray-600">Track and manage all donations.</p>
</div>

<!-- Stats -->
<div class="grid sm:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="text-sm text-gray-500 mb-1">Total Raised</div>
        <div class="text-2xl font-bold text-emerald-600">${{ number_format($stats['total'], 2) }}</div>
    </div>
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="text-sm text-gray-500 mb-1">This Month</div>
        <div class="text-2xl font-bold text-gray-900">${{ number_format($stats['this_month'], 2) }}</div>
    </div>
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="text-sm text-gray-500 mb-1">Total Donors</div>
        <div class="text-2xl font-bold text-gray-900">{{ $stats['total_donors'] }}</div>
    </div>
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="text-sm text-gray-500 mb-1">Avg Donation</div>
        <div class="text-2xl font-bold text-gray-900">${{ number_format($stats['average'], 2) }}</div>
    </div>
</div>

@if(session('success'))
    <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
        <span class="text-green-800">{{ session('success') }}</span>
    </div>
@endif

<!-- Filters -->
<div class="bg-white rounded-xl shadow-md p-4 mb-6">
    <form action="{{ route('admin.donations.index') }}" method="GET" class="flex flex-wrap gap-4 items-center">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or email..."
            class="flex-1 min-w-[200px] px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
        
        <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg">
            <option value="">All Status</option>
            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed</option>
        </select>
        
        <button type="submit" class="bg-gray-800 text-white px-6 py-2 rounded-lg hover:bg-gray-900">Filter</button>
    </form>
</div>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    @if($donations->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr class="text-left text-xs text-gray-500 uppercase">
                        <th class="px-6 py-4">Donor</th>
                        <th class="px-6 py-4">Amount</th>
                        <th class="px-6 py-4">Program</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Type</th>
                        <th class="px-6 py-4">Date</th>
                        <th class="px-6 py-4">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($donations as $donation)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="font-medium text-gray-900">{{ $donation->display_name }}</div>
                                <div class="text-sm text-gray-500">{{ $donation->donor_email }}</div>
                            </td>
                            <td class="px-6 py-4 font-semibold text-emerald-600">${{ number_format($donation->amount, 2) }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $donation->program?->title ?? 'General Fund' }}</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 text-xs font-medium rounded-full
                                    @if($donation->status == 'completed') bg-green-100 text-green-800
                                    @elseif($donation->status == 'pending') bg-yellow-100 text-yellow-800
                                    @else bg-red-100 text-red-800 @endif">
                                    {{ ucfirst($donation->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                @if($donation->is_recurring)
                                    <span class="text-blue-600 text-sm">Monthly</span>
                                @else
                                    <span class="text-gray-500 text-sm">One-time</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-gray-500 text-sm">{{ $donation->created_at->format('M d, Y') }}</td>
                            <td class="px-6 py-4">
                                <a href="{{ route('admin.donations.show', $donation) }}" class="text-blue-600 hover:text-blue-800">
                                    View
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t">{{ $donations->links() }}</div>
    @else
        <div class="text-center py-12">
            <h3 class="text-lg font-medium text-gray-900">No donations found</h3>
        </div>
    @endif
</div>
@endsection
