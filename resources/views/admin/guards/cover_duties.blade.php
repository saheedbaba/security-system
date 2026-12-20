@extends('layouts.admin')

@section('content')
<div class="bg-white p-6 rounded shadow">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h2 class="text-xl font-bold">Cover Duty Assignments</h2>
            <p class="text-sm text-gray-600">Active and historical cover-duty assignments.</p>
        </div>
        <a href="{{ route('admin.guards.deployments') }}" class="bg-gray-800 text-white px-4 py-2 rounded">Add Cover Duty <span class="ml-2">+</span></a>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-4 mb-6">
        <div class="bg-slate-50 p-4 rounded-lg shadow-sm border">
            <p class="text-sm uppercase tracking-wide text-slate-500">Total Cover Duty</p>
            <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $totalCoverDutyDays ?? 0 }} days</p>
            <p class="text-sm text-slate-600">{{ ($totalCoverDutyDays ?? 0) * 24 }} hours</p>
        </div>
        <div class="bg-slate-50 p-4 rounded-lg shadow-sm border">
            <p class="text-sm uppercase tracking-wide text-slate-500">Current Month</p>
            <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $currentMonthCoverDutyDays ?? 0 }} days</p>
            <p class="text-sm text-slate-600">{{ ($currentMonthCoverDutyDays ?? 0) * 24 }} hours</p>
        </div>
        <div class="bg-slate-50 p-4 rounded-lg shadow-sm border">
            <p class="text-sm uppercase tracking-wide text-slate-500">Monthly Guard Totals</p>
            <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $coverDutyMonthlyTotals->count() }}</p>
            <p class="text-sm text-slate-600">guard-month combinations</p>
        </div>
    </div>

    <div class="bg-white p-4 rounded-lg shadow-sm border mb-6 overflow-x-auto">
        <h3 class="text-lg font-semibold mb-3">Cover Duty Duration by Guard / Month</h3>
        <table class="w-full text-sm border-collapse">
            <thead class="bg-slate-100">
                <tr>
                    <th class="p-3 text-left border">Guard</th>
                    <th class="p-3 text-left border">Month</th>
                    <th class="p-3 text-right border">Days</th>
                    <th class="p-3 text-right border">Hours</th>
                </tr>
            </thead>
            <tbody>
                @forelse($coverDutyMonthlyTotals as $summary)
                    <tr class="hover:bg-slate-50">
                        <td class="p-3 border">{{ $summary['guard_name'] }}</td>
                        <td class="p-3 border">{{ $summary['month'] }}</td>
                        <td class="p-3 text-right border">{{ $summary['days'] }}</td>
                        <td class="p-3 text-right border">{{ $summary['hours'] }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="p-4 text-center text-slate-600">No cover duty history available.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <table class="w-full text-sm border">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-2 border">Guard</th>
                <th class="p-2 border">From</th>
                <th class="p-2 border">Cover Location</th>
                <th class="p-2 border">Start Date</th>
                <th class="p-2 border">End Date</th>
                <th class="p-2 border">Assigned By</th>
                <th class="p-2 border">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($coverDuties as $cover)
                <tr>
                    <td class="p-2 border">{{ $cover->guardRecord->first_name ?? '-' }} {{ $cover->guardRecord->last_name ?? '-' }}</td>
                    <td class="p-2 border">
                        {{ optional($cover->guardRecord->activeDeployment?->client)->name ?? 'N/A' }} - {{ optional($cover->guardRecord->activeDeployment?->site)->name ?? 'N/A' }}
                    </td>
                    <td class="p-2 border">{{ optional($cover->client)->name }} - {{ optional($cover->site)->fullLocation() }}</td>
                    <td class="p-2 border">{{ $cover->deployment_date }}</td>
                    <td class="p-2 border">{{ $cover->end_date }}</td>
                    <td class="p-2 border">{{ optional($cover->manager)->name ?? 'N/A' }}</td>
                    <td class="p-2 border">
                        @if($cover->end_date && $cover->end_date < now()->toDateString())
                            <span class="bg-gray-400 text-white px-2 py-1 rounded text-xs">Completed</span>
                        @else
                            <span class="bg-green-500 text-white px-2 py-1 rounded text-xs">Cover Active</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        {{ $coverDuties->links() }}
    </div>
</div>
@endsection
