@extends('layouts.admin')

@section('content')

<div class="max-w-5xl mx-auto">

    <!-- Progress -->
    <div class="mb-6">
        <div class="flex justify-between text-sm font-medium text-gray-600">
            <span class="text-blue-600 font-bold">Step 7: Guarantor Information</span>
            <span>Step 7 of 10</span>
        </div>
        <div class="w-full bg-gray-200 h-2 rounded-full mt-2">
            <div class="bg-blue-600 h-2 rounded-full" style="width: 70%"></div>
        </div>
    </div>

    <div class="bg-white shadow rounded-2xl p-6">

        <h2 class="text-xl font-semibold mb-2">Guarantors</h2>
        <p class="text-sm text-gray-500 mb-6">
            Provide at least one reliable guarantor. This information may be verified.
        </p>

        <form method="POST" action="{{ route('admin.guards.save.step', [$guard->id, 7]) }}">
            @csrf

            <div id="guarantor-wrapper">

                @forelse($guard->guarantors as $index => $g)
                <div class="guarantor-item border p-5 rounded-lg mb-5 bg-gray-50">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <input type="text"
                            name="guarantors[{{ $index }}][full_name]"
                            value="{{ $g->full_name }}"
                            placeholder="Full Name"
                            class="border p-2 rounded-lg" required>

                        <input type="text"
                            name="guarantors[{{ $index }}][phone]"
                            value="{{ $g->phone }}"
                            placeholder="Phone Number"
                            class="border p-2 rounded-lg" required>

                        <input type="text"
                            name="guarantors[{{ $index }}][occupation]"
                            value="{{ $g->occupation }}"
                            placeholder="Occupation"
                            class="border p-2 rounded-lg">

                        <input type="text"
                            name="guarantors[{{ $index }}][relationship]"
                            value="{{ $g->relationship }}"
                            placeholder="Relationship"
                            class="border p-2 rounded-lg">

                        <input type="number"
                            name="guarantors[{{ $index }}][years_known]"
                            value="{{ $g->years_known }}"
                            placeholder="Years Known"
                            class="border p-2 rounded-lg">

                    </div>

                    <div class="mt-4">
                        <textarea
                            name="guarantors[{{ $index }}][address]"
                            placeholder="Residential Address"
                            class="w-full border p-2 rounded-lg"
                            required>{{ $g->address }}</textarea>
                    </div>

                    <div class="text-right mt-3">
                        <button type="button" class="remove-btn text-red-500 text-sm">
                            Remove
                        </button>
                    </div>

                </div>
                @empty

                <!-- Default Guarantor -->
                <div class="guarantor-item border p-5 rounded-lg mb-5 bg-gray-50">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <input type="text"
                            name="guarantors[0][full_name]"
                            placeholder="Full Name"
                            class="border p-2 rounded-lg" required>

                        <input type="text"
                            name="guarantors[0][phone]"
                            placeholder="Phone Number"
                            class="border p-2 rounded-lg" required>

                        <input type="text"
                            name="guarantors[0][occupation]"
                            placeholder="Occupation"
                            class="border p-2 rounded-lg">

                        <input type="text"
                            name="guarantors[0][relationship]"
                            placeholder="Relationship"
                            class="border p-2 rounded-lg">

                        <input type="number"
                            name="guarantors[0][years_known]"
                            placeholder="Years Known"
                            class="border p-2 rounded-lg">

                    </div>

                    <div class="mt-4">
                        <textarea
                            name="guarantors[0][address]"
                            placeholder="Residential Address"
                            class="w-full border p-2 rounded-lg"
                            required></textarea>
                    </div>

                    <div class="text-right mt-3">
                        <button type="button" class="remove-btn text-red-500 text-sm">
                            Remove
                        </button>
                    </div>

                </div>

                @endforelse

            </div>

            <!-- Add -->
            <button type="button" id="add-guarantor"
                class="mb-6 bg-green-600 text-white px-4 py-2 rounded-lg">
                + Add Another Guarantor
            </button>

            <!-- Navigation -->
            <div class="flex justify-between">
                <a href="{{ route('admin.guards.step', [$guard->id, 6]) }}"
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
let index = {{ $guard->guarantors->count() ?? 1 }};

document.getElementById('add-guarantor').addEventListener('click', function () {

    let wrapper = document.getElementById('guarantor-wrapper');

    let html = `
    <div class="guarantor-item border p-5 rounded-lg mb-5 bg-gray-50">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <input type="text" name="guarantors[${index}][full_name]" placeholder="Full Name" class="border p-2 rounded-lg" required>

            <input type="text" name="guarantors[${index}][phone]" placeholder="Phone Number" class="border p-2 rounded-lg" required>

            <input type="text" name="guarantors[${index}][occupation]" placeholder="Occupation" class="border p-2 rounded-lg">

            <input type="text" name="guarantors[${index}][relationship]" placeholder="Relationship" class="border p-2 rounded-lg">

            <input type="number" name="guarantors[${index}][years_known]" placeholder="Years Known" class="border p-2 rounded-lg">

        </div>

        <div class="mt-4">
            <textarea name="guarantors[${index}][address]" placeholder="Residential Address" class="w-full border p-2 rounded-lg" required></textarea>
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
        e.target.closest('.guarantor-item').remove();
    }
});
</script>

@endsection