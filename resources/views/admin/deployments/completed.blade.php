@extends('layouts.admin')

@section('content')

<div class="max-w-7xl mx-auto">

```
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            Completed Deployments
        </h1>

        <p class="text-gray-500">
            Guards whose deployments ended normally and are available for redeployment.
        </p>
    </div>
</div>

@if(session('success'))
    <div class="bg-green-100 border border-green-300 text-green-700 p-4 rounded-lg mb-5">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="bg-red-100 border border-red-300 text-red-700 p-4 rounded-lg mb-5">
        {{ session('error') }}
    </div>
@endif

<div class="bg-white shadow rounded-xl overflow-hidden">

    <table class="min-w-full">

        <thead class="bg-gray-100">
            <tr>
                <th class="px-4 py-3 text-left">Guard</th>
                <th class="px-4 py-3 text-left">Last Client</th>
                <th class="px-4 py-3 text-left">Last Site</th>
                <th class="px-4 py-3 text-center">Started</th>
                <th class="px-4 py-3 text-center">Ended</th>
                <th class="px-4 py-3 text-center">Action</th>
            </tr>
        </thead>

        <tbody>

        @foreach($deployments as $deployment)

            <tr class="border-b hover:bg-gray-50">

                <td class="px-4 py-3">
                    <div class="font-semibold">
                        {{ $deployment->guardRecord->full_name }}
                    </div>

                    <div class="text-sm text-gray-500">
                        {{ $deployment->guardRecord->guard_code }}
                    </div>
                </td>

                <td class="px-4 py-3">
                    {{ $deployment->client?->name ?? 'N/A' }}
                </td>

                <td class="px-4 py-3">
                    {{ $deployment->site?->name ?? 'N/A' }}
                </td>

                <td class="px-4 py-3 text-center">
                    {{ \Carbon\Carbon::parse($deployment->deployment_date)->format('d M Y') }}
                </td>

                <td class="px-4 py-3 text-center">
                    {{ \Carbon\Carbon::parse($deployment->end_date)->format('d M Y') }}
                </td>

                <td class="px-4 py-3">

                    <div class="flex justify-center gap-2">

                        <a href="{{ route('admin.guards.deploy.form', $deployment->guardRecord->id) }}"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded">
                            Redeploy
                        </a>

                        <form method="POST"
                              action="{{ route('admin.guards.inactive', $deployment->guardRecord->id) }}">
                            @csrf

                            <button class="bg-gray-700 hover:bg-gray-800 text-white px-3 py-1 rounded"
                                    onclick="return confirm('Mark this guard as inactive?')">
                                Inactive
                            </button>
                        </form>

                    </div>

                </td>

            </tr>

        @endforeach

        </tbody>

    </table>

</div>

<div class="mt-5">
    {{ $deployments->links() }}
</div>
```

</div>

@endsection
