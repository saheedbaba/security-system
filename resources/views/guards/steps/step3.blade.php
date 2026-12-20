@extends('layouts.admin')

@section('content')

<div class="max-w-5xl mx-auto">

    <!-- Progress Bar -->
    <div class="mb-6">
        <div class="flex items-center justify-between text-sm font-medium text-gray-600">
            <span class="text-blue-600 font-bold">Step 3: Next of Kin</span>
            <span>Step 3 of 10</span>
        </div>

        <div class="w-full bg-gray-200 rounded-full h-2 mt-2">
            <div class="bg-blue-600 h-2 rounded-full" style="width: 30%"></div>
        </div>
    </div>

    <!-- Card -->
    <div class="bg-white shadow rounded-2xl p-6">

        <h2 class="text-xl font-semibold mb-6">Next of Kin Information</h2>

        <form method="POST" action="{{ route('admin.guards.save.step', [$guard->id, 3]) }}">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Name -->
                <div>
                    <label class="block text-sm font-medium mb-1">Full Name *</label>
                    <input type="text" name="name"
                        value="{{ old('name', $guard->nextOfKin->name ?? '') }}"
                        required
                        class="w-full border rounded-lg p-2">
                </div>

                <!-- Relationship -->
                <div>
                    <label class="block text-sm font-medium mb-1">Relationship *</label>
                    <select name="relationship"
                        class="w-full border rounded-lg p-2" required>
                        <option value="">Select</option>
                        <option value="father" {{ old('relationship', $guard->nextOfKin->relationship ?? '') == 'father' ? 'selected' : '' }}>Father</option>
                        <option value="mother" {{ old('relationship', $guard->nextOfKin->relationship ?? '') == 'mother' ? 'selected' : '' }}>Mother</option>
                        <option value="brother" {{ old('relationship', $guard->nextOfKin->relationship ?? '') == 'brother' ? 'selected' : '' }}>Brother</option>
                        <option value="sister" {{ old('relationship', $guard->nextOfKin->relationship ?? '') == 'sister' ? 'selected' : '' }}>Sister</option>
                        <option value="spouse" {{ old('relationship', $guard->nextOfKin->relationship ?? '') == 'spouse' ? 'selected' : '' }}>Spouse</option>
                        <option value="relative" {{ old('relationship', $guard->nextOfKin->relationship ?? '') == 'relative' ? 'selected' : '' }}>Relative</option>
                        <option value="friend" {{ old('relationship', $guard->nextOfKin->relationship ?? '') == 'friend' ? 'selected' : '' }}>Friend</option>
                    </select>
                </div>

                <!-- Phone -->
                <div>
                    <label class="block text-sm font-medium mb-1">Phone Number *</label>
                    <input type="text" name="phone"
                        value="{{ old('phone', $guard->nextOfKin->phone ?? '') }}"
                        required
                        class="w-full border rounded-lg p-2">
                </div>

            </div>

            <!-- Address -->
            <div class="mt-6">
                <label class="block text-sm font-medium mb-1">Address</label>
                <textarea name="address" rows="3"
                    class="w-full border rounded-lg p-2">{{ old('address', $guard->nextOfKin->address ?? '') }}</textarea>
            </div>

            <!-- Buttons -->
            <div class="mt-8 flex justify-between">

                <a href="{{ route('admin.guards.step', [$guard->id, 2]) }}"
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