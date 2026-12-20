@extends('layouts.admin')

@section('content')

<div class="max-w-6xl mx-auto">

    <!-- Progress -->
    <div class="mb-6">
        <div class="flex justify-between text-sm font-medium text-gray-600">
            <span class="text-blue-600 font-bold">Step 9: Review & Submit</span>
            <span>Step 9 of 10</span>
        </div>
        <div class="w-full bg-gray-200 h-2 rounded-full mt-2">
            <div class="bg-blue-600 h-2 rounded-full" style="width: 90%"></div>
        </div>
    </div>

    <div class="bg-white shadow rounded-2xl p-6">

        <h2 class="text-xl font-semibold mb-6">Review Application</h2>

        <!-- PERSONAL INFO -->
        <div class="mb-6">
            <h3 class="font-semibold text-lg mb-2">Personal Information</h3>
            <div class="grid grid-cols-2 gap-4 text-sm">
                <p><strong>Name:</strong> {{ $guard->first_name }} {{ $guard->last_name }}</p>
                <p><strong>Phone:</strong> {{ $guard->phone }}</p>
                <p><strong>Email:</strong> {{ $guard->email }}</p>
                <p><strong>Address:</strong> {{ $guard->address }}</p>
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
                    <p>{{ $emp->date_from }} - {{ $emp->date_to }}</p>
                    <p>{{ $emp->reason_for_leaving }}</p>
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

            @foreach($guard->guarantors as $g)
                <div class="border p-3 rounded mb-2 text-sm">
                    <p><strong>{{ $g->full_name }}</strong> ({{ $g->relationship }})</p>
                    <p>{{ $g->phone }}</p>
                    <p>{{ $g->address }}</p>
                </div>
            @endforeach

            <a href="{{ route('admin.guards.step', [$guard->id, 7]) }}"
               class="text-blue-600 text-sm">Edit</a>
        </div>

        <!-- DOCUMENTS -->
        <div class="mb-6">
            <h3 class="font-semibold text-lg mb-2">Documents</h3>

            <div class="text-sm space-y-2">
                @if($guard->passport_photo)
                    <img src="{{ asset('storage/'.$guard->passport_photo) }}"
                         class="w-20 h-20 rounded-full">
                @endif

                @if($guard->id_card)
                    <a href="{{ asset('storage/'.$guard->id_card) }}"
                       target="_blank"
                       class="text-blue-600 block">View ID Card</a>
                @endif

                @if($guard->certificate)
                    <a href="{{ asset('storage/'.$guard->certificate) }}"
                       target="_blank"
                       class="text-blue-600 block">View Certificate</a>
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