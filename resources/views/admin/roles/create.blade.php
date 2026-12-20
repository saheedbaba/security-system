@extends('layouts.admin')

@section('content')

<div class="max-w-3xl mx-auto bg-white p-6 rounded-xl shadow">

    <h2 class="text-xl font-bold mb-4">Create Role</h2>

    <form method="POST" action="{{ route('admin.roles.store') }}">
        @csrf

        <input type="text" name="name"
               placeholder="Role name"
               class="w-full border p-2 rounded mb-4">

        <h3 class="font-semibold mb-2">Permissions</h3>

        <div class="grid grid-cols-2 gap-2">
            @foreach($permissions as $permission)
                <label>
                    <input type="checkbox" name="permissions[]"
                           value="{{ $permission->name }}">
                    {{ $permission->name }}
                </label>
            @endforeach
        </div>

        <button class="mt-4 bg-blue-600 text-white px-4 py-2 rounded">
            Save
        </button>

    </form>

</div>

@endsection