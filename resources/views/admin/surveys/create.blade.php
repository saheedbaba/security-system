@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <div class="bg-white shadow rounded-xl p-6">
        <div class="card-header">New Survey for {{ $client->name }}</div>

        <form method="POST" action="{{ route('admin.surveys.store', $client->id) }}">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block font-semibold mb-1">Client</label>
                    <div class="p-3 bg-gray-50 rounded">{{ $client->name }}</div>
                </div>

                <div>
                    <label for="client_site_id" class="block font-semibold mb-1">Client Site</label>
                    <select id="client_site_id" name="client_site_id" class="w-full rounded border-gray-300">
                        <option value="">Select site (optional)</option>
                        @foreach($client->sites as $site)
                            <option value="{{ $site->id }}" {{ old('client_site_id') == $site->id ? 'selected' : '' }}>
                                {{ $site->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('client_site_id')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="md:col-span-2">
                    <label for="location_address" class="block font-semibold mb-1">Location Address</label>
                    <textarea id="location_address" name="location_address" rows="3" class="w-full rounded border-gray-300">{{ old('location_address') }}</textarea>
                    @error('location_address')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="facility_type" class="block font-semibold mb-1">Facility Type</label>
                    <input id="facility_type" name="facility_type" value="{{ old('facility_type') }}" class="w-full rounded border-gray-300" />
                    @error('facility_type')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="conducted_by" class="block font-semibold mb-1">Conducted By</label>
                    <input id="conducted_by" name="conducted_by" value="{{ old('conducted_by') }}" class="w-full rounded border-gray-300" required />
                    @error('conducted_by')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="survey_datetime" class="block font-semibold mb-1">Survey Date/Time</label>
                    <input id="survey_datetime" name="survey_datetime" type="datetime-local" value="{{ old('survey_datetime') }}" class="w-full rounded border-gray-300" required />
                    @error('survey_datetime')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="md:col-span-2">
                    <label for="other_notes" class="block font-semibold mb-1">Other Notes</label>
                    <textarea id="other_notes" name="other_notes" rows="3" class="w-full rounded border-gray-300">{{ old('other_notes') }}</textarea>
                    @error('other_notes')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="mb-4">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="font-semibold">Survey Items</h3>
                    <button type="button" onclick="addSurveyItemRow()" class="btn btn-sm btn-primary">Add Item</button>
                </div>

                <div id="item-rows" class="space-y-4">
                    @php
                        $items = old('items', [
                            ['description' => '', 'is_available' => 'yes', 'remarks' => ''],
                        ]);
                    @endphp

                    @foreach($items as $index => $item)
                        <div class="grid grid-cols-12 gap-4 items-end item-row" data-index="{{ $index }}">
                            <div class="col-span-12 md:col-span-5">
                                <label class="block font-semibold mb-1">Description</label>
                                <input type="text" name="items[{{ $index }}][description]" value="{{ $item['description'] }}" class="w-full rounded border-gray-300" required />
                                @error("items.$index.description")<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                            </div>
                            <div class="col-span-12 md:col-span-3">
                                <label class="block font-semibold mb-1">Available</label>
                                <select name="items[{{ $index }}][is_available]" class="w-full rounded border-gray-300">
                                    <option value="yes" {{ ($item['is_available'] ?? '') === 'yes' ? 'selected' : '' }}>Yes</option>
                                    <option value="no" {{ ($item['is_available'] ?? '') === 'no' ? 'selected' : '' }}>No</option>
                                </select>
                                @error("items.$index.is_available")<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                            </div>
                            <div class="col-span-12 md:col-span-3">
                                <label class="block font-semibold mb-1">Remarks</label>
                                <input type="text" name="items[{{ $index }}][remarks]" value="{{ $item['remarks'] }}" class="w-full rounded border-gray-300" />
                                @error("items.$index.remarks")<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                            </div>
                            <div class="col-span-12 md:col-span-1">
                                <button type="button" onclick="removeSurveyItemRow(this)" class="mt-6 btn btn-sm btn-danger">Remove</button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="btn btn-primary">Save Survey</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function addSurveyItemRow() {
        const container = document.getElementById('item-rows');
        const index = container.children.length;
        const row = document.createElement('div');
        row.className = 'grid grid-cols-12 gap-4 items-end item-row';
        row.dataset.index = index;
        row.innerHTML = `
            <div class="col-span-12 md:col-span-5">
                <label class="block font-semibold mb-1">Description</label>
                <input type="text" name="items[${index}][description]" class="w-full rounded border-gray-300" required />
            </div>
            <div class="col-span-12 md:col-span-3">
                <label class="block font-semibold mb-1">Available</label>
                <select name="items[${index}][is_available]" class="w-full rounded border-gray-300">
                    <option value="yes">Yes</option>
                    <option value="no">No</option>
                </select>
            </div>
            <div class="col-span-12 md:col-span-3">
                <label class="block font-semibold mb-1">Remarks</label>
                <input type="text" name="items[${index}][remarks]" class="w-full rounded border-gray-300" />
            </div>
            <div class="col-span-12 md:col-span-1">
                <button type="button" onclick="removeSurveyItemRow(this)" class="mt-6 btn btn-sm btn-danger">Remove</button>
            </div>
        `;
        container.appendChild(row);
    }

    function removeSurveyItemRow(button) {
        const row = button.closest('.item-row');
        if (!row) return;
        row.remove();
        updateItemRowIndexes();
    }

    function updateItemRowIndexes() {
        const container = document.getElementById('item-rows');
        Array.from(container.children).forEach((row, index) => {
            row.dataset.index = index;
            row.querySelectorAll('input, select').forEach((input) => {
                const name = input.name.replace(/items\[\d+\]/, `items[${index}]`);
                input.name = name;
            });
        });
    }
</script>
@endpush
