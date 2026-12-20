@extends('layouts.admin')

@section('content')
<div class="bg-white p-6 rounded shadow">

    <div class="flex justify-between mb-4">
        <h2 class="text-xl font-bold">Client Sites</h2>

        <a href="{{ route('admin.client-sites.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded">
            + Add Site
        </a>
    </div>

    <table class="w-full border text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-2 border">Client</th>
                <th class="p-2 border">Site Name</th>
                <th class="p-2 border">Address</th>
                <th class="p-2 border">State</th>
                <th class="p-2 border">Lga</th>
                <th class="p-2 border">Action</th>
            </tr>
        </thead>

        <tbody>
            @foreach($sites as $site)
                <tr>
                    <td class="p-2 border">{{ $site->client->name }}</td>
                    <td class="p-2 border">{{ $site->name }}</td>
                    <td class="p-2 border">{{ $site->address }}</td>
                    <td class="p-2 border">{{ $site->state_detail->name }}</td>
                    <td class="p-2 border">{{ $site->lga_detail->name ?? 'N/A' }}</td>
                    <td class="p-2 border">
                        <a href="{{ route('admin.client-sites.edit', $site->id) }}"
                        class="text-blue-600">Edit</a>

                        <form method="POST"
                            action="{{ route('admin.client-sites.destroy', $site->id) }}"
                            onsubmit="return confirm('Delete this site?')">
                            @csrf
                            @method('DELETE')

                            <button class="text-red-600">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection