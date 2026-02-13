@extends('layouts.admin')

@section('title', 'Site Settings - CICEND Admin')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-900">Site Settings</h1>
    <p class="text-gray-600">Configure your website's global settings.</p>
</div>

@if(session('success'))
    <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
        <span class="text-green-800">{{ session('success') }}</span>
    </div>
@endif

<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    
    <div class="space-y-6">
        <!-- General Settings -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <h2 class="text-lg font-bold text-gray-900 mb-6">General Settings</h2>
            
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label for="site_name" class="block text-sm font-medium text-gray-700 mb-2">Site Name</label>
                    <input type="text" id="site_name" name="settings[site_name]" value="{{ $settings['site_name'] ?? 'CICEND' }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                </div>
                
                <div>
                    <label for="site_tagline" class="block text-sm font-medium text-gray-700 mb-2">Tagline</label>
                    <input type="text" id="site_tagline" name="settings[site_tagline]" value="{{ $settings['site_tagline'] ?? '' }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                </div>
                
                <div class="md:col-span-2">
                    <label for="site_description" class="block text-sm font-medium text-gray-700 mb-2">Site Description</label>
                    <textarea id="site_description" name="settings[site_description]" rows="3"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">{{ $settings['site_description'] ?? '' }}</textarea>
                </div>
            </div>
        </div>
        
        <!-- Contact Information -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <h2 class="text-lg font-bold text-gray-900 mb-6">Contact Information</h2>
            
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label for="contact_email" class="block text-sm font-medium text-gray-700 mb-2">Contact Email</label>
                    <input type="email" id="contact_email" name="settings[contact_email]" value="{{ $settings['contact_email'] ?? '' }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                </div>
                
                <div>
                    <label for="contact_phone" class="block text-sm font-medium text-gray-700 mb-2">Contact Phone</label>
                    <input type="text" id="contact_phone" name="settings[contact_phone]" value="{{ $settings['contact_phone'] ?? '' }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                </div>
                
                <div class="md:col-span-2">
                    <label for="address" class="block text-sm font-medium text-gray-700 mb-2">Address</label>
                    <textarea id="address" name="settings[address]" rows="2"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">{{ $settings['address'] ?? '' }}</textarea>
                </div>
            </div>
        </div>
        
        <!-- Social Media -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <h2 class="text-lg font-bold text-gray-900 mb-6">Social Media</h2>
            
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label for="facebook_url" class="block text-sm font-medium text-gray-700 mb-2">Facebook URL</label>
                    <input type="url" id="facebook_url" name="settings[facebook_url]" value="{{ $settings['facebook_url'] ?? '' }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                </div>
                
                <div>
                    <label for="twitter_url" class="block text-sm font-medium text-gray-700 mb-2">Twitter URL</label>
                    <input type="url" id="twitter_url" name="settings[twitter_url]" value="{{ $settings['twitter_url'] ?? '' }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                </div>
                
                <div>
                    <label for="instagram_url" class="block text-sm font-medium text-gray-700 mb-2">Instagram URL</label>
                    <input type="url" id="instagram_url" name="settings[instagram_url]" value="{{ $settings['instagram_url'] ?? '' }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                </div>
                
                <div>
                    <label for="linkedin_url" class="block text-sm font-medium text-gray-700 mb-2">LinkedIn URL</label>
                    <input type="url" id="linkedin_url" name="settings[linkedin_url]" value="{{ $settings['linkedin_url'] ?? '' }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>
        </div>
        
        <!-- Impact Stats -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <h2 class="text-lg font-bold text-gray-900 mb-6">Homepage Impact Stats</h2>
            
            <div class="grid md:grid-cols-4 gap-6">
                <div>
                    <label for="stat_beneficiaries" class="block text-sm font-medium text-gray-700 mb-2">Beneficiaries</label>
                    <input type="number" id="stat_beneficiaries" name="settings[stat_beneficiaries]" value="{{ $settings['stat_beneficiaries'] ?? 0 }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                </div>
                
                <div>
                    <label for="stat_communities" class="block text-sm font-medium text-gray-700 mb-2">Communities</label>
                    <input type="number" id="stat_communities" name="settings[stat_communities]" value="{{ $settings['stat_communities'] ?? 0 }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                </div>
                
                <div>
                    <label for="stat_volunteers" class="block text-sm font-medium text-gray-700 mb-2">Volunteers</label>
                    <input type="number" id="stat_volunteers" name="settings[stat_volunteers]" value="{{ $settings['stat_volunteers'] ?? 0 }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                </div>
                
                <div>
                    <label for="stat_projects" class="block text-sm font-medium text-gray-700 mb-2">Projects</label>
                    <input type="number" id="stat_projects" name="settings[stat_projects]" value="{{ $settings['stat_projects'] ?? 0 }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>
        </div>
        
        <button type="submit" class="bg-emerald-600 text-white px-8 py-4 rounded-xl font-semibold hover:bg-emerald-700 transition">
            Save Settings
        </button>
    </div>
</form>
@endsection
