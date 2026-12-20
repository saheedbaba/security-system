@extends('layouts.admin')

@section('content')

<div class="max-w-6xl mx-auto">

    <!-- Progress Bar -->
    <div class="mb-8">
        <div class="flex items-center justify-between text-sm font-medium text-gray-600 mb-3">
            <span class="text-blue-600 font-bold">🧾 Step 2: Parents Information</span>
            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-bold">2 of 10</span>
        </div>

        <div class="w-full bg-gray-200 rounded-full h-3 mt-2 overflow-hidden">
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 h-3 rounded-full" style="width: 20%; transition: width 0.3s;"></div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <div class="lg:col-span-2">
            <div class="bg-white shadow-lg rounded-xl p-8">

                <h2 class="text-2xl font-bold mb-6 pb-4 border-b-2 border-blue-500">Parents Information</h2>

                <form method="POST" action="{{ route('admin.guards.save.step', [$guard->id, 2]) }}">
                    @csrf

                    <div class="space-y-6">

                        <!-- Father Section -->
                        <h3 class="text-lg font-semibold mb-4 text-gray-700">Father's Details</h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Father's Name</label>
                                <input type="text" name="father_name"
                                value="{{ old('father_name', $guard->parent->father_name ?? '') }}"
                                class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500">                
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Nationality</label>
                                <input type="text" name="father_nationality"
                                value="{{ old('father_nationality', $guard->parent->father_nationality ?? '') }}"
                                class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">State</label>
                                <select name="father_state" class="state w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="">Select State</option>
                                    @foreach(\App\Models\State::All() as $state)
                                    <option value="{{ $state->id }}" {{ old('father_state', $guard->parent->father_state ??  '') == $state->id ? 'selected' : '' }}>{{ $state->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">LGA</label>
                                <select name="father_lga" class="lga w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="">Select Lga</option>
                                    @if($guard->parent && $guard->parent->father_lga)
                                        @foreach(\App\Models\State::where('id', $guard->parent->father_state)->first()->lgas as $lga)
                                        <option value="{{ $lga->id }}" {{ $lga->id == $guard->parent->father_lga ? 'selected' : '' }}>{{ $lga->name }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Occupation</label>
                                <input type="text" name="father_occupation"
                                value="{{ old('father_occupation', $guard->parent->father_occupation ?? '') }}"
                                class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Phone</label>
                                <input type="text" name="father_phone"
                                value="{{ old('father_phone', $guard->parent->father_phone ?? '') }}"
                                class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>

                        </div>

                        <div class="mt-6">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Address</label>
                            <textarea name="father_address" rows="3" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('father_address', $guard->parent->father_address ?? '') }}</textarea>
                        </div>

                        <!-- Mother Section -->
                        <h3 class="text-lg font-semibold mt-8 mb-4 text-gray-700">Mother's Details</h3>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Mother's Name</label>
                            <input type="text" name="mother_name"
                            value="{{ old('mother_name', $guard->parent->mother_name ?? '') }}"
                            class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>

                    </div>

                    <!-- Buttons -->
                    <div class="mt-8 pt-6 border-t-2 border-gray-200 flex justify-between gap-4">
                        <a href="{{ route('admin.guards.step', [$guard->id, 1]) }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-3 rounded-lg font-medium transition">← Previous</a>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-medium transition shadow-md">Save & Continue →</button>
                    </div>

                </form>

            </div>
        </div>

        <div>
            <div class="bg-white shadow-lg rounded-xl p-6 sticky top-6">
                <h3 class="text-lg font-bold mb-4 pb-3 border-b-2 border-blue-500">Helpful Info</h3>
                <p class="text-sm text-gray-600">Provide accurate parent details — this helps background checks and next-of-kin verification.</p>
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 mt-4 text-sm text-blue-800">
                    <p><strong>💡 Tip:</strong> Use full legal names where possible.</p>
                </div>
            </div>
        </div>

    </div>

</div>

<script>
document.addEventListener('change', function (e) {

    if (e.target.classList.contains('state')) {

        let stateSelect = e.target;
        let lgaSelect = document.querySelector('.lga');

        let stateId = stateSelect.value;

        lgaSelect.innerHTML = '<option>Loading...</option>';

        if (stateId) {
            fetch(`/admin/lgas/${stateId}`)
                .then(res => res.json())
                .then(data => {
                    lgaSelect.innerHTML = '<option value="">Select LGA</option>';

                    data.forEach(lga => {
                        lgaSelect.innerHTML += `<option value="${lga.id}">${lga.name}</option>`;
                    });
                });
        } else {
            lgaSelect.innerHTML = '<option value="">Select LGA</option>';
        }
    }

});
</script>
@endsection