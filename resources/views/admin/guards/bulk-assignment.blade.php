@extends('layouts.admin')
@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100 py-8 px-4">
    <div class="max-w-6xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-4xl font-bold text-slate-900 mb-2">Bulk Guard Assignment</h1>
                    <p class="text-slate-600">Assign multiple guards to a location at once</p>
                </div>
                <a href="{{ route('admin.guards.deployments') }}" 
                   class="inline-flex items-center px-6 py-3 bg-slate-600 text-white rounded-lg hover:bg-slate-700 transition">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    Back to Deployments
                </a>
            </div>
        </div>

        <!-- Alert Messages -->
        @if ($errors->any())
            <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-red-600 mt-0.5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                    </svg>
                    <div>
                        <h3 class="font-semibold text-red-900">Error</h3>
                        <ul class="mt-2 list-disc list-inside text-sm text-red-700">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        @if (session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4">
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-green-600 mt-0.5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    <div>
                        <h3 class="font-semibold text-green-900">Success</h3>
                        <p class="mt-1 text-sm text-green-700">{{ session('success') }}</p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Main Form -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <form method="POST" action="{{ route('admin.guards.bulk.assignment.store') }}" class="divide-y divide-slate-200">
                @csrf

                <!-- Location Selection -->
                <div class="p-8">
                    <h2 class="text-xl font-semibold text-slate-900 mb-6 flex items-center">
                        <span class="flex-shrink-0 flex items-center justify-center h-10 w-10 rounded-full bg-blue-100 text-blue-600 font-bold mr-4">1</span>
                        Select Deployment Location
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="client" class="block text-sm font-medium text-slate-700 mb-3">Client</label>
                            <select id="client" name="client_id"
                                class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                                required>
                                <option value="">-- Select a Client --</option>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}">{{ $client->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="site" class="block text-sm font-medium text-slate-700 mb-3">Location/Site</label>
                            <select id="site" name="client_site_id"
                                class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                                required disabled>
                                <option value="">-- Select a Location --</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Deployment Date -->
                <div class="p-8">
                    <h2 class="text-xl font-semibold text-slate-900 mb-6 flex items-center">
                        <span class="flex-shrink-0 flex items-center justify-center h-10 w-10 rounded-full bg-blue-100 text-blue-600 font-bold mr-4">2</span>
                        Deployment Date
                    </h2>

                    <div class="w-full md:w-1/3">
                        <label for="deployment_date" class="block text-sm font-medium text-slate-700 mb-3">Date</label>
                        <input type="date" id="deployment_date" name="deployment_date" 
                            class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                            required>
                    </div>
                </div>

                <!-- Guard Selection -->
                <div class="p-8">
                    <h2 class="text-xl font-semibold text-slate-900 mb-6 flex items-center">
                        <span class="flex-shrink-0 flex items-center justify-center h-10 w-10 rounded-full bg-blue-100 text-blue-600 font-bold mr-4">3</span>
                        Select Guards
                    </h2>

                    <div class="mb-4">
                        <div class="flex items-center space-x-4 mb-4">
                            <button type="button" id="select-all-btn" 
                                class="px-4 py-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition font-medium text-sm">
                                Select All
                            </button>
                            <button type="button" id="deselect-all-btn"
                                class="px-4 py-2 bg-slate-50 text-slate-600 rounded-lg hover:bg-slate-100 transition font-medium text-sm">
                                Deselect All
                            </button>
                            <span class="text-sm text-slate-600">
                                <span id="selected-count">0</span> / <span id="total-count">{{ count($availableGuards) }}</span> guards selected
                            </span>
                        </div>
                    </div>

                    @if($availableGuards->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 max-h-96 overflow-y-auto pr-2">
                            @foreach($availableGuards as $guard)
                                <label class="guard-checkbox-item p-4 border border-slate-200 rounded-lg hover:border-blue-400 hover:bg-blue-50 cursor-pointer transition">
                                    <div class="flex items-start">
                                        <input type="checkbox" name="guard_ids[]" value="{{ $guard->id }}" 
                                            class="guard-checkbox mt-1 w-4 h-4 text-blue-600 border-slate-300 rounded focus:ring-2 focus:ring-blue-500 cursor-pointer">
                                        <div class="ml-3 flex-1">
                                            <p class="font-medium text-slate-900">{{ $guard->first_name }} {{ $guard->last_name }}</p>
                                            <p class="text-sm text-slate-600">{{ $guard->phone }}</p>
                                            <p class="text-xs text-slate-500 mt-1">
                                                <span class="inline-block px-2 py-1 bg-green-100 text-green-700 rounded">Approved</span>
                                            </p>
                                        </div>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    @else
                        <div class="bg-slate-50 border border-slate-200 rounded-lg p-8 text-center">
                            <svg class="mx-auto h-12 w-12 text-slate-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"></path>
                            </svg>
                            <p class="text-slate-600">No available guards for deployment</p>
                            <p class="text-sm text-slate-500 mt-1">All approved guards are currently deployed</p>
                        </div>
                    @endif
                </div>

                <!-- Actions -->
                <div class="px-8 py-6 bg-slate-50 flex justify-end gap-4">
                    <a href="{{ route('admin.guards.deployments') }}" 
                       class="px-6 py-3 border border-slate-300 text-slate-700 rounded-lg hover:bg-slate-50 transition font-medium">
                        Cancel
                    </a>
                    <button type="submit" 
                        class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium inline-flex items-center"
                        id="submit-btn" disabled>
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                        </svg>
                        Assign Guards
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Client change - load sites
    document.getElementById('client').addEventListener('change', function() {
        const clientId = this.value;
        const siteSelect = document.getElementById('site');
        
        siteSelect.innerHTML = '<option value="">-- Select a Location --</option>';
        siteSelect.disabled = !clientId;
        
        if (clientId) {
            const clients = @json($clients);
            const client = clients.find(c => c.id == clientId);
            
            if (client && client.sites) {
                client.sites.forEach(site => {
                    const option = document.createElement('option');
                    option.value = site.id;
                    option.textContent = site.name + ' - ' + site.address;
                    siteSelect.appendChild(option);
                });
            }
        }
    });

    // Update selected count
    function updateSelectedCount() {
        const checked = document.querySelectorAll('.guard-checkbox:checked').length;
        document.getElementById('selected-count').textContent = checked;
        document.getElementById('submit-btn').disabled = checked === 0;
    }

    // Select all checkboxes
    document.getElementById('select-all-btn').addEventListener('click', function(e) {
        e.preventDefault();
        document.querySelectorAll('.guard-checkbox').forEach(checkbox => {
            checkbox.checked = true;
        });
        updateSelectedCount();
    });

    // Deselect all checkboxes
    document.getElementById('deselect-all-btn').addEventListener('click', function(e) {
        e.preventDefault();
        document.querySelectorAll('.guard-checkbox').forEach(checkbox => {
            checkbox.checked = false;
        });
        updateSelectedCount();
    });

    // Listen to checkbox changes
    document.querySelectorAll('.guard-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', updateSelectedCount);
    });

    // Initial count
    document.getElementById('total-count').textContent = document.querySelectorAll('.guard-checkbox').length;
</script>
@endsection
