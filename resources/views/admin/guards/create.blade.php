@extends('layouts.admin')

@section('content')

<div class="max-w-4xl mx-auto">

    <!-- HERO SECTION -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white rounded-xl shadow-lg p-8 mb-6">
        <h1 class="text-4xl font-bold mb-2">New Guard Application</h1>
        <p class="text-blue-100 text-lg">Start the recruitment process for a new security guard member</p>
    </div>

    <!-- WELCOME CARD -->
    <div class="bg-white shadow-lg rounded-xl p-8">

        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-3">Welcome to Guard Registration</h2>
            <p class="text-gray-600 leading-relaxed">
                This is a multi-step application process that will guide you through collecting all necessary information about the new guard. 
                Each step is carefully designed to ensure we capture all important details for recruitment and compliance.
            </p>
        </div>

        <!-- STEPS PREVIEW -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-8">
            <h3 class="font-semibold text-blue-900 mb-4">📋 Application Steps (10 total)</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
                <div class="flex items-start gap-3">
                    <span class="flex-shrink-0 w-6 h-6 bg-blue-600 text-white rounded-full flex items-center justify-center text-xs font-bold">1</span>
                    <div>
                        <p class="font-medium text-gray-900">Personal Information</p>
                        <p class="text-gray-600">Basic details & demographics</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <span class="flex-shrink-0 w-6 h-6 bg-blue-600 text-white rounded-full flex items-center justify-center text-xs font-bold">2</span>
                    <div>
                        <p class="font-medium text-gray-900">Family Information</p>
                        <p class="text-gray-600">Parents & guardians</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <span class="flex-shrink-0 w-6 h-6 bg-blue-600 text-white rounded-full flex items-center justify-center text-xs font-bold">3</span>
                    <div>
                        <p class="font-medium text-gray-900">Next of Kin</p>
                        <p class="text-gray-600">Emergency contact</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <span class="flex-shrink-0 w-6 h-6 bg-blue-600 text-white rounded-full flex items-center justify-center text-xs font-bold">4</span>
                    <div>
                        <p class="font-medium text-gray-900">Dependants</p>
                        <p class="text-gray-600">Family members</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <span class="flex-shrink-0 w-6 h-6 bg-blue-600 text-white rounded-full flex items-center justify-center text-xs font-bold">5</span>
                    <div>
                        <p class="font-medium text-gray-900">Education</p>
                        <p class="text-gray-600">Academic background</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <span class="flex-shrink-0 w-6 h-6 bg-blue-600 text-white rounded-full flex items-center justify-center text-xs font-bold">6</span>
                    <div>
                        <p class="font-medium text-gray-900">Employment</p>
                        <p class="text-gray-600">Work history</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <span class="flex-shrink-0 w-6 h-6 bg-blue-600 text-white rounded-full flex items-center justify-center text-xs font-bold">7</span>
                    <div>
                        <p class="font-medium text-gray-900">References</p>
                        <p class="text-gray-600">Professional contacts</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <span class="flex-shrink-0 w-6 h-6 bg-blue-600 text-white rounded-full flex items-center justify-center text-xs font-bold">8</span>
                    <div>
                        <p class="font-medium text-gray-900">Guarantors</p>
                        <p class="text-gray-600">Guarantor details</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <span class="flex-shrink-0 w-6 h-6 bg-blue-600 text-white rounded-full flex items-center justify-center text-xs font-bold">9</span>
                    <div>
                        <p class="font-medium text-gray-900">Background</p>
                        <p class="text-gray-600">Security clearance info</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <span class="flex-shrink-0 w-6 h-6 bg-blue-600 text-white rounded-full flex items-center justify-center text-xs font-bold">10</span>
                    <div>
                        <p class="font-medium text-gray-900">Documents</p>
                        <p class="text-gray-600">Upload required files</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- QUICK INFO SECTION -->
        <div class="bg-gray-50 border border-gray-200 rounded-lg p-6 mb-8">
            <h3 class="font-semibold text-gray-900 mb-4">👤 Quick Information</h3>
            <p class="text-sm text-gray-600 mb-6">Enter the basic information to get started:</p>

            <form method="POST" action="{{ route('admin.guards.store') }}">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">First Name *</label>
                        <input type="text" name="first_name"
                               class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="John"
                               required>
                        @error('first_name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Last Name *</label>
                        <input type="text" name="last_name"
                               class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="Doe"
                               required>
                        @error('last_name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Date of Birth *</label>
                        <input type="date" name="date_of_birth"
                               class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                               required>
                        @error('date_of_birth')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number *</label>
                        <input type="text" name="phone"
                               class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="08012345678"
                               pattern="[0-9]{11}"
                               required>
                        @error('phone')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- BUTTONS -->
                <div class="flex gap-3 justify-between">
                    <a href="{{ route('admin.guards.index') }}"
                       class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-3 rounded-lg font-medium transition">
                        ← Cancel
                    </a>

                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-medium transition shadow-md">
                        Start Application → 
                    </button>
                </div>

            </form>
        </div>

        <!-- INFO BOX -->
        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
            <p class="text-sm text-green-800">
                <strong>💡 Tip:</strong> You can save your progress at each step and come back later to complete the application.
            </p>
        </div>

    </div>

</div>

@endsection