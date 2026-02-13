@extends('layouts.admin')

@section('title', 'Manage Members - CICEND Admin')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-900">Members</h1>
    <p class="text-gray-600">Manage registered members and users.</p>
</div>

@if(session('success'))
    <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
        <span class="text-green-800">{{ session('success') }}</span>
    </div>
@endif

<!-- Filters -->
<div class="bg-white rounded-xl shadow-md p-4 mb-6">
    <form action="{{ route('admin.members.index') }}" method="GET" class="flex flex-wrap gap-4 items-center">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or email..."
            class="flex-1 min-w-[200px] px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
        
        <select name="role" class="px-4 py-2 border border-gray-300 rounded-lg">
            <option value="">All Roles</option>
            <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
            <option value="member" {{ request('role') == 'member' ? 'selected' : '' }}>Member</option>
        </select>
        
        <button type="submit" class="bg-gray-800 text-white px-6 py-2 rounded-lg hover:bg-gray-900">Filter</button>
    </form>
</div>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    @if($members->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr class="text-left text-xs text-gray-500 uppercase">
                        <th class="px-6 py-4">Member</th>
                        <th class="px-6 py-4">Email</th>
                        <th class="px-6 py-4">Profession</th>
                        <th class="px-6 py-4">Role</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Joined</th>
                        <th class="px-6 py-4">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($members as $member)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 w-10 h-10 rounded-full overflow-hidden">
                                        @if($member->avatar_url)
                                            <img src="{{ $member->avatar_url }}" alt="" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full bg-emerald-100 flex items-center justify-center">
                                                <span class="text-sm font-bold text-emerald-600">{{ substr($member->name, 0, 1) }}</span>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="ml-4 font-medium text-gray-900">{{ $member->name }}</div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-600">{{ $member->email }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $member->profession ?? '-' }}</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 text-xs font-medium rounded-full {{ $member->role == 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-gray-100 text-gray-800' }}">
                                    {{ ucfirst($member->role) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 text-xs font-medium rounded-full {{ $member->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $member->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-500 text-sm">{{ $member->created_at->format('M d, Y') }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-3">
                                    <a href="{{ route('admin.members.edit', $member) }}" class="text-blue-600 hover:text-blue-800">Edit</a>
                                    @if($member->id !== auth()->id())
                                        <form action="{{ route('admin.members.toggle-status', $member) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="text-{{ $member->is_active ? 'red' : 'green' }}-600 hover:text-{{ $member->is_active ? 'red' : 'green' }}-800">
                                                {{ $member->is_active ? 'Deactivate' : 'Activate' }}
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t">{{ $members->links() }}</div>
    @else
        <div class="text-center py-12">
            <h3 class="text-lg font-medium text-gray-900">No members found</h3>
        </div>
    @endif
</div>
@endsection
