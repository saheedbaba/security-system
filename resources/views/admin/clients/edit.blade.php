@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto p-6">

    <h1 class="text-2xl font-bold mb-6">Create Client & Contract</h1>

    <form method="POST" action="{{ route('admin.clients.update', $client->id) }}">
    @csrf
    @method('PUT') 
       <!-- ================= CLIENT INFO ================= -->
        <div class="bg-white p-6 rounded-2xl shadow mb-6">
            <h2 class="font-semibold mb-4">Client Information</h2>

            <div class="grid grid-cols-2 gap-4">
                <input type="text" name="name" value="{{ $client->name }}" class="input" required>
                <input type="text" name="business_type" value="{{ $client->business_type }}" class="input">
                <input type="email" name="email" value="{{ $client->email }}" class="input">
                <input type="text" name="phone" value="{{ $client->phone }}" class="input">
                <input type="text" name="address" value="{{ $client->address }}" class="input"> 
                @if(auth()->user()->hasRole('super_admin')) 
                <select name="state_id" class="state w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    <option value="">Select State</option>
                    @foreach($states as $state)
                        <option value="{{ $state->id }}" {{ old('state_id', $client->state_id ?? '') == $state->id ? 'selected' : '' }}>
                            {{ $state->name }}
                        </option>
                    @endforeach
                </select>
                @endif
          </div>
            </div>

        <!-- ================= CONTACT PERSON ================= -->
        <div class="bg-white p-6 rounded-2xl shadow mb-6">
            <h2 class="font-semibold mb-4">Contact Person</h2>

            <div class="grid grid-cols-2 gap-4">
                <input type="text" name="contact_person" value="{{ $client->contact_person }}" placeholder="Contact Name" class="input">
                <input type="text" name="contact_phone" value="{{ $client->contact_phone }}" placeholder="Contact Phone" class="input">
                <input type="email" name="contact_email" value="{{ $client->contact_email }}" placeholder="Contact Email" class="input">
                <input type="text" name="contact_address" value="{{ $client->contact_address }}" placeholder="Contact Address" class="input">
            </div>
        </div>

        <!-- ================= CONTRACT ================= -->
        <div class="bg-white p-6 rounded-2xl shadow mb-6">
            <h2 class="font-semibold mb-4">Contract Details</h2>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">MOU Date</label>
                    <input type="date" name="mou_date" value="{{ isset($contract->mou_date) ? date('Y-m-d', strtotime($contract->mou_date)) : '' }}" class="input">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Deployment Date</label>
                    <input type="date" name="deployment_date" value="{{ isset($contract->deployment_date) ? date('Y-m-d', strtotime($contract->deployment_date)) : '' }}" class="input">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Contract Start</label>
                    <input type="date" name="start_date" value="{{ isset($contract->start_date) ? date('Y-m-d', strtotime($contract->start_date)) : '' }}" class="input">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Contract End</label>
                    <input type="date" name="end_date" value="{{ isset($contract->end_date) ? date('Y-m-d', strtotime($contract->end_date)) : '' }}" class="input">
                </div>
                <div class="md:col-span-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Total Contract Amount</label>
                    <input type="number" step="0.01" name="total_contract_amount" value="{{ isset($contract->total_contract_amount) ? $contract->total_contract_amount : '' }}" class="input">           
                </div>
            </div>
        </div>

        <!-- ================= SERVICES ================= -->
        <div class="bg-white p-6 rounded-2xl shadow mb-6">
            <h2 class="font-semibold mb-4">Services</h2>

            <table class="w-full text-sm" id="servicesTable">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-2">Service</th>
                        <th class="p-2">Qty</th>
                        <th class="p-2">Amount</th>
                        <th class="p-2">Total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                @foreach($services as $i => $service)
                <tr>
                    <td>
                        <select name="services[{{ $i }}][type]" class="input">
                            <option {{ $service->type == 'CSO' ? 'selected' : '' }}>CSO</option>
                            <option {{ $service->type == 'Supervisor' ? 'selected' : '' }}>Supervisor</option>
                            <option {{ $service->type == 'K9' ? 'selected' : '' }}>K9</option>
                            <option {{ $service->type == 'Operative' ? 'selected' : '' }}>Operative</option>
                        </select>
                    </td>
                    <td><input type="number" name="services[{{ $i }}][qty]" value="{{ $service->qty }}" class="input qty"></td>
                    <td><input type="number" name="services[{{ $i }}][amount]" value="{{ $service->amount }}" class="input amount"></td>
                    <td class="total text-center">{{ $service->total }}</td>
                    <td><button type="button" class="removeRow text-red-500">X</button></td>
                </tr>
                @endforeach
                </tbody>
            </table>

            <button type="button" id="addRow"
                class="mt-3 bg-green-600 text-white px-4 py-2 rounded-lg">
                + Add Service
            </button>
        </div>

        <!-- ================= DEPLOYMENT ================= -->
        <div class="bg-white p-6 rounded-2xl shadow mb-6">
            <h2 class="font-semibold mb-4">Deployment</h2>

            <div class="grid grid-cols-3 gap-4">
                <input type="number" name="day_shift" id="day" value="{{ $contract->day_shift ?? 0 }}">
                <input type="number" name="night_shift" id="night" value="{{ $contract->night_shift ?? 0 }}">
                <input type="number" name="total_personnel" id="totalPersonnel" value="{{ $contract->total_personnel ?? 0 }}" readonly>            
            </div>
        </div>

        <!-- ================= SUBMIT ================= -->
        <button class="bg-blue-600 text-white px-6 py-3 rounded-xl">
            Save Client & Contract
        </button>

    </form>

</div>

<!-- ================= JS ================= -->
<script>
let index = 1;

// Add row
document.getElementById('addRow').addEventListener('click', () => {
    let row = `
    <tr>
        <td>
            <select name="services[${index}][type]" class="input">
                <option>CSO</option>
                <option>Supervisor</option>
                <option>K9</option>
                <option>Operative</option>
            </select>
        </td>
        <td><input type="number" name="services[${index}][qty]" class="input qty"></td>
        <td><input type="number" name="services[${index}][amount]" class="input amount"></td>
        <td class="total text-center">0</td>
        <td><button type="button" class="removeRow text-red-500">X</button></td>
    </tr>
    `;
    document.querySelector('#servicesTable tbody').insertAdjacentHTML('beforeend', row);
    index++;
});

// Remove row
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('removeRow')) {
        e.target.closest('tr').remove();
    }
});

// Auto calculate service totals
document.addEventListener('input', function(e) {
    if (e.target.classList.contains('qty') || e.target.classList.contains('amount')) {
        let row = e.target.closest('tr');
        let qty = row.querySelector('.qty').value || 0;
        let amount = row.querySelector('.amount').value || 0;
        row.querySelector('.total').innerText = qty * amount;
    }
});

// Auto total personnel
document.getElementById('day').addEventListener('input', calcPersonnel);
document.getElementById('night').addEventListener('input', calcPersonnel);

function calcPersonnel() {
    let day = document.getElementById('day').value || 0;
    let night = document.getElementById('night').value || 0;
    document.getElementById('totalPersonnel').value = parseInt(day) + parseInt(night);
}
</script>

<style>
.input {
    border: 1px solid #ddd;
    padding: 8px;
    border-radius: 8px;
    width: 100%;
}
</style>

@endsection