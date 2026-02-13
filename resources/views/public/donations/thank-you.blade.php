@extends('layouts.public')

@section('title', 'Thank You - CICEND')

@section('content')
<section class="py-24 bg-gradient-to-br from-emerald-50 to-teal-50">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="w-20 h-20 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-10 h-10 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        
        <h1 class="text-4xl font-bold text-gray-900 mb-4">Thank You for Your Donation!</h1>
        <p class="text-xl text-gray-600 mb-8">Your generous contribution of <span class="font-bold text-emerald-600">${{ number_format($donation->amount, 2) }}</span> will make a real difference in the lives of those we serve.</p>
        
        <div class="bg-white rounded-2xl shadow-lg p-8 mb-8">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Donation Details</h2>
            <div class="space-y-3 text-left">
                <div class="flex justify-between py-2 border-b">
                    <span class="text-gray-600">Transaction ID</span>
                    <span class="font-medium text-gray-900">{{ $donation->transaction_id }}</span>
                </div>
                <div class="flex justify-between py-2 border-b">
                    <span class="text-gray-600">Amount</span>
                    <span class="font-medium text-emerald-600">${{ number_format($donation->amount, 2) }} {{ $donation->currency }}</span>
                </div>
                <div class="flex justify-between py-2 border-b">
                    <span class="text-gray-600">Donation To</span>
                    <span class="font-medium text-gray-900">{{ $donation->program?->title ?? 'General Fund' }}</span>
                </div>
                <div class="flex justify-between py-2">
                    <span class="text-gray-600">Date</span>
                    <span class="font-medium text-gray-900">{{ $donation->created_at->format('F d, Y') }}</span>
                </div>
            </div>
        </div>
        
        <p class="text-gray-600 mb-8">A confirmation email has been sent to <strong>{{ $donation->donor_email }}</strong>.</p>
        
        <div class="flex flex-wrap justify-center gap-4">
            <a href="{{ route('home') }}" class="bg-emerald-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-emerald-700 transition">
                Return Home
            </a>
            <a href="{{ route('programs.index') }}" class="border-2 border-emerald-600 text-emerald-600 px-8 py-3 rounded-lg font-semibold hover:bg-emerald-50 transition">
                Explore Our Programs
            </a>
        </div>
        
        <div class="mt-12 pt-8 border-t">
            <p class="text-gray-600 mb-4">Share your support:</p>
            <div class="flex justify-center space-x-4">
                <a href="https://twitter.com/intent/tweet?text=I just donated to @CICEND to support their amazing work empowering communities! Join me in making a difference." target="_blank" class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center text-gray-600 hover:bg-blue-100 hover:text-blue-500 transition">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                </a>
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('donations.index')) }}" target="_blank" class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center text-gray-600 hover:bg-blue-100 hover:text-blue-600 transition">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M22.675 0h-21.35c-.732 0-1.325.593-1.325 1.325v21.351c0 .731.593 1.324 1.325 1.324h11.495v-9.294h-3.128v-3.622h3.128v-2.671c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12v9.293h6.116c.73 0 1.323-.593 1.323-1.325v-21.35c0-.732-.593-1.325-1.325-1.325z"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
