@extends('layouts.admin')
@section('content')
<div class="bg-white shadow rounded-xl p-6">

    <h2 class="text-xl font-bold mb-6">Guard Vetting - {{ $guard->title }} {{ $guard->first_name }} {{ $guard->last_name }}</h2>

    <form method="POST" action="{{ route('admin.guards.vetting.store', $guard->id) }}">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <!-- Application Complete -->
            <div>
                <label class="font-semibold">Application Complete</label>
                <select name="application_complete" class="border p-2 w-full rounded">
                    <option value="1" {{ optional($guard->vetting)->application_complete ? 'selected' : '' }}>Yes</option>
                    <option value="0" {{ optional($guard->vetting)->application_complete === 0 ? 'selected' : '' }}>No</option>
                </select>
            </div>

            <!-- Guarantor Complete -->
            <div>
                <label class="font-semibold">Guarantor Complete</label>
                <select name="guarantor_complete" class="border p-2 w-full rounded">
                    <option value="1" {{ optional($guard->vetting)->guarantor_complete ? 'selected' : '' }}>Yes</option>
                    <option value="0" {{ optional($guard->vetting)->guarantor_complete === 0 ? 'selected' : '' }}>No</option>
                </select>
            </div>

            <!-- Applicant Verified -->
            <div>
                <label class="font-semibold">Applicant Verified</label>
                <select name="applicant_verified" class="border p-2 w-full rounded">
                    <option value="1" {{ optional($guard->vetting)->applicant_verified ? 'selected' : '' }}>Yes</option>
                    <option value="0" {{ optional($guard->vetting)->applicant_verified === 0 ? 'selected' : '' }}>No</option>
                </select>
            </div>

            <!-- Guarantor Verified -->
            <div>
                <label class="font-semibold">Guarantor Verified</label>
                <select name="guarantor_verified" class="border p-2 w-full rounded">
                    <option value="1" {{ optional($guard->vetting)->guarantor_verified ? 'selected' : '' }}>Yes</option>
                    <option value="0" {{ optional($guard->vetting)->guarantor_verified === 0 ? 'selected' : '' }}>No</option>
                </select>
            </div>

        </div>

        <!-- Comments -->
        <div class="mt-4">
            <label class="font-semibold">Vetting Comment</label>
            <textarea name="vetting_comment" class="border p-2 w-full rounded">{{ optional($guard->vetting)->vetting_comment }}</textarea>
        </div>

        <!-- Recommendation -->
        <div class="mt-4">
            <label class="font-semibold">Recommendation</label>
            <select name="recommendation" class="border p-2 w-full rounded">
                <option value="">-- Select --</option>
                <option value="recommended" {{ optional($guard->vetting)->recommendation == 'recommended' ? 'selected' : '' }}>Recommended</option>
                <option class="bg-yellow-200" value="preliminary_recommendation" {{ optional($guard->vetting)->recommendation == 'preliminary_recommendation' ? 'selected' : '' }}>Preliminary Recommendation</option>
                <option value="not_recommended" {{ optional($guard->vetting)->recommendation == 'not_recommended' ? 'selected' : '' }}>Not Recommended</option>
            </select>
        </div>

        {{-- <!-- Deployment -->
        <div class="grid grid-cols-2 gap-4 mt-4">
            <div>
                <label>Deployment Date</label>
                <input type="date" name="deployment_date"
                       value="{{ optional($guard->vetting)->deployment_date }}"
                       class="border p-2 w-full rounded">
            </div>

            <div>
                <label>Deployment Location</label>
                <input type="text" name="deployment_location"
                       value="{{ optional($guard->vetting)->deployment_location }}"
                       class="border p-2 w-full rounded">
            </div>
        </div>
 --}}
        <!-- Submit -->
        <div class="mt-6">
            <button class="bg-blue-600 text-white px-6 py-2 rounded">
                Save Vetting
            </button>
        </div>

    </form>

</div>
@endsection