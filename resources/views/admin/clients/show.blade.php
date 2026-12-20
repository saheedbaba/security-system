@extends('layouts.admin')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100 py-8 px-4">
    <div class="max-w-7xl mx-auto">
        
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <div class="flex items-center gap-3 mb-2">
                        <div class="h-12 w-12 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10.5 1.5H5.75A2.75 2.75 0 003 4.25v11.5A2.75 2.75 0 005.75 18.5h8.5a2.75 2.75 0 002.75-2.75V9"></path>
                                <path d="M14 1v6h6"></path>
                            </svg>
                        </div>
                        <h1 class="text-4xl font-bold text-slate-900">{{ $client->name }}</h1>
                    </div>
                    <p class="text-slate-600">{{ $client->business_type ?? 'Business Partner' }}</p>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('admin.surveys.create', $client->id) }}" class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        New Survey
                    </a>
                    <a href="{{ route('admin.clients.edit', $client->id) }}" class="inline-flex items-center px-6 py-3 bg-slate-600 text-white rounded-lg hover:bg-slate-700 transition font-medium">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-7-4l7.414-7.414a2 2 0 112.828 2.828L12.828 12"></path>
                        </svg>
                        Edit
                    </a>
                </div>
            </div>
        </div>

        <!-- Client Details Card -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-8">
            <div class="bg-gradient-to-r from-slate-800 to-slate-900 px-8 py-6">
                <h2 class="text-xl font-semibold text-white flex items-center">
                    <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Client Details
                </h2>
            </div>

            <div class="px-8 py-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Email -->
                    <div>
                        <p class="text-sm font-medium text-slate-600 mb-2">📧 Email</p>
                        <p class="text-lg text-slate-900 font-semibold">{{ $client->email ?? 'N/A' }}</p>
                    </div>

                    <!-- Phone -->
                    <div>
                        <p class="text-sm font-medium text-slate-600 mb-2">📞 Phone</p>
                        <p class="text-lg text-slate-900 font-semibold">{{ $client->phone ?? 'N/A' }}</p>
                    </div>

                    <!-- Contact Person -->
                    <div>
                        <p class="text-sm font-medium text-slate-600 mb-2">👤 Contact Person</p>
                        <p class="text-lg text-slate-900 font-semibold">{{ $client->contact_person ?? 'N/A' }}</p>
                    </div>

                    <!-- Contact Phone -->
                    <div>
                        <p class="text-sm font-medium text-slate-600 mb-2">📱 Contact Phone</p>
                        <p class="text-lg text-slate-900 font-semibold">{{ $client->contact_phone ?? 'N/A' }}</p>
                    </div>

                    <!-- Address (spanning 2 cols) -->
                    <div class="md:col-span-2">
                        <p class="text-sm font-medium text-slate-600 mb-2">📍 Address</p>
                        <p class="text-lg text-slate-900 font-semibold">{{ $client->address ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contracts Section -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="bg-gradient-to-r from-slate-800 to-slate-900 px-8 py-6">
                <h2 class="text-xl font-semibold text-white flex items-center">
                    <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Contracts
                </h2>
            </div>

            <div class="px-8 py-6">
                @if($client->contracts->count())
                    <div class="space-y-6">
                        @foreach($client->contracts as $contract)
                            <div class="border border-slate-200 rounded-lg p-6 hover:shadow-md transition">
                                <!-- Contract Header -->
                                <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4 pb-6 border-b border-slate-200">
                                    <div class="flex-1">
                                        <div class="flex items-center gap-3 mb-2">
                                            <h3 class="text-xl font-bold text-slate-900">{{ $contract->contract_number }}</h3>
                                            <span class="px-3 py-1 rounded-full text-sm font-semibold 
                                                @if($contract->status === 'active') bg-green-100 text-green-800
                                                @elseif($contract->status === 'completed') bg-slate-100 text-slate-800
                                                @elseif($contract->status === 'terminated') bg-red-100 text-red-800
                                                @else bg-yellow-100 text-yellow-800 @endif">
                                                {{ ucfirst($contract->status ?? 'Pending') }}
                                            </span>
                                        </div>
                                        <p class="text-sm text-slate-600">Signed: <span class="font-semibold text-slate-900">{{ $contract->mou_date?->format('M d, Y') ?? 'N/A' }}</span></p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-3xl font-bold text-blue-600">₦{{ number_format($contract->total_contract_amount, 2) }}</p>
                                        <p class="text-sm text-slate-600">Total Amount</p>
                                    </div>
                                </div>

                                <!-- Contract Details Grid -->
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 py-6">
                                    <!-- Deployment Date -->
                                    <div class="bg-blue-50 rounded-lg p-4">
                                        <p class="text-xs font-semibold text-blue-600 uppercase tracking-wider">Deployment Date</p>
                                        <p class="text-lg font-bold text-slate-900 mt-1">{{ $contract->deployment_date?->format('M d, Y') ?? 'N/A' }}</p>
                                    </div>

                                    <!-- Start Date -->
                                    <div class="bg-green-50 rounded-lg p-4">
                                        <p class="text-xs font-semibold text-green-600 uppercase tracking-wider">Contract Start</p>
                                        <p class="text-lg font-bold text-slate-900 mt-1">{{ $contract->start_date?->format('M d, Y') ?? 'N/A' }}</p>
                                    </div>

                                    <!-- End Date -->
                                    <div class="bg-orange-50 rounded-lg p-4">
                                        <p class="text-xs font-semibold text-orange-600 uppercase tracking-wider">Contract End</p>
                                        <p class="text-lg font-bold text-slate-900 mt-1">{{ $contract->end_date?->format('M d, Y') ?? 'N/A' }}</p>
                                    </div>

                                    <!-- Duration -->
                                    <div class="bg-purple-50 rounded-lg p-4">
                                        <p class="text-xs font-semibold text-purple-600 uppercase tracking-wider">Duration</p>
                                        <p class="text-lg font-bold text-slate-900 mt-1">{{ $contract->duration_months ?? 'N/A' }} <span class="text-sm font-normal text-slate-600">months</span></p>
                                    </div>
                                </div>

                                <!-- Personnel Details -->
                                <div class="grid grid-cols-3 gap-6 py-6 border-t border-slate-200">
                                    <div>
                                        <p class="text-sm font-medium text-slate-600 mb-1">👨‍💼 Day Shift</p>
                                        <p class="text-2xl font-bold text-slate-900">{{ $contract->day_shift }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-slate-600 mb-1">👮 Night Shift</p>
                                        <p class="text-2xl font-bold text-slate-900">{{ $contract->night_shift }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-slate-600 mb-1">👥 Total Personnel</p>
                                        <p class="text-2xl font-bold text-slate-900">{{ $contract->total_personnel }}</p>
                                    </div>
                                </div>

                                <!-- Services Table -->
                                @if($contract->services->count())
                                    <div class="mt-6 pt-6 border-t border-slate-200">
                                        <h4 class="font-semibold text-slate-900 mb-4">📋 Services</h4>
                                        <div class="overflow-x-auto">
                                            <table class="w-full text-sm">
                                                <thead class="bg-slate-100">
                                                    <tr>
                                                        <th class="px-4 py-3 text-left font-semibold text-slate-700">Type</th>
                                                        <th class="px-4 py-3 text-center font-semibold text-slate-700">Quantity</th>
                                                        <th class="px-4 py-3 text-right font-semibold text-slate-700">Unit Amount</th>
                                                        <th class="px-4 py-3 text-right font-semibold text-slate-700">Total</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="divide-y divide-slate-200">
                                                    @foreach($contract->services as $service)
                                                        <tr class="hover:bg-slate-50 transition">
                                                            <td class="px-4 py-3 text-slate-900 font-medium">{{ $service->type }}</td>
                                                            <td class="px-4 py-3 text-center text-slate-700">{{ $service->qty }}</td>
                                                            <td class="px-4 py-3 text-right text-slate-700">₦{{ number_format($service->amount, 2) }}</td>
                                                            <td class="px-4 py-3 text-right font-semibold text-slate-900">₦{{ number_format($service->qty * $service->amount, 2) }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                @endif

                                <!-- Actions -->
                                <div class="mt-6 pt-6 border-t border-slate-200 flex gap-3">
                                    <a href="{{ route('admin.contracts.mou', $contract->id) }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition font-medium">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                        View MOU
                                    </a>
                                    <a href="{{ route('admin.contracts.mou.download', $contract->id) }}" class="inline-flex items-center px-4 py-2 bg-green-50 text-green-600 rounded-lg hover:bg-green-100 transition font-medium">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                                        </svg>
                                        Download PDF
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12">
                        <svg class="mx-auto h-16 w-16 text-slate-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <p class="text-slate-600 text-lg font-medium">No contracts found</p>
                        <p class="text-slate-500 text-sm mt-2">Create a new contract to get started</p>
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>

    <div class="bg-white shadow rounded-xl p-6">
        <div class="card-header">Surveys</div>
        <div class="card-body">
            @if($client->surveys->count())
                <table class="w-full text-sm border">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-2 border">#</th>
                            <th class="p-2 border">Date</th>
                            <th class="p-2 border">Conducted By</th>
                            <th class="p-2 border">Facility Type</th>
                            <th class="p-2 border">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($client->surveys as $survey)
                            <tr>
                                <td class="p-2 border">{{ $survey->id }}</td>
                                <td class="p-2 border">{{ $survey->survey_datetime ? date('Y-m-d H:i', strtotime($survey->survey_datetime)) : 'N/A' }}</td>
                                <td class="p-2 border">{{ $survey->conducted_by }}</td>
                                <td class="p-2 border">{{ $survey->facility_type ?? 'N/A' }}</td>
                                <td class="p-2 border">
                                    <a href="{{ route('admin.surveys.show', $survey->id) }}" class="btn btn-sm btn-primary">View</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p>No surveys found.</p>
            @endif
        </div>
    </div>

</div>
@endsection