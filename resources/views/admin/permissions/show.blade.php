@extends('layouts.admin')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-6 rounded-xl shadow">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Permission Details</h1>
            <p class="text-sm text-gray-600">Overview of the selected permission.</p>
        </div>

        <a href="{{ route('admin.permissions.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300">
            Back to Permissions
        </a>
    </div>

    <div class="space-y-4">
        <div class="border rounded-lg p-4">
            <p class="text-sm text-gray-500 uppercase tracking-wide">Name</p>
            <h2 class="text-xl font-semibold text-gray-800">{{ $permission->name }}</h2>
        </div>

        <div class="border rounded-lg p-4">
            <p class="text-sm text-gray-500 uppercase tracking-wide">Created</p>
            <p class="text-gray-700">{{ $permission->created_at ? $permission->created_at->format('d M Y, h:i A') : '-' }}</p>
        </div>
    </div>
</div>
@endsection
