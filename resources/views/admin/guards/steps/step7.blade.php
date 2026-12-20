@extends('layouts.admin')

@section('content')

<div class="max-w-6xl mx-auto">

    <!-- Progress Bar -->
    <div class="mb-8">
        <div class="flex items-center justify-between text-sm font-medium text-gray-600 mb-3">
            <span class="text-blue-600 font-bold">📝 Step 7: Guarantor Information</span>
            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-bold">7 of 10</span>
        </div>

        <div class="w-full bg-gray-200 rounded-full h-3 mt-2 overflow-hidden">
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 h-3 rounded-full" style="width: 70%; transition: width 0.3s;"></div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <div class="lg:col-span-2">
            <div class="bg-white shadow-lg rounded-xl p-8">

                <h2 class="text-2xl font-bold mb-2">Guarantors</h2>
                <p class="text-sm text-gray-500 mb-6">Provide at least one reliable guarantor. This information may be verified.</p>

                <form method="POST" action="{{ route('admin.guards.save.step', [$guard->id, 7]) }}" enctype="multipart/form-data">
            @csrf

            <div id="guarantor-wrapper">

                @forelse($guard->guarantors as $index => $g)
                <div class="guarantor-item border p-5 rounded-lg mb-5 bg-gray-50" data-guarantor-id="{{ $g->id }}">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <input type="hidden" name="guarantors[{{ $index }}][id]" value="{{ $g->id }}">

                        <input type="text"
                            name="guarantors[{{ $index }}][name]"
                            value="{{ $g->name }}"
                            placeholder="Full Name"
                            class="border p-2 rounded-lg" required>

                        <input type="date"
                            name="guarantors[{{ $index }}][date_of_birth]"
                            value="{{ $g->date_of_birth }}"
                            placeholder="Date of Birth"
                            class="border p-2 rounded-lg" required>

                        <select name="guarantors[{{ $index }}][sex]"
                            class="border p-2 rounded-lg" required>
                            <option value="">Select Sex</option>    
                            <option value="Male" {{ $g->sex === 'Male' ? 'selected' : '' }}>Male</option>  
                            <option value="Female" {{ $g->sex === 'Female' ? 'selected' : '' }}>Female</option>  
                        </select>       

                        <select name="guarantors[{{ $index }}][marital_status]"
                            class="border p-2 rounded-lg" required>
                            <option value="">Select Marital Status</option>    
                            <option value="Single" {{ $g->marital_status === 'Single' ? 'selected' : '' }}>Single</option>  
                            <option value="Married" {{ $g->marital_status === 'Married' ? 'selected' : '' }}>Married</option>  
                            <option value="Divorced" {{ $g->marital_status === 'Divorced' ? 'selected' : '' }}>Divorced</option>  
                            <option value="Widowed" {{ $g->marital_status === 'Widowed' ? 'selected' : '' }}>Widowed</option>
                        </select>


                        <input type="text"
                            name="guarantors[{{ $index }}][phone]"
                            value="{{ $g->phone }}"
                            placeholder="Phone Number"
                            class="border p-2 rounded-lg" required>

                        <input type="text"
                            name="guarantors[{{ $index }}][email]"
                            value="{{ $g->email }}"
                            placeholder="Email Address"
                            class="border p-2 rounded-lg">

                        <select name="guarantors[{{ $index }}][state]" 
                            class="state border p-2 rounded-lg">
                            <option value="">Select State</option>
                            @foreach(\App\Models\State::all() as $state)
                                <option value="{{ $state->id }}" {{ $g->state == $state->id ? 'selected' : '' }}>
                                    {{ $state->name }}
                                </option>
                            @endforeach                        
                        </select>

                        <select name="guarantors[{{ $index }}][lga]"
                            class="lga border p-2 rounded-lg">
                            <option value="">Select LGA</option>
                            @if($g->state)
                                @foreach(\App\Models\State::where('id', $g->state)->first()->lgas as $lga)
                                    <option value="{{ $lga->id }}" {{ $g->lga == $lga->id ? 'selected' : '' }}>
                                        {{ $lga->name }}
                                    </option>
                                @endforeach
                            @endif
                        </select>

                        <input type="text"
                            name="guarantors[{{ $index }}][occupation]"
                            value="{{ $g->occupation }}"
                            placeholder="Occupation"
                            class="border p-2 rounded-lg">
                        
                        <input type="text" name="guarantors[{{ $index }}][employer_name]"
                            value="{{ $g->employer_name }}"
                            placeholder="Employer Name"
                            class="border p-2 rounded-lg">

                        <input type="text" name="guarantors[{{ $index }}][employer_phone]"
                            value="{{ $g->employer_phone }}"
                            placeholder="Employer Phone"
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
                        
                        <textarea
                            name="guarantors[{{ $index }}][residential_address]"
                            placeholder="Residential Address"
                            class="w-300 border p-2 rounded-lg"
                            required>{{ $g->residential_address }}</textarea>

                    </div>

                    <div class="mt-4 grid grid-cols md:grid-cols-2 gap-4">
                        <textarea
                            name="guarantors[{{ $index }}][permanent_address]"
                            placeholder="Permanent Address"
                            class="border p-2 rounded-lg"
                            required>{{ $g->permanent_address }}</textarea>

                        
                        
                    </div>

                    <div class="mt-4 grid grid-cols md:grid-cols-2 gap-4">
                        <select name="guarantors[{{ $index }}][id_type]"
                            class="border p-2 rounded-lg">
                            <option value="">Select ID Type</option>
                            <option value="National ID" {{ $g->id_type ==='National ID' ? 'selected' : '' }}>National ID</option>
                            <option value="Driver License" {{ $g->id_type ==='Driver License' ? 'selected' : '' }}>Driver License</option>
                            <option value="Passport" {{ $g->id_type ==='Passport' ? 'selected' : '' }}>Passport</option>
                            <option value="Voter's" {{ $g->id_type ==="Voter's" ? 'selected' : '' }}>Voter's</option>
                        </select>
                        @if($g->id_file)
                            <a href="{{ asset('storage/'.$g->id_file) }}"
                               target="_blank"
                               class="text-blue-600 text-sm block mb-2">
                               View Uploaded ID
                            </a>
                        @endif
                        <input type="file" name="guarantors[{{ $index }}][id_file]" 
                            class="border p-2 rounded-lg">
                    </div>


                    <div class="text-right mt-3">
                        <button type="button" class="remove-btn text-red-500 text-sm" data-id="{{ $g->id }}">
                            Remove
                        </button>
                    </div>

                </div>
                @empty

                <!-- Default Guarantor -->
                <div class="guarantor-item border p-5 rounded-lg mb-5 bg-gray-50">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <input type="text"
                            name="guarantors[0][name]"
                            placeholder="Full Name"
                            class="border p-2 rounded-lg" required>

                        <input type="date"
                            name="guarantors[0][date_of_birth]"
                            placeholder="Date of Birth"
                            class="border p-2 rounded-lg" required>

                        <select name="guarantors[0][sex]"
                            class="border p-2 rounded-lg" required>
                            <option value="">Select Sex</option>    
                            <option value="Male">Male</option>  
                            <option value="Female">Female</option>  
                        </select>       

                        <select name="guarantors[0][marital_status]"
                            class="border p-2 rounded-lg" required>
                            <option value="">Select Marital Status</option>    
                            <option value="Single">Single</option>  
                            <option value="Married">Married</option>  
                            <option value="Divorced">Divorced</option>  
                            <option value="Widowed">Widowed</option>
                        </select>


                        <input type="text"
                            name="guarantors[0][phone]"
                            placeholder="Phone Number"
                            class="border p-2 rounded-lg" required>

                        <input type="text"
                            name="guarantors[0][email]"
                            placeholder="Email Address"
                            class="border p-2 rounded-lg">

                        <select name="guarantors[0][state]" 
                            class="state border p-2 rounded-lg">
                            <option value="">Select State</option>
                             @foreach(\App\Models\State::all() as $state)
                                <option value="{{ $state->id }}" >
                                    {{ $state->name }}
                                </option>
                            @endforeach                       
                        </select>

                        <select name="guarantors[0][lga]"
                            class="lga border p-2 rounded-lg">
                            <option value="">Select LGA</option>
                            {{-- @if($g->state_id)
                                @foreach($states->where('id', $g->state_id)->first()->lgas as $lga)
                                    <option value="{{ $lga->id }}">
                                        {{ $lga->name }}
                                    </option>
                                @endforeach
                            @endif --}}
                        </select>

                        <input type="text"
                            name="guarantors[0][occupation]"
                            placeholder="Occupation"
                            class="border p-2 rounded-lg">
                        
                        <input type="text" name="guarantors[0][employer_name]"
                            placeholder="Employer Name"
                            class="border p-2 rounded-lg">

                        <input type="text" name="guarantors[0][employer_phone]"
                            placeholder="Employer Phone"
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

                    <div class="mt-4 grid grid-cols md:grid-cols-2 gap-4">
                        <textarea
                            name="guarantors[0][residential_address]"
                            placeholder="Residential Address"
                            class="w-300 border p-2 rounded-lg"
                            required></textarea>
                        <textarea
                            name="guarantors[0][permanent_address]"
                            placeholder="Permanent Address"
                            class="border p-2 rounded-lg"
                            required></textarea>

                        <select name="guarantors[0][id_type]"
                            class="border p-2 rounded-lg">
                            <option value="">Select ID Type</option>
                            <option value="National ID">National ID</option>
                            <option value="Driver License">Driver License</option>
                            <option value="Passport">Passport</option>
                            <option value="Voter's">Voter's</option>
                        </select>

                        <input type="file" name="guarantors[0][id_file]" 
                            class="border p-2 rounded-lg">

                        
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
                    <button type="button" id="add-guarantor" class="mb-6 bg-green-600 text-white px-4 py-2 rounded-lg">+ Add Another Guarantor</button>

                    <!-- Navigation -->
                    <div class="mt-6 pt-4 border-t-2 border-gray-100 flex justify-between gap-4">
                        <a href="{{ route('admin.guards.step', [$guard->id, 6]) }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-3 rounded-lg font-medium transition">← Previous</a>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-medium transition shadow-md">Save & Continue →</button>
                    </div>

                </form>

            </div>
        </div>

        <div>
            <div class="bg-white shadow-lg rounded-xl p-6 sticky top-6">
                <h3 class="text-lg font-bold mb-4 pb-3 border-b-2 border-blue-500">Guarantor Tips</h3>
                <p class="text-sm text-gray-600">Select guarantors who can confirm the candidate's identity and address.</p>
            </div>
        </div>

    </div>

</div>

<!-- JS -->
<script>
const guardId = {{ $guard->id }};
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
let index = {{ $guard->guarantors->count() ?? 1 }};

document.getElementById('add-guarantor').addEventListener('click', function () {

    let wrapper = document.getElementById('guarantor-wrapper');

    let html = `
                <div class="guarantor-item border p-5 rounded-lg mb-5 bg-gray-50">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <input type="text"
                            name="guarantors[${index}][name]"
                            placeholder="Full Name"
                            class="border p-2 rounded-lg" required>

                        <input type="date"
                            name="guarantors[${index}][date_of_birth]"
                            placeholder="Date of Birth"
                            class="border p-2 rounded-lg" required>

                        <select name="guarantors[${index}][sex]"
                            class="border p-2 rounded-lg" required>
                            <option value="">Select Sex</option>    
                            <option value="Male">Male</option>  
                            <option value="Female">Female</option>  
                        </select>       

                        <select name="guarantors[${index}][marital_status]"
                            class="border p-2 rounded-lg" required>
                            <option value="">Select Marital Status</option>    
                            <option value="Single">Single</option>  
                            <option value="Married">Married</option>  
                            <option value="Divorced">Divorced</option>  
                            <option value="Widowed">Widowed</option>
                        </select>


                        <input type="text"
                            name="guarantors[${index}][phone]"
                            placeholder="Phone Number"
                            class="border p-2 rounded-lg" required>

                        <input type="text"
                            name="guarantors[${index}][email]"
                            placeholder="Email Address"
                            class="border p-2 rounded-lg">

                        <select name="guarantors[${index}][state]" 
                            class="state border p-2 rounded-lg">
                            <option value="">Select State</option>
                            @foreach($states as $state)
                                <option value="{{ $state->id }}">
                                    {{ $state->name }}
                                </option>
                            @endforeach                        
                        </select>

                        <select name="guarantors[${index}][lga]"
                            class="lga border p-2 rounded-lg">
                            <option value="">Select LGA</option>
                        </select>

                        <input type="text"
                            name="guarantors[${index}][occupation]"
                            placeholder="Occupation"
                            class="border p-2 rounded-lg">
                        
                        <input type="text" name="guarantors[${index}][employer_name]"
                            placeholder="Employer Name"
                            class="border p-2 rounded-lg">

                        <input type="text" name="guarantors[${index}][employer_phone]"
                            placeholder="Employer Phone"
                            class="border p-2 rounded-lg">

                        <input type="text"
                            name="guarantors[${index}][relationship]"
                            placeholder="Relationship"
                            class="border p-2 rounded-lg">

                        <input type="number"
                            name="guarantors[${index}][years_known]"
                            placeholder="Years Known"
                            class="border p-2 rounded-lg">

                    </div>

                    <div class="mt-4 grid grid-cols md:grid-cols-2 gap-4">
                        <textarea
                            name="guarantors[${index}][residential_address]"
                            placeholder="Residential Address"
                            class="w-300 border p-2 rounded-lg"
                            required></textarea>
                        <textarea
                            name="guarantors[${index}][permanent_address]"
                            placeholder="Permanent Address"
                            class="border p-2 rounded-lg"
                            required></textarea>

                        <select name="guarantors[${index}][id_type]"
                            class="border p-2 rounded-lg">
                            <option value="">Select ID Type</option>
                            <option value="National ID">National ID</option>
                            <option value="Driver License">Driver License</option>
                            <option value="Passport">Passport</option>
                            <option value="Voter's">Voter's</option>
                        </select>

                        <input type="file" name="guarantors[${index}][id_file]" 
                            class="border p-2 rounded-lg">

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
    const removeBtn = e.target.closest('.remove-btn');
    if (!removeBtn) return;

    const guarantorItem = removeBtn.closest('.guarantor-item');
    const guarantorId = removeBtn.dataset.id || guarantorItem?.dataset.guarantorId;

    if (guarantorId) {
        if (!confirm('Delete this guarantor from the database?')) {
            return;
        }

        fetch(`/admin/guards/${guardId}/guarantors/${guarantorId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                guarantorItem.remove();
                return;
            }

            throw new Error(data.message || 'Unable to remove guarantor.');
        })
        .catch(error => {
            console.error(error);
            alert('Unable to delete guarantor from the database.');
        });

        return;
    }

    guarantorItem.remove();
});

document.addEventListener('submit', function (e) {
    const form = e.target;

    if (!(form instanceof HTMLFormElement)) {
        return;
    }

    if (form.dataset.submitted === 'true') {
        e.preventDefault();
        return;
    }

    form.dataset.submitted = 'true';

    const submitButton = form.querySelector('button[type="submit"]');
    if (submitButton) {
        submitButton.disabled = true;
        submitButton.textContent = 'Saving...';
    }
});
</script>
<script>
document.addEventListener('change', function (e) {

    if (e.target.classList.contains('state')) {

        let stateSelect = e.target;
        let wrapper = stateSelect.closest('.guarantor-item');
        let lgaSelect = wrapper.querySelector('.lga');

        let stateId = stateSelect.value;

        lgaSelect.innerHTML = '<option>Loading...</option>';

        if (stateId) {
            fetch(`/admin/lgas/${stateId}`)
                .then(res => res.json())
                .then(data => {
                    lgaSelect.innerHTML = '<option value="">Select LGA</option>';

                    data.forEach(lga => {
                        lgaSelect.innerHTML += `<option value="${lga.id}">${lga.name}</option>`;
                    });
                });
        } else {
            lgaSelect.innerHTML = '<option value="">Select LGA</option>';
        }
    }

});
</script>
@endsection