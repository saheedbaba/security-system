@extends('layouts.admin')

@section('content')

<div class="max-w-6xl mx-auto">

    <!-- Progress Bar -->
    <div class="mb-8">
        <div class="flex items-center justify-between text-sm font-medium text-gray-600 mb-3">
            <span class="text-blue-600 font-bold">🎓 Step 6: Education</span>
            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-bold">6 of 10</span>
        </div>

        <div class="w-full bg-gray-200 rounded-full h-3 mt-2 overflow-hidden">
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 h-3 rounded-full" style="width: 60%; transition: width 0.3s;"></div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <div class="lg:col-span-2">
            <div class="bg-white shadow-lg rounded-xl p-8">

                <h2 class="text-2xl font-bold mb-6 pb-4 border-b-2 border-blue-500">Educational Background</h2>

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
                    <button type="button" id="add-education" class="mb-6 bg-green-600 text-white px-4 py-2 rounded-lg">+ Add Education</button>

                    <!-- Buttons -->
                    <div class="mt-6 pt-4 border-t-2 border-gray-100 flex justify-between gap-4">
                        <a href="{{ route('admin.guards.step', [$guard->id, 5]) }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-3 rounded-lg font-medium transition">← Previous</a>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-medium transition shadow-md">Save & Continue →</button>
                    </div>

                </form>

            </div>
        </div>

        <div>
            <div class="bg-white shadow-lg rounded-xl p-6 sticky top-6">
                <h3 class="text-lg font-bold mb-4 pb-3 border-b-2 border-blue-500">Education</h3>
                <p class="text-sm text-gray-600">Add formal qualifications to improve vetting accuracy.</p>
            </div>
        </div>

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