@extends('layouts.admin')

@section('content')

<div class="flex justify-between items-center mb-6">

<h1 class="text-2xl font-bold text-gray-800">
User Management
</h1>

<a href="{{ route('admin.users.create') }}"
class="bg-blue-600 text-white px-4 py-2 rounded shadow hover:bg-blue-700">

+ Add User

</a>

</div>

<div class="bg-white shadow rounded-lg p-6">

<!-- Search -->
<form method="GET" class="mb-4">

<input type="text"
name="search"
value="{{ $search }}"
placeholder="Search user..."

class="border rounded px-3 py-2 w-64">

<button class="bg-gray-800 text-white px-4 py-2 rounded">
Search
</button>

</form>


<table class="w-full border-collapse">

<thead>

<tr class="bg-gray-100 text-left">

<th class="p-3">Name</th>
<th class="p-3">Email</th>
<th class="p-3">Role</th>
<th class="p-3">Status</th>
<th class="p-3">Created By</th>
<th class="p-3">Updated By</th>
<th class="p-3">Photo</th>
<th class="p-3">Actions</th>

</tr>

</thead>

<tbody>

@foreach($users as $user)

<tr class="border-t">

<td class="p-3 font-medium">
{{ $user->name }}
</td>

<td class="p-3">
{{ $user->email }}
</td>

<td class="p-3">

<span class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-sm">

{{ $user->roles->pluck('name')->first() }}

</span>

</td>

<td class="p-3">

@if($user->is_active)

<span class="bg-green-100 text-green-700 px-2 py-1 rounded text-sm">
Active
</span>

@else

<span class="bg-red-100 text-red-700 px-2 py-1 rounded text-sm">
Suspended
</span>

@endif

</td>

<td>{{ $user->creator->name ?? '-' }}</td>

<td>{{ $user->updater->name ?? '-' }}</td>

<td class="p-3">

@if($user->profile_photo)

<img src="{{ asset('uploads/users/'.$user->profile_photo) }}"
class="w-10 h-10 rounded-full">

@else

<img src="https://ui-avatars.com/api/?name={{ $user->name }}"
class="w-10 h-10 rounded-full">

@endif

</td>

<td class="p-3 flex gap-2">

<a href="{{ route('admin.users.edit',$user->id) }}"
class="bg-yellow-500 text-white px-3 py-1 rounded">

Edit

</a>

<form method="POST"
action="{{ route('admin.users.destroy',$user->id) }}"
onsubmit="return confirm('Delete this user?')">

@csrf
@method('DELETE')

<button class="bg-red-600 text-white px-3 py-1 rounded">
Delete
</button>

</form>

</td>

</tr>

@endforeach

</tbody>

</table>


<div class="mt-4">

{{ $users->links() }}

</div>

</div>

@endsection