@extends('layouts.admin')

@section('content')

<div class="max-w-7xl mx-auto">

```
{{-- Page Header --}}
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Guard Approval Dashboard</h1>
        <p class="text-gray-500">
            Guards recommended by vetting awaiting management approval.
        </p>
    </div>
</div>

{{-- Flash Messages --}}
@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        {{ session('error') }}
    </div>
@endif

{{-- Table Card --}}
<div class="bg-white shadow rounded-xl overflow-hidden">
    <div class="p-4 border-b">
        <h2 class="font-semibold text-gray-700">Pending Approvals</h2>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Photo</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Guard</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Phone</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">State</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Vetting</th>
                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Action</th>
                </tr>
            </thead>

            <tbody class="bg-white divide-y divide-gray-100">
                @forelse($guards as $guard)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            @if($guard->photo)
                                <img src="{{ asset('storage/'.$guard->photo) }}"
                                     class="h-12 w-12 rounded-full object-cover border">
                            @else
                                <div class="h-12 w-12 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 text-sm">
                                    N/A
                                </div>
                            @endif
                        </td>

                        <td class="px-4 py-3">
                            <div class="font-medium text-gray-900">{{ $guard->full_name }}</div>
                            <div class="text-sm text-gray-500">{{ $guard->guard_code }}</div>
                        </td>

                        <td class="px-4 py-3 text-sm text-gray-700">{{ $guard->phone }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700">{{ optional($guard->assignedState)->name }}</td>

                        <td class="px-4 py-3">
                            <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700 font-medium">
                                Recommended
                            </span>
                        </td>

                        <td class="px-4 py-3 text-right">
                            <div class="flex justify-end gap-2">

                                <a href="{{ route('admin.guards.show', $guard) }}"
                                   class="px-3 py-2 text-sm bg-gray-100 hover:bg-gray-200 rounded-lg">
                                    View
                                </a>

                                <form method="POST"
                                      action="{{ route('admin.guards.approve', $guard) }}">
                                    @csrf
                                    <button type="submit"
                                            class="px-3 py-2 text-sm bg-green-600 text-white rounded-lg hover:bg-green-700">
                                        Approve
                                    </button>
                                </form>

                                <form method="POST"
                                      action="{{ route('admin.guards.reject', $guard) }}"
                                      onsubmit="return confirm('Reject this guard?')">
                                    @csrf
                                    <button type="submit"
                                            class="px-3 py-2 text-sm bg-red-600 text-white rounded-lg hover:bg-red-700">
                                        Reject
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-gray-500">
                            No guards awaiting approval.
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
