@extends('layouts.admin')

@section('title', ($program->exists ? 'Edit' : 'Create') . ' Program - CICEND Admin')

@section('content')
<div class="mb-8">
    <a href="{{ route('admin.programs.index') }}" class="inline-flex items-center text-gray-600 hover:text-gray-800 mb-4">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Back to Programs
    </a>
    <h1 class="text-2xl font-bold text-gray-900">{{ $program->exists ? 'Edit' : 'Create' }} Program</h1>
</div>

<form action="{{ $program->exists ? route('admin.programs.update', $program) : route('admin.programs.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if($program->exists) @method('PUT') @endif
    
    <div class="grid lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl shadow-md p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-6">Program Details</h2>
                
                <div class="space-y-6">
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Title *</label>
                        <input type="text" id="title" name="title" value="{{ old('title', $program->title) }}" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 @error('title') border-red-500 @enderror">
                        @error('title')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Short Description *</label>
                        <textarea id="description" name="description" rows="3" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 @error('description') border-red-500 @enderror">{{ old('description', $program->description) }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="content" class="block text-sm font-medium text-gray-700 mb-2">Full Content</label>
                        <textarea id="content" name="content" rows="10"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">{{ old('content', $program->content) }}</textarea>
                        <p class="mt-1 text-sm text-gray-500">HTML is allowed for formatting.</p>
                    </div>
                    
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label for="category" class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                            <input type="text" id="category" name="category" value="{{ old('category', $program->category) }}"
                                placeholder="e.g., Education, Health, Environment"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                        </div>
                        
                        <div>
                            <label for="location" class="block text-sm font-medium text-gray-700 mb-2">Location</label>
                            <input type="text" id="location" name="location" value="{{ old('location', $program->location) }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow-md p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-6">Timeline & Budget</h2>
                
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label for="start_date" class="block text-sm font-medium text-gray-700 mb-2">Start Date</label>
                        <input type="date" id="start_date" name="start_date" value="{{ old('start_date', $program->start_date?->format('Y-m-d')) }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                    </div>
                    
                    <div>
                        <label for="end_date" class="block text-sm font-medium text-gray-700 mb-2">End Date</label>
                        <input type="date" id="end_date" name="end_date" value="{{ old('end_date', $program->end_date?->format('Y-m-d')) }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                    </div>
                    
                    <div>
                        <label for="budget" class="block text-sm font-medium text-gray-700 mb-2">Budget ($)</label>
                        <input type="number" id="budget" name="budget" value="{{ old('budget', $program->budget) }}" step="0.01"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                    </div>
                    
                    <div>
                        <label for="beneficiaries_count" class="block text-sm font-medium text-gray-700 mb-2">Beneficiaries Count</label>
                        <input type="number" id="beneficiaries_count" name="beneficiaries_count" value="{{ old('beneficiaries_count', $program->beneficiaries_count) }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Sidebar -->
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white rounded-xl shadow-md p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Status & Visibility</h2>
                
                <div class="space-y-4">
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select id="status" name="status" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                            <option value="upcoming" {{ old('status', $program->status) == 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                            <option value="active" {{ old('status', $program->status) == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="completed" {{ old('status', $program->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                        </select>
                    </div>
                    
                    <label class="flex items-center">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $program->is_featured) ? 'checked' : '' }}
                            class="w-5 h-5 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500">
                        <span class="ml-3 text-gray-700">Featured Program</span>
                    </label>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow-md p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Featured Image</h2>
                
                @if($program->image_url)
                    <img src="{{ $program->image_url }}" alt="{{ $program->title }}" class="w-full h-40 object-cover rounded-lg mb-4">
                @endif
                
                <input type="file" name="image" accept="image/*" class="w-full">
                <p class="mt-2 text-xs text-gray-500">JPG, PNG or GIF. Recommended size: 1200x600px</p>
            </div>
            
            <button type="submit" class="w-full bg-emerald-600 text-white px-6 py-4 rounded-xl font-semibold hover:bg-emerald-700 transition">
                {{ $program->exists ? 'Update' : 'Create' }} Program
            </button>
        </div>
    </div>
</form>
@endsection
