@extends('layouts.member')

@section('title', 'Member Dashboard - CICEND')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-900">Welcome back, {{ auth()->user()->name }}!</h1>
    <p class="text-gray-600">Manage your membership and stay connected with our community.</p>
</div>

<!-- Quick Stats -->
<div class="grid md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-emerald-100 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
            </div>
            <div class="ml-4">
                <div class="text-2xl font-bold text-gray-900">{{ auth()->user()->created_at->diffInDays() }}</div>
                <div class="text-sm text-gray-500">Days as Member</div>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div class="ml-4">
                <div class="text-2xl font-bold text-gray-900">${{ number_format($totalDonations, 2) }}</div>
                <div class="text-sm text-gray-500">Total Donated</div>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <div class="ml-4">
                <div class="text-2xl font-bold text-gray-900">{{ $documentsCount }}</div>
                <div class="text-sm text-gray-500">Documents</div>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                </svg>
            </div>
            <div class="ml-4">
                <div class="text-2xl font-bold text-gray-900">{{ count(auth()->user()->skills ?? []) }}</div>
                <div class="text-sm text-gray-500">Skills Listed</div>
            </div>
        </div>
    </div>
</div>

<div class="grid lg:grid-cols-3 gap-8">
    <!-- Profile Summary -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-md p-6 mb-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-lg font-bold text-gray-900">Profile Summary</h2>
                <a href="{{ route('member.profile') }}" class="text-emerald-600 hover:text-emerald-700 text-sm font-medium">Edit Profile</a>
            </div>
            
            <div class="flex items-start space-x-6">
                <div class="flex-shrink-0">
                    @if(auth()->user()->avatar_url)
                        <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="w-24 h-24 rounded-full object-cover">
                    @else
                        <div class="w-24 h-24 rounded-full bg-emerald-100 flex items-center justify-center">
                            <span class="text-3xl font-bold text-emerald-600">{{ substr(auth()->user()->name, 0, 1) }}</span>
                        </div>
                    @endif
                </div>
                <div class="flex-1">
                    <h3 class="text-xl font-bold text-gray-900">{{ auth()->user()->name }}</h3>
                    @if(auth()->user()->profession)
                        <p class="text-gray-600">{{ auth()->user()->profession }}</p>
                    @endif
                    <p class="text-gray-500 text-sm">{{ auth()->user()->email }}</p>
                    
                    @if(auth()->user()->bio)
                        <p class="mt-3 text-gray-600">{{ auth()->user()->bio }}</p>
                    @endif
                    
                    @if(auth()->user()->skills && count(auth()->user()->skills) > 0)
                        <div class="mt-4">
                            <div class="text-sm font-medium text-gray-700 mb-2">Skills:</div>
                            <div class="flex flex-wrap gap-2">
                                @foreach(auth()->user()->skills as $skill)
                                    <span class="px-3 py-1 bg-emerald-100 text-emerald-700 text-sm rounded-full">{{ $skill }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
            
            @if(!auth()->user()->profession || !auth()->user()->bio || empty(auth()->user()->skills))
                <div class="mt-6 p-4 bg-yellow-50 rounded-lg">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-yellow-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        <span class="text-yellow-800 font-medium">Complete your profile to help us connect you with the right opportunities.</span>
                    </div>
                </div>
            @endif
        </div>
        
        <!-- Recent Donations -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-lg font-bold text-gray-900">Your Recent Donations</h2>
                <a href="{{ route('donations.index') }}" class="text-emerald-600 hover:text-emerald-700 text-sm font-medium">Make a Donation</a>
            </div>
            
            @if($recentDonations->count() > 0)
                <div class="space-y-4">
                    @foreach($recentDonations as $donation)
                        <div class="flex items-center justify-between py-3 border-b last:border-0">
                            <div>
                                <div class="font-medium text-gray-900">{{ $donation->program?->title ?? 'General Fund' }}</div>
                                <div class="text-sm text-gray-500">{{ $donation->created_at->format('M d, Y') }}</div>
                            </div>
                            <div class="text-right">
                                <div class="font-semibold text-emerald-600">${{ number_format($donation->amount, 2) }}</div>
                                <span class="text-xs px-2 py-1 rounded-full
                                    @if($donation->status == 'completed') bg-green-100 text-green-800
                                    @elseif($donation->status == 'pending') bg-yellow-100 text-yellow-800
                                    @else bg-gray-100 text-gray-800 @endif">
                                    {{ ucfirst($donation->status) }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8 text-gray-500">
                    <svg class="w-12 h-12 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p>You haven't made any donations yet.</p>
                    <a href="{{ route('donations.index') }}" class="text-emerald-600 hover:text-emerald-700 font-medium">Make your first donation</a>
                </div>
            @endif
        </div>
    </div>
    
    <!-- Sidebar -->
    <div class="lg:col-span-1">
        <!-- Quick Links -->
        <div class="bg-white rounded-xl shadow-md p-6 mb-6">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Quick Actions</h2>
            <div class="space-y-3">
                <a href="{{ route('member.profile') }}" class="flex items-center p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                    <svg class="w-5 h-5 text-gray-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <span class="font-medium text-gray-700">Update Profile</span>
                </a>
                <a href="{{ route('member.documents') }}" class="flex items-center p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                    <svg class="w-5 h-5 text-gray-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span class="font-medium text-gray-700">My Documents</span>
                </a>
                <a href="{{ route('member.password') }}" class="flex items-center p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                    <svg class="w-5 h-5 text-gray-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                    </svg>
                    <span class="font-medium text-gray-700">Change Password</span>
                </a>
                <a href="{{ route('donations.index') }}" class="flex items-center p-3 bg-emerald-50 rounded-lg hover:bg-emerald-100 transition">
                    <svg class="w-5 h-5 text-emerald-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                    <span class="font-medium text-emerald-700">Make a Donation</span>
                </a>
            </div>
        </div>
        
        <!-- Latest News -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Latest News</h2>
            @if($latestNews->count() > 0)
                <div class="space-y-4">
                    @foreach($latestNews as $news)
                        <a href="{{ route('news.show', $news) }}" class="block hover:bg-gray-50 rounded-lg p-2 -mx-2 transition">
                            <div class="text-sm font-medium text-gray-900 line-clamp-2">{{ $news->title }}</div>
                            <div class="text-xs text-gray-500 mt-1">{{ $news->formatted_date }}</div>
                        </a>
                    @endforeach
                </div>
                <a href="{{ route('news.index') }}" class="block mt-4 text-emerald-600 hover:text-emerald-700 text-sm font-medium">View All News →</a>
            @else
                <p class="text-gray-500 text-sm">No news available.</p>
            @endif
        </div>
    </div>
</div>
@endsection
