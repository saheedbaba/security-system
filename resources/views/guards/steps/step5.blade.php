@extends('layouts.admin')

@section('content')

<div class="max-w-6xl mx-auto">

    <!-- Progress -->
    <div class="mb-6">
        <div class="flex justify-between text-sm font-medium text-gray-600">
            <span class="text-blue-600 font-bold">Step 5: Employment History</span>
            <span>Step 5 of 10</span>
        </div>
        <div class="w-full bg-gray-200 h-2 rounded-full mt-2">
            <div class="bg-blue-600 h-2 rounded-full" style="width: 50%"></div>
        </div>
    </div>

    <div class="bg-white shadow rounded-2xl p-6">

        <h2 class="text-xl font-semibold mb-6">Employment History</h2>

        <form method="POST" action="{{ route('admin.guards.save.step', [$guard->id, 5]) }}">
            @csrf

            <div id="employment-wrapper">

                @forelse($guard->employments as $index => $emp)
                <div class="employment-item border p-5 rounded-lg mb-5">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <input type="text" name="employments[{{ $index }}][job_title]"
                            value="{{ $emp->job_title }}"
                            placeholder="Job Title"
                            class="border p-2 rounded-lg">

                        <input type="text" name="employments[{{ $index }}][employer_name]"
                            value="{{ $emp->employer_name }}"
                            placeholder="Employer Name"
                            class="border p-2 rounded-lg">

                        <input type="date" name="employments[{{ $index }}][date_from]"
                            value="{{ $emp->date_from }}"
                            class="border p-2 rounded-lg">

                        <input type="date" name="employments[{{ $index }}][date_to]"
                            value="{{ $emp->date_to }}"
                            class="border p-2 rounded-lg">

                    </div>

                    <div class="mt-4">
                        <textarea name="employments[{{ $index }}][employer_address]"
                            placeholder="Employer Address"
                            class="w-full border p-2 rounded-lg">{{ $emp->employer_address }}</textarea>
                    </div>

                    <div class="mt-4">
                        <textarea name="employments[{{ $index }}][reason_for_leaving]"
                            placeholder="Reason for Leaving"
                            class="w-full border p-2 rounded-lg">{{ $emp->reason_for_leaving }}</textarea>
                    </div>

                    <div class="text-right mt-3">
                        <button type="button" class="remove-btn text-red-500 text-sm">
                            Remove
                        </button>
                    </div>

                </div>
                @empty

                <!-- Default Row -->
                <div class="employment-item border p-5 rounded-lg mb-5">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <input type="text" name="employments[0][job_title]"
                            placeholder="Job Title"
                            class="border p-2 rounded-lg">

                        <input type="text" name="employments[0][employer_name]"
                            placeholder="Employer Name"
                            class="border p-2 rounded-lg">

                        <input type="date" name="employments[0][date_from]"
                            class="border p-2 rounded-lg">

                        <input type="date" name="employments[0][date_to]"
                            class="border p-2 rounded-lg">

                    </div>

                    <div class="mt-4">
                        <textarea name="employments[0][employer_address]"
                            placeholder="Employer Address"
                            class="w-full border p-2 rounded-lg"></textarea>
                    </div>

                    <div class="mt-4">
                        <textarea name="employments[0][reason_for_leaving]"
                            placeholder="Reason for Leaving"
                            class="w-full border p-2 rounded-lg"></textarea>
                    </div>

                    <div class="text-right mt-3">
                        <button type="button" class="remove-btn text-red-500 text-sm">
                            Remove
                        </button>
                    </div>

                </div>

                @endforelse

            </div>

            <!-- Add Button -->
            <button type="button" id="add-employment"
                class="mb-6 bg-green-600 text-white px-4 py-2 rounded-lg">
                + Add Employment
            </button>

            <!-- Buttons -->
            <div class="flex justify-between">
                <a href="{{ route('admin.guards.step', [$guard->id, 4]) }}"
                   class="bg-gray-200 px-4 py-2 rounded-lg">
                    ← Previous
                </a>

                <button type="submit"
                        class="bg-blue-600 text-white px-6 py-2 rounded-lg">
                    Save & Continue →
                </button>
            </div>

        </form>

    </div>

</div>

<!-- JS -->
<script>
let index = {{ $guard->employments->count() ?? 1 }};

document.getElementById('add-employment').addEventListener('click', function () {

    let wrapper = document.getElementById('employment-wrapper');

    let html = `
    <div class="employment-item border p-5 rounded-lg mb-5">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <input type="text" name="employments[${index}][job_title]" placeholder="Job Title" class="border p-2 rounded-lg">

            <input type="text" name="employments[${index}][employer_name]" placeholder="Employer Name" class="border p-2 rounded-lg">

            <input type="date" name="employments[${index}][date_from]" class="border p-2 rounded-lg">

            <input type="date" name="employments[${index}][date_to]" class="border p-2 rounded-lg">

        </div>

        <div class="mt-4">
            <textarea name="employments[${index}][employer_address]" placeholder="Employer Address" class="w-full border p-2 rounded-lg"></textarea>
        </div>

        <div class="mt-4">
            <textarea name="employments[${index}][reason_for_leaving]" placeholder="Reason for Leaving" class="w-full border p-2 rounded-lg"></textarea>
        </div>

        <div class="text-right mt-3">
            <button type="button" class="remove-btn text-red-500 text-sm">
                Remove
            </button>
        </div>

    </div>
    `;

    wrapper.insertAdjacentHTML('beforeend', html);
    index++;

});

document.addEventListener('click', function(e){
    if(e.target.classList.contains('remove-btn')){
        e.target.closest('.employment-item').remove();
    }
});
</script>

@endsection