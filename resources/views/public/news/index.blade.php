@extends('layouts.public')

@section('title', 'News & Stories - CICEND')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-br from-emerald-700 to-teal-600 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl lg:text-5xl font-bold mb-4">News & Stories</h1>
        <p class="text-xl text-emerald-100">Stay updated with our latest news, impact stories, and community updates.</p>
    </div>
</section>

<!-- Search & Filters -->
<section class="bg-white border-b sticky top-16 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <form action="{{ route('news.index') }}" method="GET" class="flex flex-wrap gap-4 items-center">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search news..."
                class="flex-1 min-w-[200px] px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
            
            <select name="category" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                <option value="">All Categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>{{ $category }}</option>
                @endforeach
            </select>
            
            <button type="submit" class="bg-emerald-600 text-white px-6 py-2 rounded-lg hover:bg-emerald-700 transition">Search</button>
            
            @if(request()->hasAny(['category', 'search']))
                <a href="{{ route('news.index') }}" class="text-gray-600 hover:text-gray-800">Clear</a>
            @endif
        </form>
    </div>
</section>

<!-- News Grid -->
<section class="py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($news->count() > 0)
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($news as $article)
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
                            @if($article->is_featured)
                                <div class="absolute top-4 left-4">
                                    <span class="px-3 py-1 bg-yellow-500 text-white text-xs font-medium rounded-full">Featured</span>
                                </div>
                            @endif
                        </div>
                        <div class="p-6">
                            <div class="flex items-center text-sm text-gray-500 mb-3">
                                <span>{{ $article->formatted_date }}</span>
                                @if($article->category)
                                    <span class="mx-2">•</span>
                                    <span class="text-emerald-600">{{ $article->category }}</span>
                                @endif
                            </div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-2">{{ $article->title }}</h3>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-3">{{ $article->excerpt ?? Str::limit(strip_tags($article->content), 150) }}</p>
                            <a href="{{ route('news.show', $article) }}" class="inline-flex items-center text-emerald-600 font-medium hover:text-emerald-700 text-sm">
                                Read More
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                </svg>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
            
            <div class="mt-12">
                {{ $news->links() }}
            </div>
        @else
            <div class="text-center py-16">
                <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                </svg>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">No news found</h3>
                <p class="text-gray-600">Check back later for the latest updates.</p>
            </div>
        @endif
    </div>
</section>
@endsection
