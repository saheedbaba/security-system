@extends('layouts.admin')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Permissions</h1>
            <p class="text-sm text-gray-600">Manage system permissions for roles and access control.</p>
        </div>

        <a href="{{ route('admin.permissions.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
            + New Permission
        </a>
    </div>

    <div class="bg-white shadow rounded-xl overflow-hidden">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 font-semibold">Name</th>
                    <th class="p-3 font-semibold">Created</th>
                    <th class="p-3 font-semibold">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($permissions as $permission)
                    <tr class="border-t">
                        <td class="p-3 font-medium text-gray-800">{{ $permission->name }}</td>
                        <td class="p-3 text-gray-600">{{ $permission->created_at ? $permission->created_at->format('d M Y') : '-' }}</td>
                        <td class="p-3">
                            <div class="flex gap-3 items-center">
                                <a href="{{ route('admin.permissions.edit', $permission) }}" class="text-blue-600 hover:underline">Edit</a>

                                <form method="POST" action="{{ route('admin.permissions.destroy', $permission) }}" onsubmit="return confirm('Delete this permission?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="p-6 text-center text-gray-500">No permissions found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($permissions->hasPages())
        <div class="mt-4">
            {{ $permissions->links() }}
        </div>
    @endif
</div>
@endsection
