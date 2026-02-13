@extends('layouts.admin')

@section('title', ($impact->exists ? 'Edit' : 'Create') . ' Impact - CICEND Admin')

@section('content')
<div class="mb-8">
    <a href="{{ route('admin.impacts.index') }}" class="inline-flex items-center text-gray-600 hover:text-gray-800 mb-4">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Back to Impacts
    </a>
    <h1 class="text-2xl font-bold text-gray-900">{{ $impact->exists ? 'Edit' : 'Create' }} Community Impact</h1>
</div>

<form action="{{ $impact->exists ? route('admin.impacts.update', $impact) : route('admin.impacts.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if($impact->exists) @method('PUT') @endif
    
    <div class="grid lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl shadow-md p-6">
                <div class="space-y-6">
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Title *</label>
                        <input type="text" id="title" name="title" value="{{ old('title', $impact->title) }}" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                    </div>
                    
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description *</label>
                        <textarea id="description" name="description" rows="4" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">{{ old('description', $impact->description) }}</textarea>
                    </div>
                    
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label for="location" class="block text-sm font-medium text-gray-700 mb-2">Location *</label>
                            <input type="text" id="location" name="location" value="{{ old('location', $impact->location) }}" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                        </div>
                        
                        <div>
                            <label for="region" class="block text-sm font-medium text-gray-700 mb-2">Region</label>
                            <input type="text" id="region" name="region" value="{{ old('region', $impact->region) }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                        </div>
                        
                        <div>
                            <label for="impact_type" class="block text-sm font-medium text-gray-700 mb-2">Impact Type</label>
                            <input type="text" id="impact_type" name="impact_type" value="{{ old('impact_type', $impact->impact_type) }}"
                                placeholder="e.g., Education, Health, Water"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                        </div>
                        
                        <div>
                            <label for="beneficiaries_count" class="block text-sm font-medium text-gray-700 mb-2">Beneficiaries Count</label>
                            <input type="number" id="beneficiaries_count" name="beneficiaries_count" value="{{ old('beneficiaries_count', $impact->beneficiaries_count) }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                        </div>
                        
                        <div>
                            <label for="program_id" class="block text-sm font-medium text-gray-700 mb-2">Related Program</label>
                            <select id="program_id" name="program_id" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                                <option value="">None</option>
                                @foreach($programs as $program)
                                    <option value="{{ $program->id }}" {{ old('program_id', $impact->program_id) == $program->id ? 'selected' : '' }}>{{ $program->title }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div>
                            <label for="impact_date" class="block text-sm font-medium text-gray-700 mb-2">Impact Date</label>
                            <input type="date" id="impact_date" name="impact_date" value="{{ old('impact_date', $impact->impact_date?->format('Y-m-d')) }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white rounded-xl shadow-md p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Featured Image</h2>
                @if($impact->image_url)
                    <img src="{{ $impact->image_url }}" alt="" class="w-full h-40 object-cover rounded-lg mb-4">
                @endif
                <input type="file" name="image" accept="image/*" class="w-full">
            </div>
            
            <div class="bg-white rounded-xl shadow-md p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Status</h2>
                <label class="flex items-center">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $impact->is_featured) ? 'checked' : '' }}
                        class="w-5 h-5 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500">
                    <span class="ml-3 text-gray-700">Featured on homepage</span>
                </label>
            </div>
            
            <button type="submit" class="w-full bg-emerald-600 text-white px-6 py-4 rounded-xl font-semibold hover:bg-emerald-700 transition">
                {{ $impact->exists ? 'Update' : 'Create' }} Impact
            </button>
        </div>
    </div>
</form>
@endsection
