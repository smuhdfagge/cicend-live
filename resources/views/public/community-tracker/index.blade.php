@extends('layouts.public')

@section('title', 'Community Tracker - CICEND')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-br from-emerald-700 to-teal-600 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl lg:text-5xl font-bold mb-4">Community Tracker</h1>
        <p class="text-xl text-emerald-100 max-w-3xl mx-auto">Track our impact across communities. See where we work and the difference we're making.</p>
    </div>
</section>

<!-- Impact Stats -->
<section class="bg-white py-8 border-b">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-3 gap-8 text-center">
            <div>
                <div class="text-3xl font-bold text-emerald-600">{{ number_format($stats['total_beneficiaries']) }}</div>
                <div class="text-gray-600 text-sm">Total Beneficiaries</div>
            </div>
            <div>
                <div class="text-3xl font-bold text-emerald-600">{{ $stats['total_communities'] }}</div>
                <div class="text-gray-600 text-sm">Communities Reached</div>
            </div>
            <div>
                <div class="text-3xl font-bold text-emerald-600">{{ $stats['total_projects'] }}</div>
                <div class="text-gray-600 text-sm">Projects Completed</div>
            </div>
        </div>
    </div>
</section>

<!-- Filters -->
<section class="bg-white border-b sticky top-16 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <form action="{{ route('community-tracker.index') }}" method="GET" class="flex flex-wrap gap-4 items-center">
            <select name="region" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                <option value="">All Regions</option>
                @foreach($regions as $region)
                    <option value="{{ $region }}" {{ request('region') == $region ? 'selected' : '' }}>{{ $region }}</option>
                @endforeach
            </select>
            
            <select name="impact_type" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                <option value="">All Impact Types</option>
                @foreach($impactTypes as $type)
                    <option value="{{ $type }}" {{ request('impact_type') == $type ? 'selected' : '' }}>{{ $type }}</option>
                @endforeach
            </select>
            
            <select name="program" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                <option value="">All Programs</option>
                @foreach($programs as $id => $title)
                    <option value="{{ $id }}" {{ request('program') == $id ? 'selected' : '' }}>{{ $title }}</option>
                @endforeach
            </select>
            
            <button type="submit" class="bg-emerald-600 text-white px-6 py-2 rounded-lg hover:bg-emerald-700 transition">Filter</button>
        </form>
    </div>
</section>

<!-- Impacts Grid -->
<section class="py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($impacts->count() > 0)
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($impacts as $impact)
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition">
                        <div class="relative h-48">
                            @if($impact->image_url)
                                <img src="{{ $impact->image_url }}" alt="{{ $impact->title }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-emerald-400 to-teal-500 flex items-center justify-center">
                                    <svg class="w-16 h-16 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    </svg>
                                </div>
                            @endif
                            <div class="absolute top-4 left-4 flex gap-2">
                                @if($impact->impact_type)
                                    <span class="px-3 py-1 bg-emerald-600 text-white text-xs font-medium rounded-full">{{ $impact->impact_type }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $impact->title }}</h3>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $impact->description }}</p>
                            
                            <div class="space-y-2 text-sm">
                                <div class="flex items-center text-gray-500">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    </svg>
                                    {{ $impact->location }}{{ $impact->region ? ', ' . $impact->region : '' }}
                                </div>
                                @if($impact->beneficiaries_count)
                                    <div class="flex items-center text-gray-500">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                        </svg>
                                        {{ number_format($impact->beneficiaries_count) }} beneficiaries
                                    </div>
                                @endif
                                @if($impact->program)
                                    <div class="flex items-center text-emerald-600">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                        </svg>
                                        {{ $impact->program->title }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <div class="mt-12">
                {{ $impacts->links() }}
            </div>
        @else
            <div class="text-center py-16">
                <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                </svg>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">No impacts found</h3>
                <p class="text-gray-600">Check back later for community impact updates.</p>
            </div>
        @endif
    </div>
</section>
@endsection
