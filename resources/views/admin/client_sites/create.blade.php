@extends('layouts.admin')

@section('content')
<div class="max-w-3xl mx-auto">

    <div class="bg-white shadow rounded-2xl p-6">

        <h2 class="text-xl font-semibold mb-6">Add Client Site</h2>

        <form method="POST" action="{{ route('admin.client-sites.store') }}">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Client -->
                <div>
                    <label class="block text-sm font-medium mb-1">Client *</label>
                    <select name="client_id" class="w-full border rounded-lg p-2">
                        <option value="">Select Client</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}"
                                {{ old('client_id') == $client->id ? 'selected' : '' }}>
                                {{ $client->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('client_id')
                        <p class="text-red-500 text-sm">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Site Name -->
                <div>
                    <label class="block text-sm font-medium mb-1">Site Name *</label>
                    <input type="text" name="site_name"
                        value="{{ old('site_name') }}"
                        class="w-full border rounded-lg p-2">
                    @error('site_name')
                        <p class="text-red-500 text-sm">{{ $message }}</p>
                    @enderror
                </div>

                <!-- State -->
                <div>
                    <label class="block text-sm font-medium mb-1">State</label>
                    <select type="text" name="state" id="state"
                        class="w-full border rounded-lg p-2">
                        <option value="">Select State</option>
                        @foreach ($states as $state)
                            <option value="{{ $state->id }}">{{ $state->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- lga -->
                <div>
                    <label class="block text-sm font-medium mb-1">Lga</label>
                    <select type="text" name="lga" id="lga"
                        class="w-full border rounded-lg p-2">
                        <option value="">Select Lga</option>
                    </select>
                </div>

                <!-- Address -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-1">Address</label>
                    <textarea name="address"
                        class="w-full border rounded-lg p-2"
                        rows="3">{{ old('address') }}</textarea>
                </div>

            </div>

            <!-- Buttons -->
            <div class="mt-6 flex justify-between">

                <a href="{{ route('admin.client-sites.index') }}"
                   class="bg-gray-200 px-4 py-2 rounded-lg">
                    Cancel
                </a>

                <button type="submit"
                        class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                    Save Site
                </button>

            </div>

        </form>

    </div>

</div>
@endsection
@push('scripts')
<script>
    // Ensure $states includes the 'lgas' relationship from your controller
    const states = @json($states);

    document.getElementById('state').addEventListener('change', function () {
        let stateId = this.value;
        let lgaDropdown = document.getElementById('lga');

        // Clear and show loading
        lgaDropdown.innerHTML = '<option value="">Select Lga</option>';

        // Find the selected state object
        let state = states.find(s => s.id == stateId);

        if (state && state.lgas && state.lgas.length > 0) {
            // Build options string first (more performant than multiple innerHTML additions)
            let options = '<option value="">Select Lga</option>';
            
            state.lgas.forEach(lga => {
                options += `<option value="${lga.id}">${lga.name}</option>`;
            });

            lgaDropdown.innerHTML = options;
        } else {
            lgaDropdown.innerHTML = '<option value="">No lga available</option>';
        }
    });
</script>
@endpush