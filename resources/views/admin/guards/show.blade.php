@extends('layouts.admin')

@section('content')

<div class="max-w-7xl mx-auto space-y-6">

    <!-- HERO SECTION WITH PHOTO AND BASIC INFO -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white rounded-xl shadow-lg overflow-hidden">
        <div class="p-8 flex gap-8">
            <!-- Photo -->
            <div class="flex-shrink-0">
                @if($guard->photo)
                    <img src="{{ asset('storage/'.$guard->photo) }}" 
                         alt="Guard Photo"
                         class="w-48 h-48 rounded-lg object-cover border-4 border-white shadow-lg">
                @else
                    <div class="w-48 h-48 rounded-lg bg-gray-400 flex items-center justify-center border-4 border-white">
                        <span class="text-4xl">👤</span>
                    </div>
                @endif
            </div>

            <!-- Info -->
            <div class="flex-1 py-4">
                <h1 class="text-4xl font-bold mb-4">
                    {{ $guard->first_name }} {{ $guard->middle_name }} {{ $guard->last_name }}
                </h1>

                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="opacity-90">Guard Code</p>
                        <p class="text-lg font-semibold">{{ $guard->guard_code ?? 'Not Assigned' }}</p>
                    </div>
                    <div>
                        <p class="opacity-90">Availability</p>
                        <p class="text-lg font-semibold">
                            <span class="px-3 py-1 rounded-full bg-green-400 text-green-900">
                                {{ ucfirst($guard->availability_status ?? 'Available') }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <p class="opacity-90">Date of Birth</p>
                        <p class="text-lg font-semibold">
                            {{ $guard->date_of_birth ? \Carbon\Carbon::parse($guard->date_of_birth)->format('d M Y (age ' . now()->diff($guard->date_of_birth)->y . ')') : '-' }}
                        </p>
                    </div>
                    <div>
                        <p class="opacity-90">Nationality</p>
                        <p class="text-lg font-semibold">{{ $guard->nationality ?? 'Nigerian' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- STATUS AND ACTIONS -->
    <div class="bg-white shadow rounded-xl p-6">
        <div class="flex justify-between items-start mb-4">
            <div>
                <h2 class="text-xl font-bold mb-3">Application Status</h2>
                <div class="flex items-center gap-4">
                    <span class="px-4 py-2 rounded-full text-white font-semibold text-sm
                        @if($guard->status == 'approved') bg-green-500
                        @elseif($guard->status == 'rejected') bg-red-500
                        @elseif($guard->status == 'submitted') bg-blue-500
                        @else bg-gray-500
                        @endif">
                        {{ ucfirst(str_replace('_', ' ', $guard->status)) }}
                    </span>

                    @if($guard->approved_by)
                        <span class="text-sm text-gray-600">
                            Approved by {{ optional($guard->approver)->name ?? 'N/A' }}
                            on {{ $guard->approved_at ? \Carbon\Carbon::parse($guard->approved_at)->format('d M Y') : '-' }}
                        </span>
                    @endif
                </div>
            </div>

            @if($guard->status == 'submitted')
                <div class="flex gap-2 flex-wrap justify-end">
                    <a href="{{ route('admin.fingerprint.verify.page', $guard->id) }}" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg text-sm">
                        🔍 Fingerprint Verify
                    </a>
                    <a href="{{ route('admin.guards.vetting.create', $guard->id) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm">
                        ✓ Go to Vetting
                    </a>
                </div>
            @endif
        </div>

        @if($guard->status == 'rejected')
            <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded mt-4">
                <p class="text-red-900"><strong>Rejection Reason:</strong></p>
                <p class="text-red-800 mt-1">{{ $guard->rejection_reason }}</p>
            </div>
        @endif

        @if($guard->status == 'submitted')
            <div class="mt-6 pt-4 border-t border-gray-200">
                <p class="text-sm font-semibold mb-3">Quick Actions:</p>
                <div class="flex gap-3">
                    <form method="POST" action="{{ route('admin.guards.approve', $guard->id) }}" class="inline">
                        @csrf
                        <button type="submit" onclick="return confirm('Approve this guard?')" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                            ✓ Approve
                        </button>
                    </form>

                    <button onclick="document.getElementById('rejectForm').classList.toggle('hidden')" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                        ✕ Reject
                    </button>
                </div>

                <form id="rejectForm" method="POST" action="{{ route('admin.guards.reject', $guard->id) }}" class="hidden mt-3">
                    @csrf
                    <div class="flex gap-2">
                        <textarea name="reason" placeholder="Reason for rejection..." required class="flex-1 border border-gray-300 rounded p-2 text-sm"></textarea>
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-medium whitespace-nowrap">Submit</button>
                    </div>
                </form>
            </div>
        @endif
    </div>

    <!-- TWO COLUMN LAYOUT -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- LEFT COLUMN - MAIN INFO -->
        <div class="lg:col-span-2 space-y-6">

            <!-- PERSONAL INFORMATION -->
            <div class="bg-white shadow rounded-xl p-6">
                <h2 class="text-xl font-bold mb-4 pb-3 border-b-2 border-blue-500">👤 Personal Information</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div class="bg-gray-50 p-3 rounded">
                        <p class="text-gray-600">Title</p>
                        <p class="font-semibold">{{ $guard->title ?? 'N/A' }}</p>
                    </div>
                    <div class="bg-gray-50 p-3 rounded">
                        <p class="text-gray-600">Gender</p>
                        <p class="font-semibold">{{ ucfirst($guard->sex ?? 'N/A') }}</p>
                    </div>
                    <div class="bg-gray-50 p-3 rounded">
                        <p class="text-gray-600">Marital Status</p>
                        <p class="font-semibold">{{ ucfirst($guard->marital_status ?? 'N/A') }}</p>
                    </div>
                    <div class="bg-gray-50 p-3 rounded">
                        <p class="text-gray-600">Religion</p>
                        <p class="font-semibold">{{ $guard->religion ?? 'N/A' }}</p>
                    </div>
                    <div class="bg-gray-50 p-3 rounded">
                        <p class="text-gray-600">Place of Birth</p>
                        <p class="font-semibold">{{ $guard->place_of_birth ?? 'N/A' }}</p>
                    </div>
                    <div class="bg-gray-50 p-3 rounded">
                        <p class="text-gray-600">State of Origin</p>
                        <p class="font-semibold">{{ $guard->state->name ?? $guard->state_of_origin ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>

            <!-- PHYSICAL CHARACTERISTICS -->
            <div class="bg-white shadow rounded-xl p-6">
                <h2 class="text-xl font-bold mb-4 pb-3 border-b-2 border-blue-500">📏 Physical Characteristics</h2>

                <div class="grid grid-cols-2 md:grid-cols-3 gap-4 text-sm">
                    <div class="bg-gray-50 p-3 rounded">
                        <p class="text-gray-600">Height</p>
                        <p class="font-semibold">{{ $guard->height ?? 'N/A' }}</p>
                    </div>
                    <div class="bg-gray-50 p-3 rounded">
                        <p class="text-gray-600">Complexion</p>
                        <p class="font-semibold">{{ $guard->complexion ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>

            <!-- CONTACT & ADDRESS INFORMATION -->
            <div class="bg-white shadow rounded-xl p-6">
                <h2 class="text-xl font-bold mb-4 pb-3 border-b-2 border-blue-500">📞 Contact & Address</h2>

                <div class="space-y-4 text-sm">
                    <div>
                        <p class="text-gray-600 font-semibold mb-1">Phone Number</p>
                        <a href="tel:{{ $guard->phone }}" class="text-blue-600 hover:underline text-lg">{{ $guard->phone ?? 'N/A' }}</a>
                    </div>
                    <div>
                        <p class="text-gray-600 font-semibold mb-1">Email</p>
                        <a href="mailto:{{ $guard->email }}" class="text-blue-600 hover:underline">{{ $guard->email ?? 'N/A' }}</a>
                    </div>
                    <div>
                        <p class="text-gray-600 font-semibold mb-1">Residential Address</p>
                        <p class="bg-gray-50 p-3 rounded">{{ $guard->residential_address ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 font-semibold mb-1">Permanent Address</p>
                        <p class="bg-gray-50 p-3 rounded">{{ $guard->permanent_address ?? 'N/A' }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-gray-600 font-semibold">State/Region</p>
                            <p class="font-semibold">{{ $guard->state->name ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600 font-semibold">LGA</p>
                            <p class="font-semibold">{{ $guard->local->name ?? 'N/A' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FAMILY INFORMATION -->
            @if($guard->parent || $guard->nextOfKin || $guard->dependants->count())
                <div class="bg-white shadow rounded-xl p-6">
                    <h2 class="text-xl font-bold mb-4 pb-3 border-b-2 border-blue-500">👨‍👩‍👧‍👦 Family Information</h2>

                    <div class="space-y-4">
                        @if($guard->parent)
                            <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
                                <p class="font-semibold text-blue-900 mb-2">Parent/Guardian</p>
                                <div class="text-sm space-y-1 text-blue-800">
                                    <p><strong>Name:</strong> {{ $guard->parent->father_name ?? 'N/A' }}</p>
                                    <p><strong>Phone:</strong> {{ $guard->parent->father_phone ?? 'N/A' }}</p>
                                    <p><strong>Mothe Name:</strong> {{ $guard->parent->mother_name ?? 'N/A' }}</p>
                                    <p><strong>Address:</strong> {{ $guard->parent->father_address ?? 'N/A' }}</p>
                                </div>
                            </div>
                        @endif

                        @if($guard->nextOfKin)
                            <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded">
                                <p class="font-semibold text-green-900 mb-2">Next of Kin</p>
                                <div class="text-sm space-y-1 text-green-800">
                                    <p><strong>Name:</strong> {{ $guard->nextOfKin->name ?? 'N/A' }}</p>
                                    <p><strong>Phone:</strong> {{ $guard->nextOfKin->phone ?? 'N/A' }}</p>
                                    <p><strong>Relationship:</strong> {{ $guard->nextOfKin->relationship ?? 'N/A' }}</p>
                                    <p><strong>Address:</strong> {{ $guard->nextOfKin->address ?? 'N/A' }}</p>
                                </div>
                            </div>
                        @endif

                        @if($guard->dependants->count())
                            <div class="bg-purple-50 border-l-4 border-purple-500 p-4 rounded">
                                <p class="font-semibold text-purple-900 mb-2">Dependants ({{ $guard->dependants->count() }})</p>
                                <div class="text-sm space-y-2 text-purple-800">
                                    @foreach($guard->dependants as $dep)
                                        <div class="bg-white p-2 rounded">
                                            <p><strong>{{ $dep->name }}</strong> • {{ $dep->relationship }} • Age: {{ $dep->age ?? 'N/A' }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- EDUCATION -->
            @if($guard->educations->count())
                <div class="bg-white shadow rounded-xl p-6">
                    <h2 class="text-xl font-bold mb-4 pb-3 border-b-2 border-blue-500">🎓 Educational Background</h2>

                    <div class="space-y-3">
                        @foreach($guard->educations as $edu)
                            <div class="border-l-4 border-yellow-500 bg-yellow-50 p-4 rounded">
                                <p class="font-semibold text-yellow-900">{{ $edu->school_name ?? 'N/A' }}</p>
                                <p class="text-sm text-yellow-800 mt-1">
                                    <strong>Qualification:</strong> {{ $edu->qualification ?? 'N/A' }}
                                    @if($edu->year_completed)
                                        • <strong>Completed:</strong> {{ $edu->year_completed }}
                                    @endif
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- EMPLOYMENT -->
            @if($guard->employments->count())
                <div class="bg-white shadow rounded-xl p-6">
                    <h2 class="text-xl font-bold mb-4 pb-3 border-b-2 border-blue-500">💼 Employment History</h2>

                    <div class="space-y-3">
                        @foreach($guard->employments as $job)
                            <div class="border-l-4 border-indigo-500 bg-indigo-50 p-4 rounded">
                                <p class="font-semibold text-indigo-900">{{ $job->employer_name ?? 'N/A' }}</p>
                                <p class="text-sm text-indigo-800 mt-1">
                                    <strong>Position:</strong> {{ $job->job_title ?? 'N/A' }} 
                                    • <strong>{{ $job->date_from ?? 'N/A' }} - {{ $job->date_to ?? 'Present' }}</strong>
                                </p>
                                @if($job->reason_for_leaving)
                                    <p class="text-sm text-indigo-700 mt-2"><strong>Reason for leaving:</strong> {{ $job->reason_for_leaving }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- REFERENCES -->
            @if($guard->references->count())
                <div class="bg-white shadow rounded-xl p-6">
                    <h2 class="text-xl font-bold mb-4 pb-3 border-b-2 border-blue-500">📋 References</h2>

                    <div class="space-y-3">
                        @foreach($guard->references as $ref)
                            <div class="border-l-4 border-orange-500 bg-orange-50 p-4 rounded">
                                <p class="font-semibold text-orange-900">{{ $ref->name ?? 'N/A' }}</p>
                                <p class="text-sm text-orange-800 mt-1">
                                    <strong>Title:</strong> {{ $ref->title ?? 'N/A' }}
                                    • <strong>Phone:</strong> {{ $ref->phone ?? 'N/A' }}
                                </p>
                                <p class="text-sm text-orange-800"><strong>Organization:</strong> {{ $ref->organization ?? 'N/A' }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- BIOMETRIC INFORMATION -->
            @if($guard->fingerprint_image || $guard->fingerprint_captured_at)
                <div class="bg-white shadow rounded-xl p-6">
                    <h2 class="text-xl font-bold mb-4 pb-3 border-b-2 border-blue-500">🔒 Biometric Information</h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @if($guard->fingerprint_image)
                            <div>
                                <p class="text-sm text-gray-600 font-semibold mb-2">Fingerprint Image</p>
                                <img src="{{ 'data:image/png;base64,' . $guard->fingerprint_image }}" 
                                     alt="Fingerprint" 
                                     class="w-full h-32 rounded border border-gray-300 object-cover">
                            </div>
                        @endif

                        @if($guard->fingerprint_captured_at)
                            <div class="bg-gray-50 p-4 rounded">
                                <p class="text-sm text-gray-600 font-semibold">Captured On</p>
                                <p class="text-lg font-semibold text-gray-900">
                                    {{ \Carbon\Carbon::parse($guard->fingerprint_captured_at)->format('d M Y H:i') }}
                                </p>
                                @if($guard->fingerprint_device)
                                    <p class="text-sm text-gray-600 mt-2">
                                        <strong>Device:</strong> {{ $guard->fingerprint_device }}
                                    </p>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            @endif

        </div>

        <!-- RIGHT COLUMN - DOCUMENTS & SUPPORTING INFO -->
        <div class="space-y-6">

            <!-- GUARANTORS -->
            @if($guard->guarantors->count())
                <div class="bg-white shadow rounded-xl p-6">
                    <h2 class="text-xl font-bold mb-4 pb-3 border-b-2 border-blue-500">💳 Guarantors</h2>

                    <div class="space-y-3">
                        @foreach($guard->guarantors as $guarantor)
                            <div class="border border-gray-200 rounded p-3">
                                <p class="font-semibold text-sm">{{ $guarantor->name }}</p>
                                <p class="text-xs text-gray-600 mt-1">{{ $guarantor->relationship ?? 'Guarantor' }}</p>
                                <p class="text-xs text-gray-600">{{ $guarantor->phone }}</p>
                                <p class="text-xs text-gray-600 mt-2">{{ $guarantor->residential_address }}</p>
                                @if($guarantor->id_file)
                                    <a href="{{ asset('storage/'.$guarantor->id_file) }}" target="_blank" 
                                       class="text-blue-600 text-xs hover:underline mt-2 block">
                                        📄 View ID Document
                                    </a>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- DOCUMENTS GALLERY -->
            <div class="bg-white shadow rounded-xl p-6">
                <h2 class="text-xl font-bold mb-4 pb-3 border-b-2 border-blue-500">📄 Documents</h2>

                <div class="space-y-3">
                    @php
                        $documentPaths = [
                            'Passport Photo' => $guard->photo ?: ($guard->documents->photo ?? null),
                            'ID Card' => $guard->documents->id_card ?? $guard->id_card,
                            'Certificate' => $guard->documents->certificate ?? $guard->certificate,
                        ];
                        $hasDocuments = collect($documentPaths)->contains(fn ($path) => filled($path))
                            || $guard->guarantors->contains(fn ($guarantor) => filled($guarantor->id_file));
                    @endphp

                    @foreach($documentPaths as $label => $path)
                        @if(filled($path))
                            @php
                                $documentUrl = asset('storage/' . ltrim($path, '/'));
                                $isImage = in_array(strtolower(pathinfo($path, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                            @endphp
                            <div class="border border-gray-200 rounded-lg overflow-hidden">
                                @if($isImage)
                                    <a href="{{ $documentUrl }}" target="_blank" rel="noopener">
                                        <img src="{{ $documentUrl }}" alt="{{ $label }}" class="w-full max-h-64 object-contain bg-gray-50">
                                    </a>
                                @endif
                                <a href="{{ $documentUrl }}" target="_blank" rel="noopener" class="block p-3 text-sm font-semibold text-blue-700 hover:underline">
                                    {{ $label }}{{ $isImage ? ' · View full size' : ' · Open file' }}
                                </a>
                            </div>
                        @endif
                    @endforeach

                    @unless($hasDocuments)
                        <p class="text-sm text-gray-500">No guard documents uploaded.</p>
                    @endunless

                    <!-- Guarantor Documents -->
                    @foreach($guard->guarantors as $guarantor)
                        @if($guarantor->id_file)
                            @php
                                $guarantorIdUrl = asset('storage/' . ltrim($guarantor->id_file, '/'));
                                $guarantorIdIsImage = in_array(strtolower(pathinfo($guarantor->id_file, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                            @endphp
                            <div class="border border-gray-200 rounded-lg overflow-hidden">
                                @if($guarantorIdIsImage)
                                    <a href="{{ $guarantorIdUrl }}" target="_blank" rel="noopener">
                                        <img src="{{ $guarantorIdUrl }}" alt="{{ $guarantor->name }} ID" class="w-full max-h-64 object-contain bg-gray-50">
                                    </a>
                                @endif
                                <a href="{{ $guarantorIdUrl }}" target="_blank" rel="noopener" class="block p-3 text-sm font-semibold text-blue-700 hover:underline">
                                    {{ $guarantor->name }}'s {{ $guarantor->id_type ?: 'ID Document' }}{{ $guarantorIdIsImage ? ' · View full size' : ' · Open file' }}
                                </a>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>

            <!-- APPROVAL & DATES -->
            <div class="bg-white shadow rounded-xl p-6">
                <h2 class="text-xl font-bold mb-4 pb-3 border-b-2 border-blue-500">⏱️ Dates & Timeline</h2>

                <div class="space-y-3 text-sm">
                    <div class="bg-gray-50 p-3 rounded">
                        <p class="text-gray-600">Created</p>
                        <p class="font-semibold">{{ $guard->created_at->format('d M Y H:i') }}</p>
                    </div>

                    @if($guard->submitted_at)
                        <div class="bg-blue-50 p-3 rounded">
                            <p class="text-gray-600">Submitted</p>
                            <p class="font-semibold">{{ \Carbon\Carbon::parse($guard->submitted_at)->format('d M Y H:i') }}</p>
                        </div>
                    @endif

                    @if($guard->approved_at)
                        <div class="bg-green-50 p-3 rounded">
                            <p class="text-gray-600">Approved</p>
                            <p class="font-semibold">{{ \Carbon\Carbon::parse($guard->approved_at)->format('d M Y H:i') }}</p>
                            @if($guard->approver)
                                <p class="text-xs text-gray-600 mt-1">By: {{ $guard->approver->name }}</p>
                            @endif
                        </div>
                    @endif

                    @if($guard->rejected_at)
                        <div class="bg-red-50 p-3 rounded">
                            <p class="text-gray-600">Rejected</p>
                            <p class="font-semibold">{{ \Carbon\Carbon::parse($guard->rejected_at)->format('d M Y H:i') }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- VETTING INFO -->
            @if($guard->vetting)
                <div class="bg-white shadow rounded-xl p-6">
                    <h2 class="text-xl font-bold mb-4 pb-3 border-b-2 border-blue-500">✓ Vetting Summary</h2>

                    <div class="space-y-3">
                        <div class="bg-indigo-50 p-3 rounded">
                            <p class="text-gray-600 text-sm">Recommendation</p>
                            <p class="font-semibold text-indigo-900">{{ ucfirst($guard->vetting->recommendation) }}</p>
                        </div>

                        @if($guard->vetting->vetting_comment)
                            <div class="bg-gray-50 p-3 rounded">
                                <p class="text-gray-600 text-sm">Comments</p>
                                <p class="text-sm text-gray-800 mt-1">{{ $guard->vetting->vetting_comment }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

        </div>

    </div>

    <!-- DEPLOYMENT HISTORY -->
    <div class="bg-white shadow rounded-xl p-6">
        <h2 class="text-xl font-bold mb-4 pb-3 border-b-2 border-blue-500">🗺️ Deployment History</h2>

        @if($guard->deployments->count())
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-3 text-left font-semibold">📍 Location</th>
                            <th class="px-4 py-3 text-left font-semibold">📅 Start Date</th>
                            <th class="px-4 py-3 text-left font-semibold">📅 End Date</th>
                            <th class="px-4 py-3 text-left font-semibold">👤 Assigned By</th>
                            <th class="px-4 py-3 text-left font-semibold">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y">
                        @forelse($guard->deployments->sortByDesc('deployment_date') as $deployment)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3">
                                    <span class="font-semibold">{{ $deployment->location ?? 'N/A' }}</span>
                                    @if($deployment->client_site)
                                        <p class="text-xs text-gray-600">{{ $deployment->client_site->name ?? '' }}</p>
                                    @endif
                                </td>
                                <td class="px-4 py-3">{{ \Carbon\Carbon::parse($deployment->deployment_date)->format('d M Y') }}</td>
                                <td class="px-4 py-3">
                                    @if($deployment->end_date)
                                        <span class="text-red-600 font-semibold">{{ \Carbon\Carbon::parse($deployment->end_date)->format('d M Y') }}</span>
                                    @else
                                        <span class="text-green-600 font-semibold">Active</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">{{ optional($deployment->manager)->name ?? 'N/A' }}</td>
                                <td class="px-4 py-3">
                                    @if(is_null($deployment->end_date))
                                        <form method="POST" action="{{ route('admin.guards.deployment.end', $deployment->id) }}" class="inline">
                                            @csrf
                                            <button type="submit" onclick="return confirm('End this deployment?')" 
                                                    class="text-red-600 hover:text-red-800 font-semibold text-sm">
                                                End
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-gray-400 text-sm">Ended</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-gray-500">No deployment history yet</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-8 text-gray-500">
                <p>No deployment history yet</p>
            </div>
        @endif
    </div>

</div>

@endsection