@extends('layouts.public')

@section('title', 'Donate - CICEND')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-br from-emerald-700 to-teal-600 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl lg:text-5xl font-bold mb-4">Make a Donation</h1>
        <p class="text-xl text-emerald-100 max-w-3xl mx-auto">Your generous contribution helps us continue our mission to empower communities and create lasting change.</p>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12">
            <!-- Donation Form -->
            <div>
                <div class="bg-gray-50 rounded-2xl p-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Donation Details</h2>
                    
                    <form action="{{ route('donations.store') }}" method="POST" class="space-y-6">
                        @csrf
                        
                        <!-- Amount Selection -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-3">Select Amount</label>
                            <div class="grid grid-cols-3 gap-3 mb-4">
                                @foreach([25, 50, 100, 250, 500, 1000] as $amount)
                                    <button type="button" onclick="document.getElementById('amount').value = {{ $amount }}; this.parentNode.querySelectorAll('button').forEach(b => b.classList.remove('ring-2', 'ring-emerald-500', 'bg-emerald-50')); this.classList.add('ring-2', 'ring-emerald-500', 'bg-emerald-50');"
                                        class="px-4 py-3 border border-gray-300 rounded-lg text-center font-semibold hover:border-emerald-500 transition">
                                        ${{ $amount }}
                                    </button>
                                @endforeach
                            </div>
                            <input type="number" id="amount" name="amount" value="{{ old('amount', 50) }}" min="1" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 @error('amount') border-red-500 @enderror"
                                placeholder="Or enter custom amount">
                            @error('amount')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <!-- Program Selection -->
                        <div>
                            <label for="program_id" class="block text-sm font-medium text-gray-700 mb-2">Donate To (Optional)</label>
                            <select id="program_id" name="program_id"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                                <option value="">General Fund - Where Most Needed</option>
                                @foreach($programs as $program)
                                    <option value="{{ $program->id }}" {{ request('program') == $program->id ? 'selected' : '' }}>{{ $program->title }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <label for="donor_name" class="block text-sm font-medium text-gray-700 mb-2">Full Name *</label>
                                <input type="text" id="donor_name" name="donor_name" value="{{ old('donor_name', auth()->user()?->name) }}" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 @error('donor_name') border-red-500 @enderror">
                            </div>
                            <div>
                                <label for="donor_email" class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                                <input type="email" id="donor_email" name="donor_email" value="{{ old('donor_email', auth()->user()?->email) }}" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 @error('donor_email') border-red-500 @enderror">
                            </div>
                        </div>
                        
                        <div>
                            <label for="donor_phone" class="block text-sm font-medium text-gray-700 mb-2">Phone (Optional)</label>
                            <input type="tel" id="donor_phone" name="donor_phone" value="{{ old('donor_phone') }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                        </div>
                        
                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Message (Optional)</label>
                            <textarea id="message" name="message" rows="3"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500"
                                placeholder="Leave a message with your donation...">{{ old('message') }}</textarea>
                        </div>
                        
                        <div class="space-y-3">
                            <label class="flex items-center">
                                <input type="checkbox" name="is_anonymous" value="1" {{ old('is_anonymous') ? 'checked' : '' }}
                                    class="w-5 h-5 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500">
                                <span class="ml-3 text-gray-700">Make my donation anonymous</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="is_recurring" value="1" {{ old('is_recurring') ? 'checked' : '' }}
                                    class="w-5 h-5 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500">
                                <span class="ml-3 text-gray-700">Make this a monthly donation</span>
                            </label>
                        </div>
                        
                        <button type="submit" class="w-full bg-emerald-600 text-white px-8 py-4 rounded-lg font-semibold hover:bg-emerald-700 transition text-lg">
                            Complete Donation
                        </button>
                        
                        <p class="text-xs text-gray-500 text-center">
                            Your donation is secure. We use industry-standard encryption to protect your information.
                        </p>
                    </form>
                </div>
            </div>
            
            <!-- Info Sidebar -->
            <div>
                <div class="bg-emerald-50 rounded-2xl p-8 mb-8">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Your Impact</h3>
                    <div class="space-y-4">
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-10 h-10 bg-emerald-100 rounded-full flex items-center justify-center">
                                <span class="text-emerald-600 font-bold">$25</span>
                            </div>
                            <div class="ml-4">
                                <p class="text-gray-700">Provides school supplies for 5 children for an entire semester</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-10 h-10 bg-emerald-100 rounded-full flex items-center justify-center">
                                <span class="text-emerald-600 font-bold">$50</span>
                            </div>
                            <div class="ml-4">
                                <p class="text-gray-700">Supplies clean water for a family for one month</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-10 h-10 bg-emerald-100 rounded-full flex items-center justify-center">
                                <span class="text-emerald-600 font-bold">$100</span>
                            </div>
                            <div class="ml-4">
                                <p class="text-gray-700">Funds healthcare services for 10 community members</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-10 h-10 bg-emerald-100 rounded-full flex items-center justify-center">
                                <span class="text-emerald-600 font-bold">$500</span>
                            </div>
                            <div class="ml-4">
                                <p class="text-gray-700">Sponsors a complete vocational training program</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gray-50 rounded-2xl p-8">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Total Raised</h3>
                    <div class="text-4xl font-bold text-emerald-600 mb-2">${{ number_format($totalRaised, 2) }}</div>
                    <p class="text-gray-600 text-sm mb-6">Thank you to all our generous donors!</p>
                    
                    @if($recentDonations->count() > 0)
                        <h4 class="font-semibold text-gray-900 mb-3">Recent Donations</h4>
                        <div class="space-y-3">
                            @foreach($recentDonations->take(5) as $donation)
                                <div class="flex items-center justify-between py-2 border-b border-gray-200">
                                    <div>
                                        <div class="font-medium text-gray-900">{{ $donation->display_name }}</div>
                                        <div class="text-xs text-gray-500">{{ $donation->created_at->diffForHumans() }}</div>
                                    </div>
                                    <div class="font-semibold text-emerald-600">${{ number_format($donation->amount, 2) }}</div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Donate -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Why Donate to CICEND?</h2>
        </div>
        
        <div class="grid md:grid-cols-3 gap-8">
            <div class="text-center">
                <div class="w-16 h-16 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-2">100% Transparency</h3>
                <p class="text-gray-600">Every donation is tracked and reported. See exactly how your contribution makes a difference.</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-2">Maximum Impact</h3>
                <p class="text-gray-600">Over 85% of every dollar goes directly to our programs and the communities we serve.</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-2">Lasting Change</h3>
                <p class="text-gray-600">We focus on sustainable solutions that continue to benefit communities for years to come.</p>
            </div>
        </div>
    </div>
</section>
@endsection
