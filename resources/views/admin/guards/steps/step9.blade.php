@extends('layouts.admin')

@section('content')

<div class="max-w-6xl mx-auto">

    <!-- Progress Bar -->
    <div class="mb-8">
        <div class="flex items-center justify-between text-sm font-medium text-gray-600 mb-3">
            <span class="text-blue-600 font-bold">✅ Step 9: Review & Submit</span>
            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-bold">9 of 10</span>
        </div>

        <div class="w-full bg-gray-200 rounded-full h-3 mt-2 overflow-hidden">
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 h-3 rounded-full" style="width: 90%; transition: width 0.3s;"></div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <div class="lg:col-span-2">
            <div class="bg-white shadow-lg rounded-xl p-8">

                <h2 class="text-2xl font-bold mb-6">Review Application</h2>

        <!-- PERSONAL INFO -->
        <div class="mb-6">
            <h3 class="font-semibold text-lg mb-2">Personal Information</h3>
            <div class="grid grid-cols-2 gap-4 text-sm">
                <p><strong>Name:</strong>{{ $guard->title }} {{ $guard->first_name }} {{ $guard->last_name }} {{ $guard->middle_name }}</p>
                <p><strong>Phone:</strong> {{ $guard->phone }}</p>
                <p><strong>Email:</strong> {{ $guard->email }}</p>
                <p><strong>Date of Birth:</strong> {{ $guard->date_of_birth }}</p>
                <p><strong>Place of Birth:</strong> {{ $guard->place_of_birth }}</p>
                <p><strong>Nationality:</strong> {{ $guard->nationality }}</p>
                <p><strong>Sex:</strong> {{ $guard->sex }}</p>
                <p><strong>Height:</strong> {{ $guard->height }}</p>
                <p><strong>Complexion:</strong> {{ $guard->complexion }}</p>
                <p><strong>Marital Status:</strong> {{ $guard->marital_status }}</p>
                <p><strong>State of Origin:</strong> {{ $guard->state_of_origin }}</p>
                <p><strong>LGA:</strong> {{ $guard->lga }}</p>
                <p><strong>Religion:</strong> {{ $guard->religion }}</p>
                <p><strong>Residential Address:</strong> {{ $guard->residential_address }}</p>
                <p><strong>Permanent Address:</strong> {{ $guard->permanent_address }}</p>
            </div>
            <a href="{{ route('admin.guards.step', [$guard->id, 1]) }}"
               class="text-blue-600 text-sm">Edit</a>
        </div>

        <!-- EMPLOYMENT -->
        <div class="mb-6">
            <h3 class="font-semibold text-lg mb-2">Employment History</h3>

            @foreach($guard->employments as $emp)
                <div class="border p-3 rounded mb-2 text-sm">
                    <p><strong>{{ $emp->job_title }}</strong> at {{ $emp->employer_name }}</p>
                    <p><strong>Address:</strong> {{ $emp->employer_address }}</p>
                    <p><strong>From: </strong>{{ $emp->date_from }} <strong>To: </strong>{{ $emp->date_to }}</p>
                    <p><strong>Reason for Leaving:</strong> {{ $emp->reason_for_leaving }}</p>
                </div>
            @endforeach

            <a href="{{ route('admin.guards.step', [$guard->id, 5]) }}"
               class="text-blue-600 text-sm">Edit</a>
        </div>

        <!-- EDUCATION -->
        <div class="mb-6">
            <h3 class="font-semibold text-lg mb-2">Education</h3>

            @foreach($guard->educations as $edu)
                <div class="border p-3 rounded mb-2 text-sm">
                    <p><strong>{{ $edu->qualification }}</strong></p>
                    <p>{{ $edu->school_name }} ({{ $edu->year }})</p>
                </div>
            @endforeach

            <a href="{{ route('admin.guards.step', [$guard->id, 6]) }}"
               class="text-blue-600 text-sm">Edit</a>
        </div>

        <!-- GUARANTORS -->
        <div class="mb-6">
            <h3 class="font-semibold text-lg mb-2">Guarantors</h3>

            @forelse($guard->guarantors as $g)
                <div class="border p-3 rounded mb-2 text-sm">
                    <p><strong>{{ $g->name }}</strong>{{ $g->relationship ? ' (' . $g->relationship . ')' : '' }}</p>
                    <p><strong>Phone:</strong> {{ $g->phone }}</p>
                    @if($g->email)
                        <p><strong>Email:</strong> {{ $g->email }}</p>
                    @endif
                    <p><strong>Residential Address:</strong> {{ $g->residential_address }}</p>
                    @if($g->permanent_address)
                        <p><strong>Permanent Address:</strong> {{ $g->permanent_address }}</p>
                    @endif
                </div>
            @empty
                <p class="text-sm text-gray-500">No guarantor information has been saved.</p>
            @endforelse

            <a href="{{ route('admin.guards.step', [$guard->id, 7]) }}"
               class="text-blue-600 text-sm">Edit</a>
        </div>

        <!-- DOCUMENTS -->
        <div class="mb-6">
            <h3 class="font-semibold text-lg mb-2">Documents</h3>

            <div class="text-sm grid grid-cols-1 md:grid-cols-2 gap-4">
                @php($documents = $guard->documents)
                @foreach(['photo' => 'Passport Photo', 'id_card' => 'ID Card', 'certificate' => 'Certificate'] as $field => $label)
                    @if($documents && $documents->{$field})
                        @php($documentUrl = asset('storage/' . ltrim($documents->{$field}, '/')))
                        <div>
                            @if(in_array(strtolower(pathinfo($documents->{$field}, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                                <a href="{{ $documentUrl }}" target="_blank" rel="noopener">
                                    <img src="{{ $documentUrl }}" alt="{{ $label }}" class="max-h-48 w-full object-contain rounded mb-2">
                                </a>
                            @endif
                            <a href="{{ $documentUrl }}" target="_blank" rel="noopener" class="text-blue-600 block">View {{ $label }}</a>
                        </div>
                    @endif
                @endforeach

                @if($guard->guarantors->isNotEmpty())
                    @foreach ($guard->guarantors as $item)
                    <div>
                        @if($item->id_file)
                            @php($guarantorIdUrl = asset('storage/' . ltrim($item->id_file, '/')))
                            @if(in_array(strtolower(pathinfo($item->id_file, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                                <a href="{{ $guarantorIdUrl }}" target="_blank" rel="noopener">
                                    <img src="{{ $guarantorIdUrl }}" alt="{{ $item->name }} ID" class="max-h-48 w-full object-contain rounded mb-2">
                                </a>
                            @endif
                            <p class="font-semibold mb-2 capitalize">
                                {{ 'Guarantor Type - ' . $item->id_type }}
                            </p>
                            <p class="font-semibold mb-2 capitalize">
                                {{ 'Guarantor Name - ' . $item->name }}
                            </p>
                        <a href="{{ $guarantorIdUrl }}"
                        target="_blank"
                        rel="noopener"
                        class="text-blue-600 block">View Guarantor ID</a>
                        @endif
                    </div>
                    @endforeach
                @endif
            </div>

            <a href="{{ route('admin.guards.step', [$guard->id, 8]) }}"
               class="text-blue-600 text-sm">Edit</a>
        </div>

        <!-- CONFIRMATION -->
        <form method="POST" action="{{ route('admin.guards.submit', $guard->id) }}">
            @csrf

            <div class="mb-6">
                <label class="flex items-center">
                    <input type="checkbox" name="confirm" required class="mr-2">
                    I confirm that all information provided is accurate.
                </label>
            </div>

            <!-- Buttons -->
            <div class="flex justify-between">
                <a href="{{ route('admin.guards.step', [$guard->id, 8]) }}"
                   class="bg-gray-200 px-4 py-2 rounded-lg">
                    ← Previous
                </a>

                <button type="submit"
                        class="bg-green-600 text-white px-6 py-2 rounded-lg">
                    Submit Application
                </button>
            </div>

        </form>

    </div>

</div>

@endsection