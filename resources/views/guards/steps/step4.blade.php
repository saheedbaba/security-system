@extends('layouts.admin')

@section('content')

<div class="max-w-5xl mx-auto">

    <!-- Progress -->
    <div class="mb-6">
        <div class="flex justify-between text-sm font-medium text-gray-600">
            <span class="text-blue-600 font-bold">Step 4: Dependants</span>
            <span>Step 4 of 10</span>
        </div>
        <div class="w-full bg-gray-200 h-2 rounded-full mt-2">
            <div class="bg-blue-600 h-2 rounded-full" style="width: 40%"></div>
        </div>
    </div>

    <div class="bg-white shadow rounded-2xl p-6">

        <h2 class="text-xl font-semibold mb-6">Dependants Information</h2>

        <form method="POST" action="{{ route('admin.guards.save.step', [$guard->id, 4]) }}">
            @csrf

            <div id="dependants-wrapper">

                @forelse($guard->dependants as $index => $dep)
                <div class="dependant-item grid grid-cols-1 md:grid-cols-3 gap-4 mb-4 border p-4 rounded-lg">

                    <input type="text" name="dependants[{{ $index }}][name]"
                        value="{{ $dep->name }}"
                        placeholder="Full Name"
                        class="border p-2 rounded-lg">

                    <input type="date" name="dependants[{{ $index }}][date_of_birth]"
                        value="{{ $dep->date_of_birth }}"
                        class="border p-2 rounded-lg">

                    <input type="text" name="dependants[{{ $index }}][relationship]"
                        value="{{ $dep->relationship }}"
                        placeholder="Relationship"
                        class="border p-2 rounded-lg">

                    <button type="button"
                        class="remove-btn text-red-500 text-sm mt-2 col-span-3 text-right">
                        Remove
                    </button>

                </div>
                @empty
                <!-- Default Empty Row -->
                <div class="dependant-item grid grid-cols-1 md:grid-cols-3 gap-4 mb-4 border p-4 rounded-lg">

                    <input type="text" name="dependants[0][name]"
                        placeholder="Full Name"
                        class="border p-2 rounded-lg">

                    <input type="date" name="dependants[0][date_of_birth]"
                        class="border p-2 rounded-lg">

                    <input type="text" name="dependants[0][relationship]"
                        placeholder="Relationship"
                        class="border p-2 rounded-lg">

                    <button type="button"
                        class="remove-btn text-red-500 text-sm mt-2 col-span-3 text-right">
                        Remove
                    </button>

                </div>
                @endforelse

            </div>

            <!-- Add Button -->
            <button type="button" id="add-dependant"
                class="mb-6 bg-green-600 text-white px-4 py-2 rounded-lg">
                + Add Dependant
            </button>

            <!-- Buttons -->
            <div class="flex justify-between">
                <a href="{{ route('admin.guards.step', [$guard->id, 3]) }}"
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
let index = {{ $guard->dependants->count() ?? 1 }};

document.getElementById('add-dependant').addEventListener('click', function () {

    let wrapper = document.getElementById('dependants-wrapper');

    let html = `
    <div class="dependant-item grid grid-cols-1 md:grid-cols-3 gap-4 mb-4 border p-4 rounded-lg">

        <input type="text" name="dependants[${index}][name]" placeholder="Full Name" class="border p-2 rounded-lg">

        <input type="date" name="dependants[${index}][date_of_birth]" class="border p-2 rounded-lg">

        <input type="text" name="dependants[${index}][relationship]" placeholder="Relationship" class="border p-2 rounded-lg">

        <button type="button" class="remove-btn text-red-500 text-sm mt-2 col-span-3 text-right">
            Remove
        </button>

    </div>
    `;

    wrapper.insertAdjacentHTML('beforeend', html);
    index++;

});

document.addEventListener('click', function(e){
    if(e.target.classList.contains('remove-btn')){
        e.target.closest('.dependant-item').remove();
    }
});
</script>

@endsection