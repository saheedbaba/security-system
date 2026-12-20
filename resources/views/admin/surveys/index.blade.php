@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <div class="bg-white shadow rounded-xl p-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-xl font-bold">Surveys</h2>
                <p class="text-gray-600">All surveys recorded in the system.</p>
            </div>
            <a href="{{ route('admin.clients.index') }}" class="btn btn-primary">Clients</a>
        </div>

        <div>
            @if($surveys->count())
                <table class="w-full text-sm border">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-2 border">#</th>
                            <th class="p-2 border">Client</th>
                            <th class="p-2 border">Date</th>
                            <th class="p-2 border">Conducted By</th>
                            <th class="p-2 border">Facility Type</th>
                            <th class="p-2 border">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($surveys as $survey)
                            <tr>
                                <td class="p-2 border">{{ $survey->id }}</td>
                                <td class="p-2 border">{{ $survey->client->name }}</td>
                                <td class="p-2 border">{{ date('Y-m-d H:i', strtotime($survey->survey_datetime)) }}</td>
                                <td class="p-2 border">{{ $survey->conducted_by }}</td>
                                <td class="p-2 border">{{ $survey->facility_type ?? 'N/A' }}</td>
                                <td class="p-2 border">
                                    <a href="{{ route('admin.surveys.show', $survey->id) }}" class="btn btn-sm btn-primary">View</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $surveys->links() }}
                </div>
            @else
                <p>No surveys found.</p>
            @endif
        </div>
    </div>
</div>
@endsection
