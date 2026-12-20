@extends('layouts.admin')

@section('content')
<div class="bg-white p-6 rounded shadow">
    <h2 class="text-lg font-bold mb-4">Reassign Guard</h2>

    <form method="POST">
        @csrf

        <div class="mb-3">
            <label>Client</label>
            <select name='client_id' id="client" class="border p-2 w-full" required>
                <option value=''>Select Location</option>
                @foreach ($clients as $client)
                <option value="{{ $client->id }}">{{ $client->name }}</option>                    
                @endforeach
            </select>
        </div>

        <div class="mb-3">
        <label>New Site</label>
        <select name="client_site_id" id="site" class="w-full border p-2 rounded" required>
            <option value="">Select Site</option>
        </select>
        </div>

        <div class="mb-3">
            <label>Deployment Date</label>
            <input type="date" name="deployment_date" class="border p-2 w-full" required>
        </div>

        <button class="bg-blue-600 text-white px-4 py-2 rounded">
            Reassign
        </button>
    </form>
</div>
@endsection

@push('scripts')    
<script>
const clients = @json($clients);

document.getElementById('client').addEventListener('change', function () {

    let clientId = this.value;
    let siteDropdown = document.getElementById('site');

    siteDropdown.innerHTML = '<option value="">Loading...</option>';

    let client = clients.find(c => c.id == clientId);

    if (client && client.sites.length > 0) {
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