@extends('layouts.admin')

@section('content')

<div class="max-w-6xl mx-auto">

    <!-- Progress Bar -->
    <div class="mb-8">
        <div class="flex items-center justify-between text-sm font-medium text-gray-600 mb-3">
            <span class="text-blue-600 font-bold">👨‍👩‍👧 Step 4: Dependants</span>
            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-bold">4 of 10</span>
        </div>

        <div class="w-full bg-gray-200 rounded-full h-3 mt-2 overflow-hidden">
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 h-3 rounded-full" style="width: 40%; transition: width 0.3s;"></div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <div class="lg:col-span-2">
            <div class="bg-white shadow-lg rounded-xl p-8">

                <h2 class="text-2xl font-bold mb-6 pb-4 border-b-2 border-blue-500">Dependants Information</h2>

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
                    <button type="button" id="add-dependant" class="mb-6 bg-green-600 text-white px-4 py-2 rounded-lg">+ Add Dependant</button>

                    <!-- Buttons -->
                    <div class="mt-6 pt-4 border-t-2 border-gray-100 flex justify-between gap-4">
                        <a href="{{ route('admin.guards.step', [$guard->id, 3]) }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-3 rounded-lg font-medium transition">← Previous</a>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-medium transition shadow-md">Save & Continue →</button>
                    </div>

                </form>

            </div>
        </div>

        <div>
            <div class="bg-white shadow-lg rounded-xl p-6 sticky top-6">
                <h3 class="text-lg font-bold mb-4 pb-3 border-b-2 border-blue-500">Dependants</h3>
                <p class="text-sm text-gray-600">Add any dependants to assist with benefits and emergency contact.</p>
            </div>
        </div>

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