@extends('layouts.admin')

@section('content')

<div class="max-w-7xl mx-auto">

<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Active Guards Dashboard</h1>
        <p class="text-gray-500">
            Guards currently deployed and on active duty.
        </p>
    </div>
</div>

<div class="bg-white shadow rounded-xl overflow-hidden">
    <div class="p-4 border-b">
        <h2 class="font-semibold text-gray-700">Active Deployments</h2>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Guard</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Client</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Site</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Start Date</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Action</th>
                </tr>
            </thead>

            <tbody class="bg-white divide-y divide-gray-100">
                @forelse($guards as $guard)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <div class="font-medium text-gray-900">{{ $guard->full_name }}</div>
                            <div class="text-sm text-gray-500">{{ $guard->guard_code }}</div>
                        </td>

                        <td class="px-4 py-3 text-sm text-gray-700">
                            {{ optional(optional($guard->activeDeployment)->client)->name }}
                        </td>

                        <td class="px-4 py-3 text-sm text-gray-700">
                            {{ optional(optional($guard->activeDeployment)->site)->name }}
                        </td>

                        <td class="px-4 py-3 text-sm text-gray-700">
                            {{ optional(\Carbon\Carbon::parse($guard->activeDeployment->deployment_date))->format('d M Y') }}
                        </td>

                        <td class="px-4 py-3">
                            <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700 font-medium">
                                Active
                            </span>
                        </td>

                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.guards.show', $guard) }}"
                               class="px-3 py-2 text-sm bg-gray-100 hover:bg-gray-200 rounded-lg">
                                View
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-gray-500">
                            No active deployments found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-4 border-t">
        {{ $guards->links() }}
    </div>
</div>


</div>
@endsection
