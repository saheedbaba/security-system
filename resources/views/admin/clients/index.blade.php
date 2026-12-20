@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto p-4">

    <div class="flex justify-between mb-4">
        <h1 class="text-xl font-bold">Clients</h1>
        <a href="{{ route('admin.clients.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">+ Add Client</a>
    </div>

    <div class="bg-white rounded shadow">
        @if($clients->count())
            <table class="w-full">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-2">Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($clients as $client)
                    <tr class="border-t">
                        <td class="p-2">{{ $client->name }}</td>
                        <td>{{ $client->email }}</td>
                        <td>{{ $client->phone }}</td>
                        <td class="flex gap-2">
                            <a href="{{ route('admin.clients.edit', $client) }}" class="text-blue-600">Edit</a>
                            <a href="{{ route('admin.clients.show', $client->id) }}" class="text-green-600">
                                View
                            </a>
                            <form method="POST" action="{{ route('admin.clients.destroy', $client) }}">
                                @csrf @method('DELETE')
                                <button class="text-red-600">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="mt-4 px-4 pb-4">
                {{ $clients->links() }}
            </div>
        @else
            <p class="p-4 text-gray-600">No clients found.</p>
        @endif
    </div>

</div>
@endsection