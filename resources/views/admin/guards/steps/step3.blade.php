@extends('layouts.admin')

@section('content')

<div class="max-w-6xl mx-auto">

    <!-- Progress Bar -->
    <div class="mb-8">
        <div class="flex items-center justify-between text-sm font-medium text-gray-600 mb-3">
            <span class="text-blue-600 font-bold">👥 Step 3: Next of Kin</span>
            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-bold">3 of 10</span>
        </div>

        <div class="w-full bg-gray-200 rounded-full h-3 mt-2 overflow-hidden">
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 h-3 rounded-full" style="width: 30%; transition: width 0.3s;"></div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <div class="lg:col-span-2">
            <div class="bg-white shadow-lg rounded-xl p-8">

                <h2 class="text-2xl font-bold mb-6 pb-4 border-b-2 border-blue-500">Next of Kin Information</h2>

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
                        <option value="son" {{ old('relationship', $guard->nextOfKin->relationship ?? '') == 'son' ? 'selected' : '' }}>Son</option>
                        <option value="daughter" {{ old('relationship', $guard->nextOfKin->relationship ?? '') == 'daughter' ? 'selected' : '' }}>Daughter</option>
                        <option value="brother" {{ old('relationship', $guard->nextOfKin->relationship ?? '') == 'brother' ? 'selected' : '' }}>Brother</option>
                        <option value="sister" {{ old('relationship', $guard->nextOfKin->relationship ?? '') == 'sister' ? 'selected' : '' }}>Sister</option>
                        <option value="spouse" {{ old('relationship', $guard->nextOfKin->relationship ?? '') == 'spouse' ? 'selected' : '' }}>Spouse</option>
                        <option value="relative" {{ old('relationship', $guard->nextOfKin->relationship ?? '') == 'relative' ? 'selected' : '' }}>Relative</option>
                        <option value="friend" {{ old('relationship', $guard->nextOfKin->relationship ?? '') == 'friend' ? 'selected' : '' }}>Friend</option>
                    </select>
                </div>

                <!-- Phone -->
                <div>
                    <label class="block text-sm font-medium mb-1">Phone Number</label>
                    <input type="text" name="phone"
                        value="{{ old('phone', $guard->nextOfKin->phone ?? '') }}"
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
                    <div class="mt-8 pt-6 border-t-2 border-gray-200 flex justify-between gap-4">
                        <a href="{{ route('admin.guards.step', [$guard->id, 2]) }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-3 rounded-lg font-medium transition">← Previous</a>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-medium transition shadow-md">Save & Continue →</button>
                    </div>

                </form>

            </div>
        </div>

        <div>
            <div class="bg-white shadow-lg rounded-xl p-6 sticky top-6">
                <h3 class="text-lg font-bold mb-4 pb-3 border-b-2 border-blue-500">Helpful Info</h3>
                <p class="text-sm text-gray-600">Keep next-of-kin contact accurate for emergency contact and verification.</p>
            </div>
        </div>

    </div>

</div>

@endsection