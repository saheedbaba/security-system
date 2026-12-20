@extends('layouts.admin')

@section('content')

<div class="max-w-7xl mx-auto">

```
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Guard Deployment Dashboard</h1>
        <p class="text-gray-500">
            Approved guards available for deployment.
        </p>
    </div>
</div>

@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white shadow rounded-xl overflow-hidden">
    <div class="p-4 border-b">
        <h2 class="font-semibold text-gray-700">Available Guards</h2>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Guard</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Phone</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">State</th>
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

                        <td class="px-4 py-3 text-sm text-gray-700">{{ $guard->phone }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700">{{ optional($guard->assignedState)->name }}</td>

                        <td class="px-4 py-3">
                            <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-700 font-medium">
                                Approved
                            </span>
                        </td>

                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.guards.deploy.form', $guard) }}"
                               class="inline-flex items-center px-3 py-2 text-sm bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                                Deploy
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-10 text-center text-gray-500">
                            No approved guards available for deployment.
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
```

</div>
@endsection
