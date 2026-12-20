@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <div class="bg-white shadow rounded-xl p-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-xl font-bold">Survey #{{ $survey->id }}</h2>
                <p class="text-gray-600">{{ $survey->client->name }} — {{ date('Y-m-d H:i', strtotime($survey->survey_datetime)) }}</p>
            </div>
            <div class="space-x-2">
                <a href="{{ route('admin.clients.show', $survey->client->id) }}" class="btn btn-secondary">Client</a>
                <a href="{{ route('admin.surveys.index') }}" class="btn btn-primary">All Surveys</a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            <div class="bg-gray-50 rounded-xl p-4">
                <p><strong>Client Site:</strong> {{ $survey->client_site_id ? optional($survey->client->sites->find($survey->client_site_id))->name : 'N/A' }}</p>
                <p><strong>Location Address:</strong> {{ $survey->location_address }}</p>
                <p><strong>Facility Type:</strong> {{ $survey->facility_type ?? 'N/A' }}</p>
            </div>
            <div class="bg-gray-50 rounded-xl p-4">
                <p><strong>Conducted By:</strong> {{ $survey->conducted_by }}</p>
                <p><strong>Survey Date:</strong> {{ date('Y-m-d H:i', strtotime($survey->survey_datetime)) }}</p>
                <p><strong>Approved By:</strong> {{ $survey->approved_by ?? 'Pending' }}</p>
            </div>
        </div>

        <div class="bg-white shadow rounded-xl p-6">
            <h3 class="font-semibold mb-4">Survey Items</h3>
            @if($survey->items->count())
                <table class="w-full text-sm border">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-2 border">Description</th>
                            <th class="p-2 border">Available</th>
                            <th class="p-2 border">Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($survey->items as $item)
                            <tr>
                                <td class="p-2 border">{{ $item->description }}</td>
                                <td class="p-2 border">{{ $item->is_available ? 'Yes' : 'No' }}</td>
                                <td class="p-2 border">{{ $item->remarks ?? '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p>No survey items recorded.</p>
            @endif
        </div>
    </div>
</div>
@endsection
