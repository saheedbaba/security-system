@extends('layouts.admin')

@section('content')

<div class="max-w-xl mx-auto">

    <div class="bg-white shadow rounded-xl p-6">

        <h2 class="text-xl font-bold mb-4">
            Create New Guard Application
        </h2>

        <p class="text-gray-500 text-sm mb-6">
            This will start a new guard recruitment process. You will be taken through a multi-step form.
        </p>

        <form method="POST" action="{{ route('admin.guards.store') }}">
            @csrf

            <!-- Optional quick info -->
            <div class="mb-4">
                <label class="block text-sm mb-1">First Name</label>
                <input type="text" name="first_name"
                       class="w-full border p-2 rounded-lg"
                       required>
            </div>

            <div class="mb-4">
                <label class="block text-sm mb-1">Last Name</label>
                <input type="text" name="last_name"
                       class="w-full border p-2 rounded-lg"
                       required>
            </div>

            <div class="mb-6">
                <label class="block text-sm mb-1">Phone</label>
                <input type="text" name="phone"
                       class="w-full border p-2 rounded-lg">
            </div>

            <div class="flex justify-between">

                <a href="{{ route('admin.guards.index') }}"
                   class="bg-gray-200 px-4 py-2 rounded-lg">
                    Cancel
                </a>

                <button class="bg-blue-600 text-white px-6 py-2 rounded-lg">
                    Start Application →
                </button>

            </div>

        </form>

    </div>

</div>

@endsection