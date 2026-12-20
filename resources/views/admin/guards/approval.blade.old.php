@extends('layouts.admin')
@section('content')
<div class="bg-white shadow rounded-xl p-6">

    <h2 class="text-xl font-bold mb-4">Approval & Deployment Dashboard</h2>

    <table class="w-full text-sm border">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-2 border">Name</th>
                <th class="p-2 border">Phone</th>
                <th class="p-2 border">Recommendation</th>
                <th class="p-2 border">Deployment</th>
                <th class="p-2 border">Action</th>
            </tr>
        </thead>

        <tbody>
            @foreach($guards as $guard)
                <tr>
                    <td class="p-2 border">
                        {{ $guard->first_name }} {{ $guard->last_name }}
                    </td>

                    <td class="p-2 border">
                        {{ $guard->phone }}
                    </td>

                    <td class="p-2 border">
                        <span class="text-green-600 font-semibold">
                            Recommended
                        </span>
                    </td>

                    <td class="p-2 border">
                    @if($guard->activeDeployment)

                        <strong>{{ $guard->activeDeployment?->client?->name }}</strong><br>

                        <small>{{ $guard->activeDeployment?->site?->name }}</small><br>

                        <small class="text-gray-500">
                            {{ $guard->activeDeployment?->deployment_date }}
                        </small>

                    @else

                        <span class="text-yellow-600">Not Assigned</span>

                    @endif
                </td>

                    <td class="p-2 border">

                        <!-- APPROVE FORM -->
                        <form method="POST"
                              action="{{ route('admin.guards.approve', $guard->id) }}"
                              class="space-y-2">

                            @csrf
                        <div class="grid grid-cols-2 gap-3">
                        

                            
                            <button class="bg-green-600 text-white px-3 py-1 rounded w-full">
                                Approve & Deploy
                            </button>
                        </div>
                        </form>

                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        {{ $guards->links() }}
    </div>

</div>    
@endsection

@push('scripts')
<script>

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