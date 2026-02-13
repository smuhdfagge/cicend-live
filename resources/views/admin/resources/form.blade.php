@extends('layouts.admin')

@section('title', ($resource->exists ? 'Edit' : 'Create') . ' Resource - CICEND Admin')

@section('content')
<div class="mb-8">
    <a href="{{ route('admin.resources.index') }}" class="inline-flex items-center text-gray-600 hover:text-gray-800 mb-4">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Back to Resources
    </a>
    <h1 class="text-2xl font-bold text-gray-900">{{ $resource->exists ? 'Edit' : 'Create' }} Resource</h1>
</div>

<form action="{{ $resource->exists ? route('admin.resources.update', $resource) : route('admin.resources.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if($resource->exists) @method('PUT') @endif
    
    <div class="grid lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl shadow-md p-6">
                <div class="space-y-6">
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Title *</label>
                        <input type="text" id="title" name="title" value="{{ old('title', $resource->title) }}" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 @error('title') border-red-500 @enderror">
                        @error('title') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                    </div>
                    
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <textarea id="description" name="description" rows="4"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">{{ old('description', $resource->description) }}</textarea>
                    </div>
                    
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label for="type" class="block text-sm font-medium text-gray-700 mb-2">Resource Type *</label>
                            <select id="type" name="type" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                                <option value="document" {{ old('type', $resource->type) == 'document' ? 'selected' : '' }}>Document (PDF, DOC)</option>
                                <option value="video" {{ old('type', $resource->type) == 'video' ? 'selected' : '' }}>Video</option>
                                <option value="link" {{ old('type', $resource->type) == 'link' ? 'selected' : '' }}>External Link</option>
                                <option value="guide" {{ old('type', $resource->type) == 'guide' ? 'selected' : '' }}>Guide</option>
                            </select>
                        </div>
                        
                        <div>
                            <label for="category" class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                            <input type="text" id="category" name="category" value="{{ old('category', $resource->category) }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                        </div>
                    </div>
                    
                    <div>
                        <label for="file" class="block text-sm font-medium text-gray-700 mb-2">File Upload</label>
                        @if($resource->file_path)
                            <p class="text-sm text-gray-500 mb-2">Current file: {{ basename($resource->file_path) }}</p>
                        @endif
                        <input type="file" id="file" name="file" class="w-full">
                        <p class="mt-1 text-xs text-gray-500">PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX up to 10MB</p>
                    </div>
                    
                    <div>
                        <label for="external_url" class="block text-sm font-medium text-gray-700 mb-2">External URL (for videos/links)</label>
                        <input type="url" id="external_url" name="external_url" value="{{ old('external_url', $resource->external_url) }}"
                            placeholder="https://"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                    </div>
                </div>
            </div>
        </div>
        
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white rounded-xl shadow-md p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Status</h2>
                
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $resource->is_active ?? true) ? 'checked' : '' }}
                        class="w-5 h-5 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500">
                    <span class="ml-3 text-gray-700">Active (visible on website)</span>
                </label>
            </div>
            
            <button type="submit" class="w-full bg-emerald-600 text-white px-6 py-4 rounded-xl font-semibold hover:bg-emerald-700 transition">
                {{ $resource->exists ? 'Update' : 'Create' }} Resource
            </button>
        </div>
    </div>
</form>
@endsection
