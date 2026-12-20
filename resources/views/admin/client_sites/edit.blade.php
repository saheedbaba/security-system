@extends('layouts.admin')

@section('content')
<div class="max-w-3xl mx-auto">

    <div class="bg-white shadow rounded-2xl p-6">

        <h2 class="text-xl font-semibold mb-6">Edit Client Site</h2>

        <form method="POST" action="{{ route('admin.client-sites.update', $site->id) }}">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Client -->
                <div>
                    <label class="block text-sm font-medium mb-1">Client *</label>
                    <select name="client_id" class="w-full border rounded-lg p-2">
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}"
                                {{ $site->client_id == $client->id ? 'selected' : '' }}>
                                {{ $client->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Site Name -->
                <div>
                    <label class="block text-sm font-medium mb-1">Site Name *</label>
                    <input type="text" name="name"
                        value="{{ old('name', $site->name) }}"
                        class="w-full border rounded-lg p-2">
                </div>

                <!-- State -->
                <div>
                    <label class="block text-sm font-medium mb-1">State</label>
                    <select type="text" name="state" id="state"
                        class="w-full border rounded-lg p-2">
                        <option value="">Select State</option>
                        @foreach ($states as $state)
                            <option value="{{ $state->id }}" {{ old('state', $site->state) == $state->id ? "selected" : '' }}>{{ $state->name }}</option>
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
                        rows="3">{{ old('address', $site->address) }}</textarea>
                </div>

            </div>

            <!-- Buttons -->
            <div class="mt-6 flex justify-between">

                <a href="{{ route('admin.client-sites.index') }}"
                   class="bg-gray-200 px-4 py-2 rounded-lg">
                    Cancel
                </a>

                <button type="submit"
                        class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700">
                    Update Site
                </button>

            </div>

        </form>

    </div>

</div>
@endsection