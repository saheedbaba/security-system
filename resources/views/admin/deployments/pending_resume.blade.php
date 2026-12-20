@extends('layouts.admin')

@section('content')

<div class="max-w-7xl mx-auto">

    <!-- Page Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Pending Resume Confirmation
            </h1>

            <p class="text-gray-500">
                Guards deployed but awaiting confirmation of resumption.
            </p>
        </div>

        <a href="{{ route('dashboard') }}"
           class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700">
            Dashboard
        </a>
    </div>

    <div class="flex gap-3 mb-6">

        <a href="{{ route('admin.pending.resume') }}"
        class="px-4 py-2 rounded-lg {{ $status=='pending_resume' ? 'bg-blue-600 text-white':'bg-gray-200' }}">

        Pending
        <span class="ml-2 bg-white text-blue-700 px-2 rounded">
        {{ $pendingCount }}
        </span>

        </a>

        <a href="{{ route('admin.pending.resume',['status'=>'resumed']) }}"
        class="px-4 py-2 rounded-lg {{ $status=='resumed' ? 'bg-green-600 text-white':'bg-gray-200' }}">

        Resumed

        <span class="ml-2 bg-white text-green-700 px-2 rounded">
        {{ $resumedCount }}
        </span>

        </a>

        <a href="{{ route('admin.pending.resume',['status'=>'overdue']) }}"
        class="px-4 py-2 rounded-lg {{ $status=='overdue' ? 'bg-yellow-500 text-white':'bg-gray-200' }}">

        Overdue

        <span class="ml-2 bg-white text-yellow-700 px-2 rounded">
        {{ $overdueCount }}
        </span>

        </a>

        <a href="{{ route('admin.pending.resume',['status'=>'abandoned']) }}"
        class="px-4 py-2 rounded-lg {{ $status=='abandoned' ? 'bg-red-600 text-white':'bg-gray-200' }}">

        Abandoned

        <span class="ml-2 bg-white text-red-700 px-2 rounded">
        {{ $abandonedCount }}
        </span>

        </a>

    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-300 text-green-700 p-4 rounded-lg mb-5">
            {{ session('success') }}
        </div>
    @endif

    @if($deployments->count())

    <div class="bg-white shadow rounded-xl overflow-hidden">

        <table class="min-w-full">

            <thead class="bg-gray-100">

                <tr>

                    <th class="px-4 py-3 text-left">Guard</th>

                    <th class="px-4 py-3 text-left">Client</th>

                    <th class="px-4 py-3 text-left">Site</th>

                    <th class="px-4 py-3 text-center">Deployment Date</th>

                    <th class="px-4 py-3 text-center">Waiting</th>

                    <th class="px-4 py-3 text-center">Action</th>

                </tr>

            </thead>

            <tbody>

            @foreach($deployments as $deployment)

                @php
                    $deploymentDate = \Carbon\Carbon::parse($deployment->deployment_date);
                    $now = now();
                    
                    // Get difference as a DateInterval object
                    $diff = $deploymentDate->diff($now);
                    
                    $days = $diff->days;
                    $hours = $diff->h;
                @endphp
                
                <tr class="border-b hover:bg-gray-50 {{ $days >= 3 ? 'bg-red-50' : '' }}">

                    <td class="px-4 py-3">

                        <div class="font-semibold">

                            {{ $deployment->guardRecord?->full_name }}

                        </div>

                        <div class="text-sm text-gray-500">

                            {{ $deployment->guardRecord?->guard_code }}

                        </div>

                    </td>

                    <td class="px-4 py-3">

                        {{ $deployment->client?->name ?? 'N/A' }}

                    </td>

                    <td>

                    {{ $deployment->site?->name ?? 'Unknown Site' }}

                    </td>

                    <td class="px-4 py-3 text-center">

                        {{ \Carbon\Carbon::parse($deployment->deployment_date)->format('d M Y') }}

                    </td>

                    <td class="px-4 py-3 text-center">
                        @if($days == 0 && $hours == 0)
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-medium">
                                Just now
                            </span>
                        @elseif($days <= 1)
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-medium">
                                {{ $days }}d {{ $hours }}h
                            </span>
                        @elseif($days <= 3)
                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-medium">
                                {{ $days }}d {{ $hours }}h
                            </span>
                        @else
                            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-medium">
                                {{ $days }}d {{ $hours }}h
                            </span>
                        @endif
                    </td>
                    <td class="px-4 py-3">

                        @if($status == 'pending' || $status == 'overdue')

                            <form method="POST"
                                  action="{{ route('admin.deployments.resume', $deployment) }}"
                                  class="inline">

                                @csrf

                                <button type="submit"
                                        class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">

                                    Mark as Resumed

                                </button>
                            </form>

                            <button
                                onclick="openModal({{ $deployment->id }}, '{{ $deployment->guardRecord?->full_name }}')"
                                class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700">

                                Mark as Abandoned

                            </button>

                        @elseif($status == 'resumed')

                            <span class="text-green-600 font-semibold">

                                ✔ Resumed

                            </span>

                            <div class="text-xs text-gray-500">

                                {{ optional($deployment->resumed_at)->format('d M Y H:i') }}

                            </div>

                        @elseif($status == 'abandoned')

                            <span class="text-red-600 font-semibold">

                                ✖ Abandoned @ {{ optional(\carbon\carbon::parse($deployment->abandoned_at))->format('d M Y') }}

                            </span>

                            <div class="text-xs text-gray-500">

                                {{ $deployment->abandonment_reason }}

                            </div>

                        @endif

                    </td>

                </tr>

            @endforeach

            </tbody>

        </table>

    </div>

    <div class="mt-5">

        {{ $deployments->links() }}

    </div>

    @else

        <div class="bg-white shadow rounded-xl p-12 text-center">

            <div class="text-5xl mb-4">
                ✅
            </div>

            <h2 class="text-xl font-bold mb-2">

                No Pending Resume

            </h2>

            <p class="text-gray-500">

                Every deployed guard has already resumed duty.

            </p>

        </div>

    @endif

</div>

<!-- Modal -->

<div id="abandonModal"
     class="fixed inset-0 bg-black bg-opacity-40 hidden items-center justify-center z-50">

    <div class="bg-white rounded-xl w-full max-w-lg p-6">

        <h2 class="text-xl font-bold mb-2">

            Mark Guard as Abandoned

        </h2>

        <p class="text-gray-600 mb-4">

            Guard:
            <span id="guardName" class="font-semibold"></span>

        </p>
                <div class="bg-yellow-50 border border-yellow-300 rounded-lg p-3 mb-4">

            <p class="text-sm text-yellow-800">

                This action will mark the guard as having abandoned
                the deployment and remove them from the Pending Resume list.

            </p>

        </div>

        <div class="mb-4">

            <label class="block font-medium mb-1">
                Date
            </label>

            <input
                type="text"
                value="{{ now()->format('d M Y H:i') }}"
                readonly
                class="w-full border rounded-lg bg-gray-100 p-3">

        </div>

        <form id="abandonForm" method="POST">

            @csrf

            <div>

                <label class="block mb-2 font-medium">

                    Reason

                </label>

                <textarea
                    name="reason"
                    rows="4"
                    minlength="10"
                    required
                    placeholder="Explain why the guard failed to resume duty..."
                    class="w-full border rounded-lg p-3"></textarea>

            </div>

            <div class="flex justify-end gap-3 mt-5">

                <button type="button"
                        onclick="closeModal()"
                        class="bg-gray-300 px-4 py-2 rounded">

                    Cancel

                </button>

                <button
                    id="submitAbandon"
                    class="bg-red-600 text-white px-5 py-2 rounded">

                    Submit

                </button>

            </div>

        </form>

    </div>

</div>

@endsection

@push('scripts')

<script>
const abandonRoute = "{{ route('admin.deployments.abandon', ':id') }}";


function openModal(id, name)
{
    document.getElementById('guardName').innerText = name;

    document.getElementById('abandonModal').classList.remove('hidden');
    document.getElementById('abandonModal').classList.add('flex');

    document.getElementById('abandonForm').action =
        abandonRoute.replace(':id', id);
}

function closeModal()
{
    document.getElementById('abandonModal').classList.add('hidden');
    document.getElementById('abandonModal').classList.remove('flex');
}

document.getElementById('abandonForm').addEventListener('submit', function () {

    document.getElementById('submitAbandon').disabled = true;

    document.getElementById('submitAbandon').innerText = 'Processing...';

});
</script>

@endpush