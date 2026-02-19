@extends('layouts.public')

@section('title', 'About Us - CICEND')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-br from-emerald-700 to-teal-600 text-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl lg:text-5xl font-bold mb-4">About CICEND</h1>
        <p class="text-xl text-emerald-100 max-w-3xl mx-auto">Community Impact Center for Empowerment and Development - Transforming lives through sustainable community development since 2010.</p>
    </div>
</section>

<!-- Mission & Vision -->
<section class="py-16 lg:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12">
            <div class="bg-emerald-50 rounded-2xl p-8">
                <div class="w-14 h-14 bg-emerald-600 rounded-xl flex items-center justify-center mb-6">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Our Mission</h2>
                <p class="text-gray-600 leading-relaxed">
                    To promote grassroots climate awareness, strengthen community capacity for climate adaptation and mitigation, and foster inclusive development through education, advocacy, partnerships, and sustainable practices.
                </p>
            </div>
            <div class="bg-teal-50 rounded-2xl p-8">
                <div class="w-14 h-14 bg-teal-600 rounded-xl flex items-center justify-center mb-6">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Our Vision</h2>
                <p class="text-gray-600 leading-relaxed">
                    A resilient and environmentally responsible society where communities are empowered to actively engage in climate action and sustainable development.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Our Story -->
<section class="py-16 lg:py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div>
                <span class="text-emerald-600 font-semibold text-sm uppercase tracking-wider">Our Story</span>
                <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mt-2 mb-6">A Journey of Impact and Transformation</h2>
                <div class="space-y-4 text-gray-600">
                    <p>
                        CICEND was founded in 2010 by a group of passionate community leaders who recognized the need for a locally-driven approach to development. Starting with a single education program in a rural village, we have grown to serve thousands of individuals across multiple regions.
                    </p>
                    <p>
                        Our approach has always been rooted in the belief that communities know best what they need. We work alongside local leaders, listening to their challenges and collaborating on solutions that are sustainable and culturally appropriate.
                    </p>
                    <p>
                        Today, CICEND operates programs in education, healthcare, environmental conservation, women's empowerment, and youth development. We have touched the lives of over 50,000 individuals and continue to expand our reach.
                    </p>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <img src="https://images.unsplash.com/photo-1509099836639-18ba1795216d?w=300&h=400&fit=crop" alt="Community work" class="rounded-xl shadow-lg">
                <img src="https://images.unsplash.com/photo-1531206715517-5c0ba140b2b8?w=300&h=400&fit=crop" alt="Education program" class="rounded-xl shadow-lg mt-8">
            </div>
        </div>
    </div>
</section>

<!-- Core Values -->
<section class="py-16 lg:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <span class="text-emerald-600 font-semibold text-sm uppercase tracking-wider">What Guides Us</span>
            <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mt-2">Our Core Values</h2>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Inclusiveness -->
            <div class="text-center">
                <div class="w-16 h-16 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-2">Inclusiveness</h3>
                <p class="text-gray-600 text-sm">We believe everyone has a role in climate action, regardless of status, gender, or location.</p>
            </div>
            <!-- Sustainability -->
            <div class="text-center">
                <div class="w-16 h-16 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-2">Sustainability</h3>
                <p class="text-gray-600 text-sm">We champion long-term solutions that preserve the environment and improve livelihoods.</p>
            </div>
            <!-- Transparency -->
            <div class="text-center">
                <div class="w-16 h-16 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-2">Transparency</h3>
                <p class="text-gray-600 text-sm">We are accountable to our communities, partners, and donors.</p>
            </div>
            <!-- Equity -->
            <div class="text-center">
                <div class="w-16 h-16 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-2">Equity</h3>
                <p class="text-gray-600 text-sm">We promote fairness and justice in climate engagement, especially for vulnerable groups.</p>
            </div>
            <!-- Participation -->
            <div class="text-center">
                <div class="w-16 h-16 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11.5V14m0-2.5v-6a1.5 1.5 0 113 0m-3 6a1.5 1.5 0 00-3 0v2a7.5 7.5 0 0015 0v-5a1.5 1.5 0 00-3 0m-6-3V11m0-5.5v-1a1.5 1.5 0 013 0v1m0 0V11m0-5.5a1.5 1.5 0 013 0v3m0 0V11"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-2">Participation</h3>
                <p class="text-gray-600 text-sm">We encourage bottom-up approaches by involving communities in decision-making.</p>
            </div>
            <!-- Innovation -->
            <div class="text-center">
                <div class="w-16 h-16 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-2">Innovation</h3>
                <p class="text-gray-600 text-sm">We embrace creative and locally relevant solutions to climate challenges.</p>
            </div>
            <!-- Collaboration -->
            <div class="text-center">
                <div class="w-16 h-16 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-2">Collaboration</h3>
                <p class="text-gray-600 text-sm">We work with governments, CSOs, development partners, and the private sector to amplify impact.</p>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
@if($teamMembers->count() > 0)
<section class="py-16 lg:py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <span class="text-emerald-600 font-semibold text-sm uppercase tracking-wider">Our Team</span>
            <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mt-2">Meet the People Behind CICEND</h2>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($teamMembers as $member)
                <div class="bg-white rounded-xl shadow-lg overflow-hidden text-center">
                    <div class="h-48 bg-gradient-to-br from-emerald-400 to-teal-500">
                        <img src="{{ $member->image_url }}" alt="{{ $member->name }}" class="w-full h-full object-cover">
                    </div>
                    <div class="p-6">
                        <h3 class="font-bold text-gray-900">{{ $member->name }}</h3>
                        <p class="text-emerald-600 text-sm mb-3">{{ $member->position }}</p>
                        @if($member->bio)
                            <p class="text-gray-600 text-sm line-clamp-3">{{ $member->bio }}</p>
                        @endif
                        <div class="flex justify-center space-x-3 mt-4">
                            @if($member->linkedin)
                                <a href="{{ $member->linkedin }}" class="text-gray-400 hover:text-emerald-600" target="_blank">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                                </a>
                            @endif
                            @if($member->twitter)
                                <a href="{{ $member->twitter }}" class="text-gray-400 hover:text-emerald-600" target="_blank">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                                </a>
                            @endif
                            @if($member->email)
                                <a href="mailto:{{ $member->email }}" class="text-gray-400 hover:text-emerald-600">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                </a>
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
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <span class="text-emerald-600 font-semibold text-sm uppercase tracking-wider">Our Partners</span>
            <h2 class="text-2xl lg:text-3xl font-bold text-gray-900 mt-2">Organizations We Work With</h2>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-8 items-center">
            @foreach($partners as $partner)
                <div class="flex items-center justify-center p-4">
                    @if($partner->logo_url)
                        <img src="{{ $partner->logo_url }}" alt="{{ $partner->name }}" class="max-h-16 w-auto grayscale hover:grayscale-0 transition">
                    @else
                        <div class="text-gray-400 font-semibold text-center">{{ $partner->name }}</div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- CTA -->
<section class="py-16 bg-emerald-700 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold mb-4">Want to Get Involved?</h2>
        <p class="text-emerald-100 mb-8 max-w-2xl mx-auto">Join our community of changemakers. Whether you want to volunteer, partner, or donate, there's a place for you at CICEND.</p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="{{ route('contact') }}" class="bg-white text-emerald-700 px-8 py-3 rounded-lg font-semibold hover:bg-emerald-50 transition">Contact Us</a>
            <a href="{{ route('donations.index') }}" class="border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white/10 transition">Make a Donation</a>
        </div>
    </div>
</section>
@endsection
