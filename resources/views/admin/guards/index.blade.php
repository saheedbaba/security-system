@extends('layouts.admin')

@section('content')

<div class="max-w-7xl mx-auto">

    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Guards Management</h1>

        <a href="{{ route('admin.guards.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded-lg">
            + New Guard
        </a>
    </div>

    <!-- Search Form -->
    <div class="mb-6 bg-white p-4 rounded-lg shadow">
        <form method="GET" action="{{ route('admin.guards.index') }}" class="flex gap-3">
            <input type="text" 
                   name="search" 
                   placeholder="Search by name, phone, or email..."
                   value="{{ old('search', $search) }}"
                   class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg">
                Search
            </button>
            @if($search)
                <a href="{{ route('admin.guards.index') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg">
                    Clear
                </a>
            @endif
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white shadow rounded-xl overflow-hidden">

        <table class="w-full text-sm text-left">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3">#</th>
                    <th class="p-3">Name</th>
                    <th class="p-3">Phone</th>
                    <th class="p-3">Status</th>
                    <th class="p-3">Submitted</th>
                    <th class="p-3">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($guards as $guard)
                <tr class="border-t">

                    <td class="p-3">{{ $loop->iteration }}</td>

                    <td class="p-3">
                        {{ $guard->first_name }} {{ $guard->last_name }}
                    </td>

                    <td class="p-3">{{ $guard->phone }}</td>

                    <!-- STATUS -->
                    <td class="p-3">
                        <span class="px-2 py-1 rounded text-white text-xs
                            @if($guard->status == 'approved') bg-green-500
                            @elseif($guard->status == 'rejected') bg-red-500
                            @elseif($guard->status == 'submitted') bg-blue-500
                            @else bg-gray-500
                            @endif">
                            {{ ucfirst($guard->status) }}
                        </span>
                    </td>

                    <td class="p-3">
                            {{ $guard->created_at ? \Carbon\Carbon::parse($guard->created_at)->format('d M Y') : '-' }}                    
                    </td>

                    <td class="p-3 flex gap-2">

                        <a href="{{ route('admin.guards.step', [$guard->id, 1]) }}"
                           class="text-blue-600 text-sm">
                            Continue
                        </a>

                        <a href="{{ route('admin.guards.show', $guard->id) }}"
                           class="text-green-600 text-sm">
                            View
                        </a>

                        <form method="POST"
                              action="{{ route('admin.guards.destroy', $guard->id) }}"
                              onsubmit="return confirm('Delete this guard?')">
                            @csrf
                            @method('DELETE')

                            <button class="text-red-600 text-sm">
                                Delete
                            </button>
                        </form>

                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center p-6 text-gray-500">
                        @if($search)
                            No guards matching "{{ $search }}" found.
                        @else
                            No guards found.
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>

    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $guards->links() }}
    </div>

</div>

@endsection