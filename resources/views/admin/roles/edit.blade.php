@extends('layouts.admin')

@section('content')

<div class="max-w-3xl mx-auto bg-white p-6 rounded-xl shadow">

    <h2 class="text-xl font-bold mb-4">Edit Role</h2>

    <form method="POST" action="{{ route('admin.roles.update', $role->id) }}">
        @csrf
        @method('PUT')

        <!-- Role Name -->
        <input type="text" name="name"
               value="{{ $role->name }}"
               class="w-full border p-2 rounded mb-4">

        <h3 class="font-semibold mb-2">Permissions</h3>

        <div class="grid grid-cols-2 gap-2">

            @foreach($permissions as $permission)
                <label class="flex items-center gap-2">
                    <input type="checkbox"
                           name="permissions[]"
                           value="{{ $permission->name }}"
                           {{ $rolePermissions->contains($permission->name) ? 'checked' : '' }}>
                    {{ $permission->name }}
                </label>
            @endforeach

        </div>

        <button class="mt-4 bg-blue-600 text-white px-4 py-2 rounded">
            Update Role
        </button>

    </form>

</div>

@endsection