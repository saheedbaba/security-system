@extends('layouts.admin')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded-xl shadow">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Edit Permission</h1>
        <p class="text-sm text-gray-600">Update the permission name used in role assignments.</p>
    </div>

    <form method="POST" action="{{ route('admin.permissions.update', $permission) }}" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Permission name</label>
            <input type="text"
                   id="name"
                   name="name"
                   value="{{ old('name', $permission->name) }}"
                   class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                   placeholder="e.g. manage users"
                   required>

            @error('name')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex gap-3">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                Update Permission
            </button>

            <a href="{{ route('admin.permissions.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
