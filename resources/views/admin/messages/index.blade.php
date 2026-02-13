@extends('layouts.admin')

@section('title', 'Contact Messages - CICEND Admin')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-900">Contact Messages</h1>
    <p class="text-gray-600">View and manage messages from your website's contact form.</p>
</div>

@if(session('success'))
    <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
        <span class="text-green-800">{{ session('success') }}</span>
    </div>
@endif

<!-- Stats -->
<div class="grid sm:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="text-sm text-gray-500 mb-1">Total Messages</div>
        <div class="text-2xl font-bold text-gray-900">{{ $stats['total'] }}</div>
    </div>
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="text-sm text-gray-500 mb-1">Unread</div>
        <div class="text-2xl font-bold text-yellow-600">{{ $stats['unread'] }}</div>
    </div>
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="text-sm text-gray-500 mb-1">This Week</div>
        <div class="text-2xl font-bold text-gray-900">{{ $stats['this_week'] }}</div>
    </div>
</div>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    @if($messages->count() > 0)
        <div class="divide-y">
            @foreach($messages as $message)
                <div class="p-6 hover:bg-gray-50 cursor-pointer {{ !$message->is_read ? 'bg-emerald-50 border-l-4 border-emerald-500' : '' }}"
                    x-data="{ open: false }" @click="open = !open">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <div class="flex items-center mb-1">
                                <div class="font-medium text-gray-900">{{ $message->name }}</div>
                                @if(!$message->is_read)
                                    <span class="ml-2 px-2 py-0.5 bg-emerald-100 text-emerald-800 text-xs rounded-full">New</span>
                                @endif
                            </div>
                            <div class="text-sm text-gray-500 mb-1">{{ $message->email }} • {{ $message->created_at->diffForHumans() }}</div>
                            <div class="font-medium text-gray-800">{{ $message->subject }}</div>
                        </div>
                        <div class="flex items-center space-x-2">
                            @if(!$message->is_read)
                                <form action="{{ route('admin.messages.mark-read', $message) }}" method="POST" class="inline" @click.stop>
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-gray-400 hover:text-emerald-600" title="Mark as read">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </button>
                                </form>
                            @endif
                            <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" class="inline" @click.stop onsubmit="return confirm('Delete this message?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-gray-400 hover:text-red-600" title="Delete">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                    
                    <div x-show="open" x-collapse class="mt-4 pt-4 border-t">
                        <p class="text-gray-700 whitespace-pre-wrap">{{ $message->message }}</p>
                        <div class="mt-4">
                            <a href="mailto:{{ $message->email }}" class="inline-flex items-center text-emerald-600 hover:text-emerald-700">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                Reply via Email
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="px-6 py-4 border-t">{{ $messages->links() }}</div>
    @else
        <div class="text-center py-12">
            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
            <h3 class="text-lg font-medium text-gray-900">No messages yet</h3>
        </div>
    @endif
</div>
@endsection
