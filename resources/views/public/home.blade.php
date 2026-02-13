@extends('layouts.public')

@section('title', 'CICEND - Empowering Communities for Sustainable Development')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-emerald-700 via-emerald-600 to-teal-600 text-white overflow-hidden">
    <div class="absolute inset-0 bg-black/20"></div>
    <div class="absolute inset-0">
        <svg class="absolute right-0 top-0 w-1/2 h-full text-white/5" fill="currentColor" viewBox="0 0 100 100" preserveAspectRatio="none">
            <polygon points="50,0 100,0 100,100 0,100"/>
        </svg>
    </div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 lg:py-32">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div>
                <span class="inline-block px-4 py-1 bg-white/20 rounded-full text-sm font-medium mb-6">Making a Difference Since 2010</span>
                <h1 class="text-4xl lg:text-5xl xl:text-6xl font-bold leading-tight mb-6">
                    Empowering Communities for <span class="text-emerald-200">Sustainable Development</span>
                </h1>
                <p class="text-lg text-emerald-100 mb-8 max-w-xl">
                    CICEND is dedicated to transforming lives through education, healthcare, and environmental initiatives. Together, we're building stronger, more resilient communities.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('donations.index') }}" class="bg-white text-emerald-700 px-8 py-3 rounded-lg font-semibold hover:bg-emerald-50 transition shadow-lg">
                        Donate Now
                    </a>
                    <a href="{{ route('programs.index') }}" class="border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white/10 transition">
                        Our Programs
                    </a>
                </div>
            </div>
            <div class="hidden lg:block">
                <div class="relative">
                    <div class="absolute -inset-4 bg-emerald-400/20 rounded-3xl blur-2xl"></div>
                    <img src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?w=600&h=400&fit=crop" alt="Community empowerment" class="relative rounded-2xl shadow-2xl w-full">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Impact Stats -->
<section class="bg-white py-12 -mt-12 relative z-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl shadow-xl p-8">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="text-4xl lg:text-5xl font-bold text-emerald-600 mb-2">{{ number_format($impactStats['beneficiaries']) }}+</div>
                    <div class="text-gray-600">Lives Impacted</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl lg:text-5xl font-bold text-emerald-600 mb-2">{{ $impactStats['programs'] }}</div>
                    <div class="text-gray-600">Active Programs</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl lg:text-5xl font-bold text-emerald-600 mb-2">{{ $impactStats['communities'] }}+</div>
                    <div class="text-gray-600">Communities Served</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl lg:text-5xl font-bold text-emerald-600 mb-2">{{ $impactStats['volunteers'] }}</div>
                    <div class="text-gray-600">Volunteers</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mission Section -->
<section class="py-16 lg:py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div>
                <img src="https://images.unsplash.com/photo-1559027615-cd4628902d4a?w=600&h=500&fit=crop" alt="Our mission" class="rounded-2xl shadow-lg">
            </div>
            <div>
                <span class="text-emerald-600 font-semibold text-sm uppercase tracking-wider">Our Mission</span>
                <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mt-2 mb-6">
                    Creating Lasting Change Through Community-Driven Solutions
                </h2>
                <p class="text-gray-600 mb-6">
                    At CICEND, we believe in the power of communities to drive their own development. Our approach combines local knowledge with global best practices to create sustainable solutions that address the root causes of poverty and inequality.
                </p>
                <div class="space-y-4">
                    <div class="flex items-start">
                        <div class="flex-shrink-0 w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <h4 class="font-semibold text-gray-900">Community-Led Development</h4>
                            <p class="text-gray-600 text-sm">Empowering local leaders to drive sustainable change.</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="flex-shrink-0 w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <h4 class="font-semibold text-gray-900">Sustainable Solutions</h4>
                            <p class="text-gray-600 text-sm">Building programs that create lasting impact.</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="flex-shrink-0 w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <h4 class="font-semibold text-gray-900">Transparent Operations</h4>
                            <p class="text-gray-600 text-sm">Ensuring every donation makes maximum impact.</p>
                        </div>
                    </div>
                </div>
                <a href="{{ route('about') }}" class="inline-flex items-center mt-8 text-emerald-600 font-semibold hover:text-emerald-700">
                    Learn More About Us
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Featured Programs -->
<section class="py-16 lg:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <span class="text-emerald-600 font-semibold text-sm uppercase tracking-wider">What We Do</span>
            <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mt-2 mb-4">Our Featured Programs</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Discover how we're making a difference through our impactful programs designed to uplift communities.</p>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($featuredPrograms as $program)
                <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-100 hover:shadow-xl transition group">
                    <div class="relative h-48 overflow-hidden">
                        @if($program->image_url)
                            <img src="{{ $program->image_url }}" alt="{{ $program->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-emerald-400 to-teal-500 flex items-center justify-center">
                                <svg class="w-16 h-16 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                </svg>
                            </div>
                        @endif
                        <div class="absolute top-4 left-4">
                            <span class="px-3 py-1 bg-emerald-600 text-white text-xs font-medium rounded-full">{{ $program->category ?? 'Program' }}</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $program->title }}</h3>
                        <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $program->description }}</p>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-500">
                                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                </svg>
                                {{ $program->location ?? 'Multiple Locations' }}
                            </span>
                            <a href="{{ route('programs.show', $program) }}" class="text-emerald-600 font-medium hover:text-emerald-700">
                                Learn More →
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-12">
                    <p class="text-gray-500">No programs available at the moment.</p>
                </div>
            @endforelse
        </div>
        
        <div class="text-center mt-12">
            <a href="{{ route('programs.index') }}" class="inline-flex items-center bg-emerald-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-emerald-700 transition">
                View All Programs
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
        </div>
    </div>
</section>

<!-- Call to Action - Donate -->
<section class="py-16 lg:py-24 bg-gradient-to-br from-emerald-700 to-teal-600 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-3xl lg:text-4xl font-bold mb-6">Your Support Can Change Lives</h2>
                <p class="text-emerald-100 text-lg mb-8">
                    Every contribution, no matter the size, helps us provide essential services to communities in need. Join us in making a lasting difference.
                </p>
                <div class="grid grid-cols-2 gap-4 mb-8">
                    <div class="bg-white/10 rounded-lg p-4">
                        <div class="text-2xl font-bold">$25</div>
                        <div class="text-sm text-emerald-200">Provides school supplies for 5 children</div>
                    </div>
                    <div class="bg-white/10 rounded-lg p-4">
                        <div class="text-2xl font-bold">$50</div>
                        <div class="text-sm text-emerald-200">Supplies clean water for a family for 1 month</div>
                    </div>
                    <div class="bg-white/10 rounded-lg p-4">
                        <div class="text-2xl font-bold">$100</div>
                        <div class="text-sm text-emerald-200">Funds healthcare for 10 community members</div>
                    </div>
                    <div class="bg-white/10 rounded-lg p-4">
                        <div class="text-2xl font-bold">$500</div>
                        <div class="text-sm text-emerald-200">Sponsors a vocational training program</div>
                    </div>
                </div>
                <a href="{{ route('donations.index') }}" class="inline-flex items-center bg-white text-emerald-700 px-8 py-3 rounded-lg font-semibold hover:bg-emerald-50 transition shadow-lg">
                    Make a Donation
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                </a>
            </div>
            <div class="hidden lg:block">
                <img src="https://images.unsplash.com/photo-1593113598332-cd288d649433?w=500&h=400&fit=crop" alt="Donate" class="rounded-2xl shadow-2xl">
            </div>
        </div>
    </div>
</section>

<!-- Latest News -->
<section class="py-16 lg:py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-end mb-12">
            <div>
                <span class="text-emerald-600 font-semibold text-sm uppercase tracking-wider">Stay Updated</span>
                <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mt-2">Latest News & Stories</h2>
            </div>
            <a href="{{ route('news.index') }}" class="hidden sm:inline-flex items-center text-emerald-600 font-semibold hover:text-emerald-700">
                View All News
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($latestNews as $article)
                <article class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition">
                    <div class="relative h-48">
                        @if($article->image_url)
                            <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center">
                                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                                </svg>
                            </div>
                        @endif
                    </div>
                    <div class="p-6">
                        <div class="flex items-center text-sm text-gray-500 mb-3">
                            <span>{{ $article->formatted_date }}</span>
                            @if($article->category)
                                <span class="mx-2">•</span>
                                <span>{{ $article->category }}</span>
                            @endif
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-2">{{ $article->title }}</h3>
                        <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $article->excerpt ?? Str::limit(strip_tags($article->content), 120) }}</p>
                        <a href="{{ route('news.show', $article) }}" class="text-emerald-600 font-medium hover:text-emerald-700 text-sm">
                            Read More →
                        </a>
                    </div>
                </article>
            @empty
                <div class="col-span-3 text-center py-12">
                    <p class="text-gray-500">No news articles available at the moment.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Testimonials -->
@if($testimonials->count() > 0)
<section class="py-16 lg:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <span class="text-emerald-600 font-semibold text-sm uppercase tracking-wider">Testimonials</span>
            <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mt-2">What People Say About Us</h2>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($testimonials as $testimonial)
                <div class="bg-gray-50 rounded-xl p-6">
                    <div class="flex items-center mb-4">
                        @for($i = 0; $i < $testimonial->rating; $i++)
                            <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                        @endfor
                    </div>
                    <p class="text-gray-600 mb-4 italic">"{{ $testimonial->content }}"</p>
                    <div class="flex items-center">
                        <img src="{{ $testimonial->image_url }}" alt="{{ $testimonial->name }}" class="w-12 h-12 rounded-full mr-4">
                        <div>
                            <div class="font-semibold text-gray-900">{{ $testimonial->name }}</div>
                            @if($testimonial->position || $testimonial->organization)
                                <div class="text-sm text-gray-500">{{ $testimonial->position }}{{ $testimonial->organization ? ', ' . $testimonial->organization : '' }}</div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Partners -->
@if($partners->count() > 0)
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <span class="text-emerald-600 font-semibold text-sm uppercase tracking-wider">Our Partners</span>
            <h2 class="text-2xl lg:text-3xl font-bold text-gray-900 mt-2">Trusted By Leading Organizations</h2>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-8 gap-8 items-center">
            @foreach($partners as $partner)
                <div class="flex items-center justify-center grayscale hover:grayscale-0 transition">
                    @if($partner->logo_url)
                        <img src="{{ $partner->logo_url }}" alt="{{ $partner->name }}" class="max-h-12 w-auto">
                    @else
                        <div class="text-gray-400 font-semibold text-sm text-center">{{ $partner->name }}</div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Newsletter -->
<section class="py-16 bg-emerald-700 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row items-center justify-between gap-8">
            <div class="text-center lg:text-left">
                <h2 class="text-2xl lg:text-3xl font-bold mb-2">Stay Connected</h2>
                <p class="text-emerald-100">Subscribe to our newsletter for updates on our programs and impact stories.</p>
            </div>
            <form class="flex flex-col sm:flex-row gap-4 w-full lg:w-auto">
                <input type="email" placeholder="Enter your email" class="px-4 py-3 rounded-lg text-gray-900 w-full sm:w-72 focus:outline-none focus:ring-2 focus:ring-emerald-400">
                <button type="submit" class="bg-emerald-900 hover:bg-emerald-800 px-6 py-3 rounded-lg font-semibold transition">
                    Subscribe
                </button>
            </form>
        </div>
    </div>
</section>
@endsection
