@extends('layouts.admin')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white shadow rounded-xl p-6">

        <h1 class="text-2xl font-bold text-gray-800 mb-6">
            Deploy Guard
        </h1>

        <div class="mb-6 p-4 bg-gray-50 rounded-lg">
            <p class="font-semibold">{{ $guard->full_name }}</p>
            <p class="text-sm text-gray-500">{{ $guard->guard_code }}</p>
        </div>

        <form method="POST"
              action="{{ route('admin.guards.deploy.store', $guard) }}"
              class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Client</label>
                <select name="client_id" class="w-full border rounded-lg px-3 py-2" required>
                    <option value="">Select Client</option>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}">
                            {{ $client->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Site</label>
                <select name="site_id" class="w-full border rounded-lg px-3 py-2" required>
                    <option value="">Select Site</option>
                    @foreach($clients as $client)
                        @foreach($client->sites as $site)
                            <option value="{{ $site->id }}">
                                {{ $client->name }} - {{ $site->name }}
                            </option>
                        @endforeach
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Start Date</label>
                    <input type="date" name="deployment_date"
                           class="w-full border rounded-lg px-3 py-2" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">End Date</label>
                    <input type="date" name="end_date"
                           class="w-full border rounded-lg px-3 py-2">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Deployment Status</label>
                <select name="status" class="w-full border rounded-lg px-3 py-2" required>
                    <option value="active">Active</option>
                    <option value="resumed">Resumed</option>
                    <option value="pending_resume">Pending Resume</option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_cover" value="1"
                       class="rounded border-gray-300">
                <span class="text-sm text-gray-700">This is a cover duty</span>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Note</label>
                <textarea name="note" rows="3"
                          class="w-full border rounded-lg px-3 py-2"></textarea>
            </div>

            <div class="flex justify-end gap-3 pt-4">
                <a href="{{ route('admin.guards.deployment') }}"
                   class="px-4 py-2 border rounded-lg text-gray-700 hover:bg-gray-50">
                    Cancel
                </a>

                <button type="submit"
                        class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                    Deploy Guard
                </button>
            </div>
        </form>
    </div>
</div>
@endsection