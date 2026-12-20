@extends('layouts.admin')

@section('content')

<h1 class="text-xl font-bold mb-6">Edit User</h1>

<div class="bg-white shadow rounded-lg p-6 w-1/2">

<form method="POST"
action="{{ route('admin.users.update',$user->id) }}"
enctype="multipart/form-data">

@csrf
@method('PUT')

<!-- Name -->
<div class="mb-4">
<label>Name</label>
<input type="text" name="name"
value="{{ $user->name }}"
class="border w-full p-2 rounded">
</div>

<!-- Email -->
<div class="mb-4">
<label>Email</label>
<input type="email" name="email"
value="{{ $user->email }}"
class="border w-full p-2 rounded">
</div>

<!-- Phone -->
<div class="mb-4">
<label>Phone</label>
<input type="text" name="phone"
value="{{ $user->phone }}"
class="border w-full p-2 rounded">
</div>

<!-- Position -->
<div class="mb-4">
<label>Position</label>
<input type="text" name="position"
value="{{ $user->position }}"
class="border w-full p-2 rounded">
</div>

<!-- Password -->
<div class="mb-4">
<label>Password (leave blank to keep current)</label>
<input type="password" name="password"
class="border w-full p-2 rounded">
</div>

<!-- Role -->
<div class="mb-4">
<label>Role</label>

<select name="role" class="border w-full p-2 rounded">

@foreach($roles as $role)

<option value="{{ $role->name }}"
{{ $user->roles->pluck('name')->first() == $role->name ? 'selected' : '' }}>

{{ $role->name }}

</option>

@endforeach

</select>

</div>

<div class="mb-4">
	<label>State</label>

	@if(auth()->user()->hasRole('super_admin'))
		<select name="state_id" class="border w-full p-2 rounded">
			<option value="">Select State</option>
			@foreach($states as $state)
				<option value="{{ $state->id }}" {{ old('state_id', $user->state_id) == $state->id ? 'selected' : '' }}>{{ $state->name }}</option>
			@endforeach
		</select>
	@else
		<input type="text" class="border w-full p-2 rounded bg-gray-100" value="{{ optional(auth()->user()->state)->name }}" disabled>
		<input type="hidden" name="state_id" value="{{ auth()->user()->state_id }}">
	@endif

</div>

<!-- Status -->
<div class="mb-4">
<label>Status</label>

<select name="is_active" class="border w-full p-2 rounded">

<option value="1" {{ $user->is_active ? 'selected' : '' }}>
Active
</option>

<option value="0" {{ !$user->is_active ? 'selected' : '' }}>
Suspended
</option>

</select>

</div>

<!-- Current Photo -->
<div class="mb-4">

<label>Current Photo</label><br>

@if($user->profile_photo)

<img src="{{ asset('uploads/users/'.$user->profile_photo) }}"
class="w-16 h-16 rounded-full mb-2">

@endif

<input type="file" name="profile_photo"
class="border w-full p-2 rounded">

</div>

<button class="bg-blue-600 text-white px-4 py-2 rounded">
Update User
</button>

</form>

</div>

@endsection