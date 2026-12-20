@extends('layouts.admin')

@section('content')

<div class="max-w-6xl mx-auto">

    <!-- Progress Bar -->
    <div class="mb-8">
        <div class="flex items-center justify-between text-sm font-medium text-gray-600 mb-3">
            <span class="text-blue-600 font-bold">💼 Step 5: Employment History</span>
            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-bold">5 of 10</span>
        </div>

        <div class="w-full bg-gray-200 rounded-full h-3 mt-2 overflow-hidden">
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 h-3 rounded-full" style="width: 50%; transition: width 0.3s;"></div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <div class="lg:col-span-2">
            <div class="bg-white shadow-lg rounded-xl p-8">

                <h2 class="text-2xl font-bold mb-6 pb-4 border-b-2 border-blue-500">Employment History</h2>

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
                    <button type="button" id="add-employment" class="mb-6 bg-green-600 text-white px-4 py-2 rounded-lg">+ Add Employment</button>

                    <!-- Buttons -->
                    <div class="mt-6 pt-4 border-t-2 border-gray-100 flex justify-between gap-4">
                        <a href="{{ route('admin.guards.step', [$guard->id, 4]) }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-3 rounded-lg font-medium transition">← Previous</a>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-medium transition shadow-md">Save & Continue →</button>
                    </div>

                </form>

            </div>
        </div>

        <div>
            <div class="bg-white shadow-lg rounded-xl p-6 sticky top-6">
                <h3 class="text-lg font-bold mb-4 pb-3 border-b-2 border-blue-500">Employment Info</h3>
                <p class="text-sm text-gray-600">List recent employment to help verify work history and references.</p>
            </div>
        </div>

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