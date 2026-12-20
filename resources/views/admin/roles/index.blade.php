@extends('layouts.admin')

@section('content')

<div class="max-w-7xl mx-auto">

    <div class="flex justify-between mb-6">
        <h1 class="text-2xl font-bold">Roles</h1>

        <a href="{{ route('admin.roles.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded-lg">
            + New Role
        </a>
    </div>

    <div class="bg-white shadow rounded-xl overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-100 text-left text-sm">
                <tr>
                    <th class="p-3">Name</th>
                    <th class="p-3">Permissions</th>
                    <th class="p-3">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($roles as $role)
                <tr class="border-t">
                    <td class="p-3 font-semibold">{{ $role->name }}</td>

                    <td class="p-3">
                        @foreach($role->permissions as $perm)
                            <span class="bg-gray-200 px-2 py-1 rounded text-xs">
                                {{ $perm->name }}
                            </span>
                        @endforeach
                    </td>

                    <td class="p-3 flex gap-2">
                        <a href="{{ route('admin.roles.edit', $role) }}"
                           class="text-blue-600">Edit</a>

                        <form method="POST"
                              action="{{ route('admin.roles.destroy', $role) }}">
                            @csrf @method('DELETE')
                            <button class="text-red-600">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>

@endsection