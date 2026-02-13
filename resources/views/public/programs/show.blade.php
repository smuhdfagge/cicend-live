@extends('layouts.public')

@section('title', $program->title . ' - CICEND')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-emerald-700 to-teal-600 text-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('programs.index') }}" class="inline-flex items-center text-emerald-200 hover:text-white mb-4">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back to Programs
        </a>
        <div class="flex flex-wrap gap-3 mb-4">
            @if($program->category)
                <span class="px-4 py-1 bg-white/20 text-white text-sm font-medium rounded-full">{{ $program->category }}</span>
            @endif
            <span class="px-4 py-1 text-sm font-medium rounded-full
                @if($program->status == 'active') bg-green-400/20 text-green-100
                @elseif($program->status == 'completed') bg-gray-400/20 text-gray-100
                @else bg-yellow-400/20 text-yellow-100 @endif">
                {{ ucfirst($program->status) }}
            </span>
        </div>
        <h1 class="text-4xl lg:text-5xl font-bold mb-4">{{ $program->title }}</h1>
        <p class="text-xl text-emerald-100 max-w-3xl">{{ $program->description }}</p>
    </div>
</section>

<!-- Program Details -->
<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-3 gap-12">
            <!-- Main Content -->
            <div class="lg:col-span-2">
                @if($program->image_url)
                    <img src="{{ $program->image_url }}" alt="{{ $program->title }}" class="w-full h-80 object-cover rounded-xl mb-8">
                @endif
                
                <div class="prose prose-lg max-w-none">
                    {!! $program->content ?? '<p>' . nl2br(e($program->description)) . '</p>' !!}
                </div>
            </div>
            
            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <div class="bg-gray-50 rounded-xl p-6 sticky top-24">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Program Details</h3>
                    
                    <div class="space-y-4">
                        @if($program->location)
                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-emerald-600 mt-0.5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                </svg>
                                <div>
                                    <div class="text-sm text-gray-500">Location</div>
                                    <div class="font-medium text-gray-900">{{ $program->location }}</div>
                                </div>
                            </div>
                        @endif
                        
                        @if($program->start_date)
                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-emerald-600 mt-0.5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <div>
                                    <div class="text-sm text-gray-500">Duration</div>
                                    <div class="font-medium text-gray-900">
                                        {{ $program->start_date->format('M d, Y') }}
                                        @if($program->end_date)
                                            - {{ $program->end_date->format('M d, Y') }}
                                        @else
                                            - Ongoing
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif
                        
                        @if($program->beneficiaries_count)
                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-emerald-600 mt-0.5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                </svg>
                                <div>
                                    <div class="text-sm text-gray-500">Beneficiaries</div>
                                    <div class="font-medium text-gray-900">{{ number_format($program->beneficiaries_count) }} people</div>
                                </div>
                            </div>
                        @endif
                        
                        @if($program->total_donations > 0)
                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-emerald-600 mt-0.5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <div>
                                    <div class="text-sm text-gray-500">Funds Raised</div>
                                    <div class="font-medium text-gray-900">${{ number_format($program->total_donations, 2) }}</div>
                                </div>
                            </div>
                        @endif
                    </div>
                    
                    <div class="mt-6 pt-6 border-t">
                        <a href="{{ route('donations.index') }}?program={{ $program->id }}" class="block w-full bg-emerald-600 text-white text-center px-6 py-3 rounded-lg font-semibold hover:bg-emerald-700 transition">
                            Support This Program
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Programs -->
@if($relatedPrograms->count() > 0)
<section class="py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-8">Related Programs</h2>
        <div class="grid md:grid-cols-3 gap-8">
            @foreach($relatedPrograms as $related)
                <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition">
                    <div class="h-40 bg-gradient-to-br from-emerald-400 to-teal-500">
                        @if($related->image_url)
                            <img src="{{ $related->image_url }}" alt="{{ $related->title }}" class="w-full h-full object-cover">
                        @endif
                    </div>
                    <div class="p-5">
                        <h3 class="font-bold text-gray-900 mb-2">{{ $related->title }}</h3>
                        <p class="text-gray-600 text-sm line-clamp-2 mb-3">{{ $related->description }}</p>
                        <a href="{{ route('programs.show', $related) }}" class="text-emerald-600 font-medium text-sm hover:text-emerald-700">
                            Learn More →
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
