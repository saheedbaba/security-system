@extends('layouts.admin')

@section('content')

<h1 class="text-2xl font-bold mb-6">
Dashboard
</h1>

<div class="grid grid-cols-4 gap-6">

<div class="bg-white p-6 shadow rounded">

<h3 class="text-gray-500">Total Guards</h3>

<p class="text-3xl font-bold">
{{ $totalGuards ?? 0 }}
</p>

</div>


<div class="bg-white p-6 shadow rounded">

<h3 class="text-gray-500">Pending Vetting</h3>

<p class="text-3xl font-bold">
{{ $pendingVetting ?? 0 }}
</p>

</div>


<div class="bg-white p-6 shadow rounded">

<h3 class="text-gray-500">Approved Guards</h3>

<p class="text-3xl font-bold">
{{ $approvedGuards ?? 0 }}
</p>

</div>


<div class="bg-white p-6 shadow rounded">

<h3 class="text-gray-500">Deployed Guards</h3>

<p class="text-3xl font-bold">
{{ $deployedGuards ?? 0 }}
</p>

</div>

</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
   
    <div class="bg-white p-6 shadow rounded">
        <h3 class="text-gray-500">Total Cover Duty Duration</h3>
        <p class="text-3xl font-bold">
            {{ $totalCoverDutyHours ?? 0 }} hrs
        </p>
        <p class="text-sm text-gray-500 mt-2">
            {{ $totalCoverDutyDays ?? 0 }} days total
        </p>
    </div>

    <div class="bg-white p-6 shadow rounded">
        <h3 class="text-gray-500">This Month's Cover Duty</h3>
        <p class="text-3xl font-bold">
            {{ $currentMonthCoverDutyHours ?? 0 }} hrs
        </p>
        <p class="text-sm text-gray-500 mt-2">
            {{ $currentMonthCoverDutyDays ?? 0 }} days this month
        </p>
    </div>
</div>

@endsection