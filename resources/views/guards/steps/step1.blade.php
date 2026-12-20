@extends('layouts.admin')

@section('content')

<div class="max-w-5xl mx-auto">

    <!-- Progress Bar -->
    <div class="mb-6">
        <div class="flex items-center justify-between text-sm font-medium text-gray-600">
            <span class="text-blue-600 font-bold">Step 1: Personal Info</span>
            <span>Step 1 of 10</span>
        </div>

        <div class="w-full bg-gray-200 rounded-full h-2 mt-2">
            <div class="bg-blue-600 h-2 rounded-full" style="width: 10%"></div>
        </div>
    </div>

    <!-- Card -->
    <div class="bg-white shadow rounded-2xl p-6">

        <h2 class="text-xl font-semibold mb-6">Guard Personal Information</h2>

<form method="POST" action="{{ $guard ? route('admin.guards.save.step', [$guard->id, 1]) : route('admin.guards.store.step1') }}" >            
    @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Title -->
                <h3 class="text-md font-semibold mt-6 mb-2">Personal Details</h3>
                <div>
                    <label class="block text-sm font-medium mb-1">Title</label>
                    <select name="title" class="w-full border rounded-lg p-2">
                        <option value="">Select</option>
                        <option value="Mr" {{ old('title', $guard->title ?? '') == 'Mr' ? 'selected' : '' }}>Mr</option>
                        <option value="Mrs" {{ old('title', $guard->title ?? '') == 'Mrs' ? 'selected' : '' }}>Mrs</option>
                        <option value="Miss" {{ old('title', $guard->title ?? '') == 'Miss' ? 'selected' : '' }}>Miss</option>
                    </select>
                </div>

                <!-- First Name -->
                <div>
                    <label class="block text-sm font-medium mb-1">First Name *</label>
                    <input type="text" name="first_name" value="{{ old('first_name', $guard->first_name ?? '') }}" required class="w-full border rounded-lg p-2">
                    @error('first_name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Middle Name -->
                <div>
                    <label class="block text-sm font-medium mb-1">Middle Name</label>
                    <input type="text" name="middle_name" value="{{ old('middle_name', $guard->middle_name ?? '') }}" class="w-full border rounded-lg p-2">
                </div>

                <!-- Last Name -->
                <div>
                    <label class="block text-sm font-medium mb-1">Last Name *</label>
                    <input type="text" name="last_name" value="{{ old('last_name', $guard->last_name ?? '') }}" required class="w-full border rounded-lg p-2">
                    @error('last_name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- DOB -->
                <div>
                    <label class="block text-sm font-medium mb-1">Date of Birth *</label>
                    <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $guard->date_of_birth ?? '') }}" class="w-full border rounded-lg p-2">
                </div>

                <!-- Place of Birth -->
                <div>
                    <label class="block text-sm font-medium mb-1">Place of Birth</label>
                    <input type="text" name="place_of_birth" value="{{ old('place_of_birth', $guard->place_of_birth ?? '') }}" class="w-full border rounded-lg p-2">
                </div>

                <!-- Nationality -->
                <div>
                    <label class="block text-sm font-medium mb-1">Nationality *</label>
                    <input type="text" name="nationality" value="{{ old('nationality', $guard->nationality ?? '') }}" class="w-full border rounded-lg p-2">
                </div>

                <!-- Gender -->
                <div>
                    <label class="block text-sm font-medium mb-1">Sex *</label>
                    <select name="sex" class="w-full border rounded-lg p-2">
                        <option value="">Select</option>
                        <option value="male" {{ old('sex', $guard->sex ?? '') == 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ old('sex', $guard->sex ?? '') == 'female' ? 'selected' : '' }}>Female</option>
                    </select>
                </div>

                <!-- Height -->
                <div>
                    <label class="block text-sm font-medium mb-1">Height </label>
                    <input type="number" name="height" value="{{ old('height', $guard->height ?? '') }}" placeholder="Height in cm" class="w-full border rounded-lg p-2">
                </div>

                <!-- Complexion -->
                <div>
                    <label class="block text-sm font-medium mb-1">Complexion</label>
                    <input type="text" name="complexion" value="{{ old('complexion', $guard->complexion ?? '') }}" class="w-full border rounded-lg p-2">
                </div>

                <!-- Marital Status -->
                <div>
                    <label class="block text-sm font-medium mb-1">Marital Status *</label>
                    <select name="marital_status" class="w-full border rounded-lg p-2">
                        <option value="">Select</option>
                        <option value="single" {{ old('marital_status', $guard->marital_status ?? '') == 'single' ? 'selected' : '' }}>Single</option>
                        <option value="married" {{ old('marital_status', $guard->marital_status ?? '') == 'married' ? 'selected' : '' }}>Married</option>
                        <option value="divorced" {{ old('marital_status', $guard->marital_status ?? '') == 'divorced' ? 'selected' : '' }}>Divorced</option>
                        <option value="widowed" {{ old('marital_status', $guard->marital_status ?? '') == 'widowed' ? 'selected' : '' }}>Widowed</option>
                    </select>
                </div>

                <!-- Phone -->
                <h3 class="text-md font-semibold mt-6 mb-2">Contact Information</h3>
                <div>
                    <label class="block text-sm font-medium mb-1">Phone *</label>
                    <input type="text" name="phone" value="{{ old('phone', $guard->phone ?? '') }}" placeholder="e.g. 08012345678" pattern="[0-9]{11}" class="w-full border rounded-lg p-2">
                </div>
                
                <!-- Religion -->
                <h3 class="text-md font-semibold mt-6 mb-2">Origin Information</h3>
                <div>
                    <label class="block text-sm font-medium mb-1">Religion</label>
                    <input type="text" name="religion" value="{{ old('religion', $guard->religion ?? '') }}" class="w-full border rounded-lg p-2">
                </div>

                <!-- State -->
                <div>
                    <label class="block text-sm font-medium mb-1">State of Origin</label>
                    <input type="text" name="state_of_origin" value="{{ old('state_of_origin', $guard->state_of_origin ?? '') }}" class="w-full border rounded-lg p-2">
                </div>

                <!-- LGA -->
                <div>
                    <label class="block text-sm font-medium mb-1">LGA</label>
                    <input type="text" name="lga" value="{{ old('lga', $guard->lga ?? '') }}" class="w-full border rounded-lg p-2">
                </div>

            </div>

            <!-- Addresses -->
            <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <label class="block text-sm font-medium mb-1">Residential Address</label>
                    <textarea name="residential_address" rows="3" class="w-full border rounded-lg p-2">{{ old('residential_address', $guard->residential_address ?? '') }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Permanent Address</label>
                    <textarea name="permanent_address" rows="3" class="w-full border rounded-lg p-2">{{ old('permanent_address', $guard->permanent_address ?? '') }}</textarea>
                </div>

            </div>

            <!-- Buttons -->
            <div class="mt-8 flex justify-between">

                <a href="{{ route('admin.guards.index') }}"
                   class="bg-gray-200 px-4 py-2 rounded-lg">
                    Cancel
                </a>

                <button type="submit"
                        class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                    Save & Continue →
                </button>

            </div>

        </form>

    </div>

</div>

@endsection