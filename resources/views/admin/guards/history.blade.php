@extends('layouts.admin')

@section('content')
<div class="bg-white p-6 rounded shadow">
    <h2 class="text-xl font-bold mb-4">
        Deployment History - {{ $guard->first_name }} {{ $guard->last_name }}
    </h2>

    <div class="space-y-4">
        @foreach($guard->deployments as $deployment)
            <div class="border-l-4 pl-4
                {{ is_null($deployment->end_date) ? 'border-green-500' : 'border-gray-400' }}">
                
                <p><strong>Location:</strong> {{ $deployment->client?->name }} - {{ $deployment->site?->name }}</p>
                <p><strong>Start:</strong> {{ $deployment->deployment_date }}</p>
                <p><strong>End:</strong> {{ $deployment->end_date ?? 'Active' }}</p>
            </div>
        @endforeach
    </div>
</div>
@endsection