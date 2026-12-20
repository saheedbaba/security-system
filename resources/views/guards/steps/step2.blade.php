@extends('layouts.admin')

@section('content')

<div class="max-w-5xl mx-auto">

    <!-- Progress Bar -->
    <div class="mb-6">
        <div class="flex items-center justify-between text-sm font-medium text-gray-600">
            <span class="text-blue-600 font-bold">Step 2: Parents Information</span>
            <span>Step 2 of 10</span>
        </div>

        <div class="w-full bg-gray-200 rounded-full h-2 mt-2">
            <div class="bg-blue-600 h-2 rounded-full" style="width: 20%"></div>
        </div>
    </div>

    <!-- Card -->
    <div class="bg-white shadow rounded-2xl p-6">

        <h2 class="text-xl font-semibold mb-6">Parents Information</h2>

        <form method="POST" action="{{ route('admin.guards.save.step', [$guard->id, 2]) }}">
            @csrf

            <!-- Father Section -->
            <h3 class="text-lg font-semibold mb-4 text-gray-700">Father's Details</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <label class="block text-sm font-medium mb-1">Father's Name</label>
                    <input type="text" name="father_name"
                    value="{{ old('father_name', $guard->parent->father_name ?? '') }}"
                    class="w-full border rounded-lg p-2">                
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Nationality</label>
                    <input type="text" name="father_nationality"
                    value="{{ old('father_nationality', $guard->parent->father_nationality ?? '') }}"
                    class="w-full border rounded-lg p-2">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">State</label>
                    <input type="text" name="father_state"
                    value="{{ old('father_state', $guard->parent->father_state ?? '') }}"
                    class="w-full border rounded-lg p-2">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">LGA</label>
                    <input type="text" name="father_lga"
                    value="{{ old('father_lga', $guard->parent->father_lga ?? '') }}"
                    class="w-full border rounded-lg p-2">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Occupation</label>
                    <input type="text" name="father_occupation"
                    value="{{ old('father_occupation', $guard->parent->father_occupation ?? '') }}"
                    class="w-full border rounded-lg p-2">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Phone</label>
                    <input type="text" name="father_phone"
                    value="{{ old('father_phone', $guard->parent->father_phone ?? '') }}"
                    class="w-full border rounded-lg p-2">
                </div>

            </div>

            <div class="mt-6">
                <label class="block text-sm font-medium mb-1">Address</label>
                <textarea name="father_address" rows="3" class="w-full border rounded-lg p-2">{{ old('father_address', $guard->parent->father_address ?? '') }}</textarea>
            </div>

            <!-- Mother Section -->
            <h3 class="text-lg font-semibold mt-8 mb-4 text-gray-700">Mother's Details</h3>

            <div>
                <label class="block text-sm font-medium mb-1">Mother's Name</label>
                <input type="text" name="mother_name"
                value="{{ old('mother_name', $guard->parent->mother_name ?? '') }}"
                class="w-full border rounded-lg p-2">
            </div>

            <!-- Buttons -->
            <div class="mt-8 flex justify-between">

                <a href="{{ route('admin.guards.step', [$guard->id, 1]) }}"
                   class="bg-gray-200 px-4 py-2 rounded-lg">
                    ← Previous
                </a>

                <button type="submit"
                        class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                    Save & Continue →
                </button>

            </div>

        </form>

    </div>

</div>

@endsection