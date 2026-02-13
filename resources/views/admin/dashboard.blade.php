@extends('layouts.admin')

@section('title', 'Admin Dashboard - CICEND')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
    <p class="text-gray-600">Welcome back! Here's an overview of your organization.</p>
</div>

<!-- Stats Grid -->
<div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <div class="text-sm text-gray-500 mb-1">Total Members</div>
                <div class="text-3xl font-bold text-gray-900">{{ number_format($stats['members']) }}</div>
                <div class="text-xs text-green-600 mt-1">+{{ $stats['new_members_this_month'] }} this month</div>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <div class="text-sm text-gray-500 mb-1">Total Donations</div>
                <div class="text-3xl font-bold text-gray-900">${{ number_format($stats['total_donations'], 0) }}</div>
                <div class="text-xs text-green-600 mt-1">${{ number_format($stats['donations_this_month'], 0) }} this month</div>
            </div>
            <div class="w-12 h-12 bg-emerald-100 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <div class="text-sm text-gray-500 mb-1">Active Programs</div>
                <div class="text-3xl font-bold text-gray-900">{{ $stats['active_programs'] }}</div>
                <div class="text-xs text-gray-500 mt-1">{{ $stats['total_programs'] }} total programs</div>
            </div>
            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                </svg>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <div class="text-sm text-gray-500 mb-1">Beneficiaries</div>
                <div class="text-3xl font-bold text-gray-900">{{ number_format($stats['total_beneficiaries']) }}</div>
                <div class="text-xs text-gray-500 mt-1">People impacted</div>
            </div>
            <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                </svg>
            </div>
        </div>
    </div>
</div>

<div class="grid lg:grid-cols-3 gap-8">
    <!-- Recent Donations -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-md p-6 mb-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-lg font-bold text-gray-900">Recent Donations</h2>
                <a href="{{ route('admin.donations.index') }}" class="text-emerald-600 hover:text-emerald-700 text-sm font-medium">View All</a>
            </div>
            
            @if($recentDonations->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="text-left text-xs text-gray-500 uppercase border-b">
                                <th class="pb-3">Donor</th>
                                <th class="pb-3">Amount</th>
                                <th class="pb-3">Program</th>
                                <th class="pb-3">Status</th>
                                <th class="pb-3">Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @foreach($recentDonations as $donation)
                                <tr>
                                    <td class="py-3">
                                        <div class="font-medium text-gray-900">{{ $donation->display_name }}</div>
                                        <div class="text-sm text-gray-500">{{ $donation->donor_email }}</div>
                                    </td>
                                    <td class="py-3 font-semibold text-emerald-600">${{ number_format($donation->amount, 2) }}</td>
                                    <td class="py-3 text-gray-600">{{ $donation->program?->title ?? 'General Fund' }}</td>
                                    <td class="py-3">
                                        <span class="px-2 py-1 text-xs rounded-full
                                            @if($donation->status == 'completed') bg-green-100 text-green-800
                                            @elseif($donation->status == 'pending') bg-yellow-100 text-yellow-800
                                            @else bg-gray-100 text-gray-800 @endif">
                                            {{ ucfirst($donation->status) }}
                                        </span>
                                    </td>
                                    <td class="py-3 text-gray-500 text-sm">{{ $donation->created_at->format('M d, Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-gray-500 text-center py-8">No donations yet.</p>
            @endif
        </div>
        
        <!-- Recent Contact Messages -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-lg font-bold text-gray-900">Recent Messages</h2>
                <a href="{{ route('admin.messages.index') }}" class="text-emerald-600 hover:text-emerald-700 text-sm font-medium">View All</a>
            </div>
            
            @if($recentMessages->count() > 0)
                <div class="space-y-4">
                    @foreach($recentMessages as $message)
                        <div class="flex items-start p-4 bg-gray-50 rounded-lg {{ !$message->is_read ? 'border-l-4 border-emerald-500' : '' }}">
                            <div class="flex-1">
                                <div class="flex items-center justify-between mb-1">
                                    <div class="font-medium text-gray-900">{{ $message->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $message->created_at->diffForHumans() }}</div>
                                </div>
                                <div class="text-sm text-gray-600">{{ $message->subject }}</div>
                                <div class="text-sm text-gray-500 mt-1 line-clamp-1">{{ $message->message }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-8">No messages yet.</p>
            @endif
        </div>
    </div>
    
    <!-- Sidebar -->
    <div class="lg:col-span-1">
        <!-- Quick Actions -->
        <div class="bg-white rounded-xl shadow-md p-6 mb-6">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Quick Actions</h2>
            <div class="space-y-3">
                <a href="{{ route('admin.programs.create') }}" class="flex items-center p-3 bg-emerald-50 rounded-lg hover:bg-emerald-100 transition">
                    <svg class="w-5 h-5 text-emerald-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span class="font-medium text-emerald-700">Add Program</span>
                </a>
                <a href="{{ route('admin.news.create') }}" class="flex items-center p-3 bg-blue-50 rounded-lg hover:bg-blue-100 transition">
                    <svg class="w-5 h-5 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span class="font-medium text-blue-700">Add News Article</span>
                </a>
                <a href="{{ route('admin.resources.create') }}" class="flex items-center p-3 bg-purple-50 rounded-lg hover:bg-purple-100 transition">
                    <svg class="w-5 h-5 text-purple-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span class="font-medium text-purple-700">Add Resource</span>
                </a>
                <a href="{{ route('admin.impacts.create') }}" class="flex items-center p-3 bg-yellow-50 rounded-lg hover:bg-yellow-100 transition">
                    <svg class="w-5 h-5 text-yellow-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span class="font-medium text-yellow-700">Add Community Impact</span>
                </a>
            </div>
        </div>
        
        <!-- Recent Members -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold text-gray-900">New Members</h2>
                <a href="{{ route('admin.members.index') }}" class="text-emerald-600 hover:text-emerald-700 text-sm font-medium">View All</a>
            </div>
            
            @if($recentMembers->count() > 0)
                <div class="space-y-4">
                    @foreach($recentMembers as $member)
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                @if($member->avatar_url)
                                    <img src="{{ $member->avatar_url }}" alt="{{ $member->name }}" class="w-10 h-10 rounded-full object-cover">
                                @else
                                    <div class="w-10 h-10 rounded-full bg-emerald-100 flex items-center justify-center">
                                        <span class="text-sm font-bold text-emerald-600">{{ substr($member->name, 0, 1) }}</span>
                                    </div>
                                @endif
                            </div>
                            <div class="ml-3 flex-1">
                                <div class="font-medium text-gray-900 text-sm">{{ $member->name }}</div>
                                <div class="text-xs text-gray-500">{{ $member->created_at->diffForHumans() }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-4">No new members.</p>
            @endif
        </div>
    </div>
</div>
@endsection
