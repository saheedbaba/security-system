<div class="bg-white shadow rounded-xl p-6 mb-6">

    <h2 class="text-xl font-bold mb-4">Application Status</h2>

    <p class="mb-2">
        <strong>Status:</strong>
        <span class="px-2 py-1 rounded text-white
            @if($guard->status == 'approved') bg-green-500
            @elseif($guard->status == 'rejected') bg-red-500
            @else bg-yellow-500
            @endif">
            {{ ucfirst($guard->status) }}
        </span>
    </p>

    @if($guard->status == 'rejected')
        <p class="text-red-600"><strong>Reason:</strong> {{ $guard->rejection_reason }}</p>
    @endif

    @if($guard->status == 'submitted')
        <div class="flex gap-4 mt-4">

            <!-- Approve -->
            <form method="POST" action="{{ route('admin.guards.approve', $guard->id) }}">
                @csrf
                <button class="bg-green-600 text-white px-4 py-2 rounded">
                    Approve
                </button>
            </form>

            <!-- Reject -->
            <form method="POST" action="{{ route('admin.guards.reject', $guard->id) }}">
                @csrf

                <input type="text"
                       name="reason"
                       placeholder="Reason for rejection"
                       required
                       class="border p-2 rounded">

                <button class="bg-red-600 text-white px-4 py-2 rounded">
                    Reject
                </button>
            </form>

        </div>
    @endif

</div>