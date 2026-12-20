@extends('layouts.admin')

@section('content')
<div class="bg-white p-6 rounded shadow">
    <h2 class="text-xl font-bold mb-4">Assign Cover Duty</h2>

    <div class="mb-6 p-4 bg-blue-50 border border-blue-100 rounded">
        <p class="font-semibold">Current deployment</p>
        <p>{{ $guard->first_name }} {{ $guard->last_name }} is currently deployed at:</p>
        <p class="mt-2 font-medium">{{ optional($guard->activeDeployment->client)->name }} - {{ optional($guard->activeDeployment->site)->fullLocation() }}</p>
        <p class="text-sm text-gray-600">Do not select the same site for a cover-duty assignment.</p>
    </div>

    <form method="POST">
        @csrf

        <div class="mb-4">
            <label class="block font-semibold mb-1">Client</label>
            <select name="client_id" id="client" class="border p-2 w-full rounded" required>
                <option value="">Select Client</option>
                @foreach($clients as $client)
                    <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>{{ $client->name }}</option>
                @endforeach
            </select>
            @error('client_id')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-1">Cover Site</label>
            <select name="client_site_id" id="site" class="border p-2 w-full rounded" required>
                <option value="">Select Site</option>
            </select>
            @error('client_site_id')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-1">Cover Start Date</label>
            <input type="date" name="deployment_date" value="{{ old('deployment_date') }}" class="border p-2 w-full rounded" required>
            @error('deployment_date')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-1">Cover End Date</label>
            <input type="date" name="end_date" value="{{ old('end_date') }}" class="border p-2 w-full rounded" required>
            @error('end_date')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-1">Notes (optional)</label>
            <textarea name="note" rows="3" class="border p-2 w-full rounded">{{ old('note') }}</textarea>
            @error('note')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>

        <button class="bg-blue-600 text-white px-4 py-2 rounded">Assign Cover Duty</button>
    </form>
</div>
@endsection

@push('scripts')
<script>
const clients = @json($clients);

const clientDropdown = document.getElementById('client');
const siteDropdown = document.getElementById('site');

clientDropdown.addEventListener('change', function () {
    const clientId = this.value;
    const client = clients.find(c => c.id == clientId);

    siteDropdown.innerHTML = '<option value="">Loading...</option>';

    if (client && client.sites.length) {
        siteDropdown.innerHTML = '<option value="">Select Site</option>';
        client.sites.forEach(site => {
            siteDropdown.innerHTML += `<option value="${site.id}">${site.name}</option>`;
        });
    } else {
        siteDropdown.innerHTML = '<option value="">No sites available</option>';
    }
});
</script>
@endpush
