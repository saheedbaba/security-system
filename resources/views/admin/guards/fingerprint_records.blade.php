@extends('layouts.admin')

@section('content')
<div class="bg-white p-6 rounded shadow">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h2 class="text-xl font-bold">Fingerprint Match Records</h2>
            <p class="text-sm text-gray-600">Successful monthly fingerprint verifications and identifications.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.fingerprint.records.download', request()->query()) }}" class="bg-gray-800 text-white px-4 py-2 rounded">Download PDF</a>
            <a href="{{ route('admin.fingerprint.records.download.csv', request()->query()) }}" class="bg-gray-700 text-white px-4 py-2 rounded">Download CSV</a>
        </div>
    </div>

    <form method="GET" class="grid gap-4 lg:grid-cols-4 mb-6">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Month</label>
            <input type="month" name="month" value="{{ sprintf('%04d-%02d', $year, $month) }}" class="w-full border rounded-lg px-3 py-2" />
        </div>
        <!-- <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Method</label>
            <select name="method" class="w-full border rounded-lg px-3 py-2">
                <option value="">All methods</option>
                <option value="verify" {{ request('method') === 'verify' ? 'selected' : '' }}>Verify</option>
                <option value="identify" {{ request('method') === 'identify' ? 'selected' : '' }}>Identify</option>
            </select>
        </div> -->
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Guard name</label>
            <input type="text" name="guard_name" value="{{ request('guard_name') }}" placeholder="Search guard" class="w-full border rounded-lg px-3 py-2" />
        </div>
        <div class="flex items-end">
            <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg">Filter</button>
        </div>
    </form>

    <div class="overflow-x-auto">
        <table class="w-full text-sm border-collapse">
            <thead class="bg-slate-100">
                <tr>
                    <th class="p-3 border text-left">#</th>
                    <th class="p-3 border text-left">Scanned At</th>
                    <th class="p-3 border text-left">Method</th>
                    <th class="p-3 border text-left">Guard</th>
                    <th class="p-3 border text-left">Matched Guard</th>
                    <th class="p-3 border text-left">Deployment Status</th>
                    <th class="p-3 border text-left">Score</th>
                    <th class="p-3 border text-left">Recorded By</th>
                </tr>
            </thead>
            <tbody>
                @foreach($records as $record)
                    <tr class="hover:bg-slate-50">
                        <td class="p-3 border">{{ $loop->iteration + (($records->currentPage() - 1) * $records->perPage()) }}</td>
                        <td class="p-3 border">{{ $record->created_at->toDateTimeString() }}</td>
                        <td class="p-3 border">{{ ucfirst($record->method) }}</td>
                        <td class="p-3 border">{{ optional($record->scannedGuard)->first_name ? $record->scannedGuard->first_name . ' ' . $record->scannedGuard->last_name : 'N/A' }}</td>
                        <td class="p-3 border">{{ optional($record->identifiedGuard)->first_name ? $record->identifiedGuard->first_name . ' ' . $record->identifiedGuard->last_name : 'N/A' }}</td>
                        @php
                            $guard = $record->identifiedGuard;
                            $status = $guard?->deployment_status;
                        @endphp

                        <td class="p-3 border">

                            @if($status === 'active')
                                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700 font-semibold">
                                    Active Deployment
                                </span>

                                @if($guard->resumedDeployment && $guard->resumedDeployment->site)
                                    <div class="text-xs text-gray-500 mt-1">
                                        {{ $guard->resumedDeployment->client?->name }} - {{ $guard->resumedDeployment->site?->name }}
                                    </div>
                                @endif

                            @elseif($status === 'pending_resume')
                                <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-700 font-semibold">
                                    Pending Resume
                                </span>

                            @elseif($status === 'abandoned')
                                <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-700 font-semibold">
                                    Abandoned
                                </span>

                            @elseif($status === 'cover_duty')
                                <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-700 font-semibold">
                                    Cover Duty
                                </span>

                            @else
                                <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-700 font-semibold">
                                    Not Deployed
                                </span>
                            @endif

                        </td>
                        <td class="p-3 border">{{ $record->score ?? '-' }}</td>
                        <td class="p-3 border">{{ optional($record->createdBy)->name ?? 'System' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $records->links() }}
    </div>
</div>
@endsection
