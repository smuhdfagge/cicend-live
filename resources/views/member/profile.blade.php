@extends('layouts.member')

@section('title', 'My Profile - CICEND')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-900">My Profile</h1>
    <p class="text-gray-600">Update your personal information, profession, and skills.</p>
</div>

@if(session('success'))
    <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg flex items-center">
        <svg class="w-5 h-5 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
        </svg>
        <span class="text-green-800">{{ session('success') }}</span>
    </div>
@endif

<form action="{{ route('member.profile.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    
    <div class="grid lg:grid-cols-3 gap-8">
        <!-- Main Form -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Basic Information -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-6">Basic Information</h2>
                
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Full Name *</label>
                        <input type="text" id="name" name="name" value="{{ old('name', auth()->user()->name) }}" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 @error('name') border-red-500 @enderror">
                        @error('name')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address *</label>
                        <input type="email" id="email" name="email" value="{{ old('email', auth()->user()->email) }}" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 @error('email') border-red-500 @enderror">
                        @error('email')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone', auth()->user()->phone) }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 @error('phone') border-red-500 @enderror">
                        @error('phone')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="profession" class="block text-sm font-medium text-gray-700 mb-2">Profession</label>
                        <input type="text" id="profession" name="profession" value="{{ old('profession', auth()->user()->profession) }}"
                            placeholder="e.g., Software Engineer, Teacher, Doctor"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 @error('profession') border-red-500 @enderror">
                        @error('profession')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                <div class="mt-6">
                    <label for="bio" class="block text-sm font-medium text-gray-700 mb-2">Bio</label>
                    <textarea id="bio" name="bio" rows="4"
                        placeholder="Tell us a bit about yourself..."
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 @error('bio') border-red-500 @enderror">{{ old('bio', auth()->user()->bio) }}</textarea>
                    @error('bio')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <!-- Skills -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-2">Skills & Expertise</h2>
                <p class="text-gray-600 text-sm mb-6">Add skills that you can contribute to our community initiatives.</p>
                
                <div x-data="{ skills: {{ json_encode(old('skills', auth()->user()->skills ?? [])) }}, newSkill: '' }">
                    <div class="flex flex-wrap gap-2 mb-4">
                        <template x-for="(skill, index) in skills" :key="index">
                            <span class="inline-flex items-center px-3 py-1 bg-emerald-100 text-emerald-700 rounded-full">
                                <span x-text="skill"></span>
                                <button type="button" @click="skills.splice(index, 1)" class="ml-2 text-emerald-600 hover:text-emerald-800">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                                <input type="hidden" name="skills[]" :value="skill">
                            </span>
                        </template>
                    </div>
                    
                    <div class="flex gap-3">
                        <input type="text" x-model="newSkill" @keydown.enter.prevent="if(newSkill.trim() && !skills.includes(newSkill.trim())) { skills.push(newSkill.trim()); newSkill = ''; }"
                            placeholder="Type a skill and press Enter"
                            class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                        <button type="button" @click="if(newSkill.trim() && !skills.includes(newSkill.trim())) { skills.push(newSkill.trim()); newSkill = ''; }"
                            class="px-6 py-3 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                            Add
                        </button>
                    </div>
                    
                    <div class="mt-4">
                        <div class="text-sm text-gray-500 mb-2">Suggested skills:</div>
                        <div class="flex flex-wrap gap-2">
                            @foreach(['Project Management', 'Marketing', 'Web Development', 'Fundraising', 'Teaching', 'Healthcare', 'Agriculture', 'Accounting', 'Legal Services', 'Translation'] as $suggestion)
                                <button type="button" @click="if(!skills.includes('{{ $suggestion }}')) skills.push('{{ $suggestion }}')"
                                    class="px-3 py-1 bg-gray-100 text-gray-600 text-sm rounded-full hover:bg-gray-200 transition">
                                    + {{ $suggestion }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Address -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-6">Location</h2>
                
                <div class="grid md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label for="address" class="block text-sm font-medium text-gray-700 mb-2">Address</label>
                        <input type="text" id="address" name="address" value="{{ old('address', auth()->user()->address) }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    </div>
                    
                    <div>
                        <label for="city" class="block text-sm font-medium text-gray-700 mb-2">City</label>
                        <input type="text" id="city" name="city" value="{{ old('city', auth()->user()->city) }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    </div>
                    
                    <div>
                        <label for="country" class="block text-sm font-medium text-gray-700 mb-2">Country</label>
                        <input type="text" id="country" name="country" value="{{ old('country', auth()->user()->country) }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Sidebar -->
        <div class="lg:col-span-1">
            <!-- Avatar Upload -->
            <div class="bg-white rounded-xl shadow-md p-6 mb-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Profile Photo</h2>
                
                <div class="text-center">
                    <div class="mb-4">
                        @if(auth()->user()->avatar_url)
                            <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="w-32 h-32 rounded-full object-cover mx-auto">
                        @else
                            <div class="w-32 h-32 rounded-full bg-emerald-100 flex items-center justify-center mx-auto">
                                <span class="text-4xl font-bold text-emerald-600">{{ substr(auth()->user()->name, 0, 1) }}</span>
                            </div>
                        @endif
                    </div>
                    
                    <label for="avatar" class="cursor-pointer inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                        <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        Change Photo
                    </label>
                    <input type="file" id="avatar" name="avatar" accept="image/*" class="hidden">
                    @error('avatar')
                        <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                    <p class="mt-2 text-xs text-gray-500">JPG, PNG or GIF. Max 2MB.</p>
                </div>
            </div>
            
            <!-- Member Since -->
            <div class="bg-gray-50 rounded-xl p-6 mb-6">
                <div class="text-sm text-gray-500 mb-1">Member Since</div>
                <div class="text-lg font-semibold text-gray-900">{{ auth()->user()->created_at->format('F d, Y') }}</div>
            </div>
            
            <!-- Save Button -->
            <button type="submit" class="w-full bg-emerald-600 text-white px-6 py-4 rounded-xl font-semibold hover:bg-emerald-700 transition text-lg">
                Save Changes
            </button>
        </div>
    </div>
</form>
@endsection
