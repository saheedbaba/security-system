@extends('layouts.admin')

@section('content')

<div class="max-w-5xl mx-auto">

    <!-- Progress -->
    <div class="mb-6">
        <div class="flex justify-between text-sm font-medium text-gray-600">
            <span class="text-blue-600 font-bold">Step 6: Education</span>
            <span>Step 6 of 10</span>
        </div>
        <div class="w-full bg-gray-200 h-2 rounded-full mt-2">
            <div class="bg-blue-600 h-2 rounded-full" style="width: 60%"></div>
        </div>
    </div>

    <div class="bg-white shadow rounded-2xl p-6">

        <h2 class="text-xl font-semibold mb-6">Educational Background</h2>

        <form method="POST" action="{{ route('admin.guards.save.step', [$guard->id, 6]) }}">
            @csrf

            <div id="education-wrapper">

                @forelse($guard->educations as $index => $edu)
                <div class="education-item grid grid-cols-1 md:grid-cols-3 gap-4 mb-4 border p-4 rounded-lg">

                    <input type="text" name="educations[{{ $index }}][qualification]"
                        value="{{ $edu->qualification }}"
                        placeholder="Qualification (e.g. SSCE, ND, HND)"
                        class="border p-2 rounded-lg">

                    <input type="text" name="educations[{{ $index }}][school_name]"
                        value="{{ $edu->school_name }}"
                        placeholder="School Name"
                        class="border p-2 rounded-lg">

                    <input type="text" name="educations[{{ $index }}][year]"
                        value="{{ $edu->year }}"
                        placeholder="Year (e.g. 2018)"
                        class="border p-2 rounded-lg">

                    <button type="button"
                        class="remove-btn text-red-500 text-sm col-span-3 text-right">
                        Remove
                    </button>

                </div>
                @empty

                <!-- Default Row -->
                <div class="education-item grid grid-cols-1 md:grid-cols-3 gap-4 mb-4 border p-4 rounded-lg">

                    <input type="text" name="educations[0][qualification]"
                        placeholder="Qualification"
                        class="border p-2 rounded-lg">

                    <input type="text" name="educations[0][school_name]"
                        placeholder="School Name"
                        class="border p-2 rounded-lg">

                    <input type="text" name="educations[0][year]"
                        placeholder="Year"
                        class="border p-2 rounded-lg">

                    <button type="button"
                        class="remove-btn text-red-500 text-sm col-span-3 text-right">
                        Remove
                    </button>

                </div>

                @endforelse

            </div>

            <!-- Add Button -->
            <button type="button" id="add-education"
                class="mb-6 bg-green-600 text-white px-4 py-2 rounded-lg">
                + Add Education
            </button>

            <!-- Buttons -->
            <div class="flex justify-between">
                <a href="{{ route('admin.guards.step', [$guard->id, 5]) }}"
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
let index = {{ $guard->educations->count() ?? 1 }};

document.getElementById('add-education').addEventListener('click', function () {

    let wrapper = document.getElementById('education-wrapper');

    let html = `
    <div class="education-item grid grid-cols-1 md:grid-cols-3 gap-4 mb-4 border p-4 rounded-lg">

        <input type="text" name="educations[${index}][qualification]" placeholder="Qualification" class="border p-2 rounded-lg">

        <input type="text" name="educations[${index}][school_name]" placeholder="School Name" class="border p-2 rounded-lg">

        <input type="text" name="educations[${index}][year]" placeholder="Year" class="border p-2 rounded-lg">

        <button type="button" class="remove-btn text-red-500 text-sm col-span-3 text-right">
            Remove
        </button>

    </div>
    `;

    wrapper.insertAdjacentHTML('beforeend', html);
    index++;

});

document.addEventListener('click', function(e){
    if(e.target.classList.contains('remove-btn')){
        e.target.closest('.education-item').remove();
    }
});
</script>

@endsection