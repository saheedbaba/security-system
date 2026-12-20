@extends('layouts.admin')

@section('content')
<div class="bg-white p-6 rounded shadow">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h2 class="text-xl font-bold">Guard Biometric Headcount</h2>
            <p class="text-sm text-gray-600">Guards who completed biometric verification for the selected month.</p>
        </div>
        <div class="flex items-center gap-2">
            <form method="GET" class="flex items-center gap-2">
                <input type="month" name="month" value="{{ sprintf('%04d-%02d', $year, $month) }}"
                    class="border px-3 py-2 rounded" />
                <input type="text" name="name" placeholder="Search name or phone" value="{{ request('name') }}" class="border px-3 py-2 rounded" />
                <select name="state_filter" class="border px-3 py-2 rounded">
                    <option value="">All states</option>
                    @foreach($states as $s)
                        <option value="{{ $s->id }}" {{ request('state_filter') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                    @endforeach
                </select>
                <button class="bg-blue-600 text-white px-4 py-2 rounded">Filter</button>
            </form>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.guards.headcount.download', request()->query()) }}" class="bg-gray-800 text-white px-4 py-2 rounded">Download PDF</a>
                <a href="{{ route('admin.guards.headcount.download.csv', request()->query()) }}" class="bg-gray-700 text-white px-4 py-2 rounded">Download CSV</a>
            </div>
        </div>
    </div>

    <div class="mb-4 text-sm text-slate-600">Total: <strong>{{ $total }}</strong></div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm border-collapse">
            <thead class="bg-slate-100">
                <tr>
                    <th class="p-3 border text-left">#</th>
                    <th class="p-3 border text-left">Name</th>
                    <th class="p-3 border text-left">Phone</th>
                    <th class="p-3 border text-left">State</th>
                    <th class="p-3 border text-left">Captured At</th>
                </tr>
            </thead>
            <tbody>
                @foreach($guards as $guard)
                    <tr class="hover:bg-slate-50">
                        <td class="p-3 border">{{ $loop->iteration + (($guards->currentPage()-1) * $guards->perPage()) }}</td>
                        <td class="p-3 border">{{ $guard->first_name }} {{ $guard->last_name }}</td>
                        <td class="p-3 border">{{ $guard->phone }}</td>
                        <td class="p-3 border">{{ optional($guard->assignedState)->name ?? 'N/A' }}</td>
                        <td class="p-3 border">{{ optional($guard->fingerprint_captured_at)->toDateTimeString() ?? 'N/A' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $guards->links() }}
    </div>
</div>
@endsection
