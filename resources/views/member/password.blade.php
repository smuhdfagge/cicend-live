@extends('layouts.member')

@section('title', 'Change Password - CICEND')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-900">Change Password</h1>
    <p class="text-gray-600">Update your password to keep your account secure.</p>
</div>

@if(session('success'))
    <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg flex items-center">
        <svg class="w-5 h-5 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
        </svg>
        <span class="text-green-800">{{ session('success') }}</span>
    </div>
@endif

<div class="max-w-xl">
    <div class="bg-white rounded-xl shadow-md p-8">
        <form action="{{ route('member.password.update') }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="space-y-6">
                <div>
                    <label for="current_password" class="block text-sm font-medium text-gray-700 mb-2">Current Password *</label>
                    <input type="password" id="current_password" name="current_password" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 @error('current_password') border-red-500 @enderror">
                    @error('current_password')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">New Password *</label>
                    <input type="password" id="password" name="password" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 @error('password') border-red-500 @enderror">
                    @error('password')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                    <p class="mt-2 text-sm text-gray-500">Must be at least 8 characters long.</p>
                </div>
                
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">Confirm New Password *</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                </div>
            </div>
            
            <div class="mt-8">
                <button type="submit" class="w-full bg-emerald-600 text-white px-6 py-4 rounded-lg font-semibold hover:bg-emerald-700 transition">
                    Update Password
                </button>
            </div>
        </form>
    </div>
    
    <div class="mt-8 p-6 bg-yellow-50 rounded-xl">
        <h3 class="font-semibold text-yellow-800 mb-2">Password Tips</h3>
        <ul class="text-sm text-yellow-700 space-y-1">
            <li>• Use a mix of uppercase and lowercase letters</li>
            <li>• Include numbers and special characters</li>
            <li>• Avoid using personal information</li>
            <li>• Don't reuse passwords from other accounts</li>
        </ul>
    </div>
</div>
@endsection
