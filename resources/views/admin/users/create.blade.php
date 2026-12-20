@extends('layouts.admin')

@section('content')

<h1 class="text-xl font-bold mb-6">Create New User</h1>

<div class="bg-white shadow rounded-lg p-6 w-1/2">

<form method="POST" action="{{ route('admin.users.store') }}" enctype="multipart/form-data">
@csrf

<div class="mb-4">

<label>Name</label>

<input type="text"
name="name"
class="border w-full p-2 rounded">

</div>

<div class="mb-4">

<label>Email</label>

<input type="email"
name="email"
class="border w-full p-2 rounded">

</div>

<div class="mb-4">

<label>Password</label>

<input type="password"
name="password"
class="border w-full p-2 rounded">

</div>

<div class="mb-4">

<label>Role</label>

<select name="role"
class="border w-full p-2 rounded">

@foreach($roles as $role)

<option value="{{ $role->name }}">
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
				<option value="{{ $state->id }}" {{ old('state_id') == $state->id ? 'selected' : '' }}>{{ $state->name }}</option>
			@endforeach
		</select>
	@else
		<input type="text" class="border w-full p-2 rounded bg-gray-100" value="{{ optional(auth()->user()->state)->name }}" disabled>
		<input type="hidden" name="state_id" value="{{ auth()->user()->state_id }}">
	@endif

</div>

<div class="mb-4">
<label>Profile Photo</label>

<input type="file"
name="profile_photo"
class="border w-full p-2 rounded">
</div>

<button class="bg-blue-600 text-white px-4 py-2 rounded">
Create User
</button>

</form>

</div>

@endsection