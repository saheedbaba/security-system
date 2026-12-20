@extends('layouts.admin')

@section('content')

<div class="max-w-6xl mx-auto">

    <!-- Progress Bar -->
    <div class="mb-8">
        <div class="flex items-center justify-between text-sm font-medium text-gray-600 mb-3">
            <span class="text-blue-600 font-bold">📝 Step 1: Personal Information & Passport Photo</span>
            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-bold">1 of 10</span>
        </div>

        <div class="w-full bg-gray-200 rounded-full h-3 mt-2 overflow-hidden">
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 h-3 rounded-full" style="width: 10%; transition: width 0.3s;"></div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        @if(session('success'))
            <div class="lg:col-span-3 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6" role="alert">
                <strong class="font-bold">Success!</strong>
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif
        @if(session('error'))
            <div class="lg:col-span-3 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6" role="alert">
                <strong class="font-bold">Error!</strong>
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif
        @if($errors->any())
            <div class="lg:col-span-3 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6" role="alert">
                <strong class="font-bold">Error!</strong>
                <ul class="mt-2 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- LEFT COLUMN - FORM (2/3) -->
        <div class="lg:col-span-2">
            <div class="bg-white shadow-lg rounded-xl p-8">

                <h2 class="text-2xl font-bold mb-6 pb-4 border-b-2 border-blue-500">Personal Information</h2>

                <form method="POST" action="{{ $guard ? route('admin.guards.save.step', [$guard->id, 1]) : route('admin.guards.store') }}" enctype="multipart/form-data">
                    @csrf

                    <input type="hidden" id="photoDataInput" name="photo_data">
                    <div class="space-y-6">

                        <!-- ROW 1 -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <!-- Title -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Title</label>
                                <select name="title" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="">Select Title</option>
                                    <option value="Mr" {{ old('title', $guard->title ?? '') == 'Mr' ? 'selected' : '' }}>Mr</option>
                                    <option value="Mrs" {{ old('title', $guard->title ?? '') == 'Mrs' ? 'selected' : '' }}>Mrs</option>
                                    <option value="Miss" {{ old('title', $guard->title ?? '') == 'Miss' ? 'selected' : '' }}>Miss</option>
                                </select>
                            </div>

                            <!-- First Name -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">First Name *</label>
                                <input type="text" name="first_name" value="{{ old('first_name', $guard->first_name ?? '') }}" required class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="John">
                                @error('first_name')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Middle Name -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Middle Name</label>
                                <input type="text" name="middle_name" value="{{ old('middle_name', $guard->middle_name ?? '') }}" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Optional">
                            </div>
                        </div>

                        <!-- ROW 2 -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <!-- Last Name -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Last Name *</label>
                                <input type="text" name="last_name" value="{{ old('last_name', $guard->last_name ?? '') }}" required class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Doe">
                                @error('last_name')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- DOB -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Date of Birth *</label>
                                <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $guard->date_of_birth ?? '') }}" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>

                            <!-- Place of Birth -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Place of Birth</label>
                                <input type="text" name="place_of_birth" value="{{ old('place_of_birth', $guard->place_of_birth ?? '') }}" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="City/Town">
                            </div>
                        </div>

                        <!-- ROW 3 -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <!-- Nationality -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Nationality *</label>
                                <input type="text" name="nationality" value="{{ old('nationality', $guard->nationality ?? 'Nigerian') }}" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Nigerian">
                            </div>

                            <!-- Gender -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Sex *</label>
                                <select name="sex" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="">Select Gender</option>
                                    <option value="male" {{ old('sex', $guard->sex ?? '') == 'male' ? 'selected' : '' }}>Male</option>
                                    <option value="female" {{ old('sex', $guard->sex ?? '') == 'female' ? 'selected' : '' }}>Female</option>
                                </select>
                            </div>

                            <!-- Marital Status -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Marital Status *</label>
                                <select name="marital_status" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="">Select Status</option>
                                    <option value="single" {{ old('marital_status', $guard->marital_status ?? '') == 'single' ? 'selected' : '' }}>Single</option>
                                    <option value="married" {{ old('marital_status', $guard->marital_status ?? '') == 'married' ? 'selected' : '' }}>Married</option>
                                    <option value="divorced" {{ old('marital_status', $guard->marital_status ?? '') == 'divorced' ? 'selected' : '' }}>Divorced</option>
                                    <option value="widowed" {{ old('marital_status', $guard->marital_status ?? '') == 'widowed' ? 'selected' : '' }}>Widowed</option>
                                </select>
                            </div>
                        </div>

                        <!-- ROW 4 -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Height -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Height (cm)</label>
                                <input type="number" name="height" value="{{ old('height', $guard->height ?? '') }}" placeholder="170" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>

                            <!-- Complexion -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Complexion</label>
                                <input type="text" name="complexion" value="{{ old('complexion', $guard->complexion ?? '') }}" placeholder="Fair, Dark, etc." class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>

                        <!-- CONTACT INFO -->
                        <div class="border-t-2 border-gray-200 pt-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">📞 Contact Information</h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <!-- Phone -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Phone Number *</label>
                                    <input type="text" name="phone" value="{{ old('phone', $guard->phone ?? '') }}" placeholder="08012345678" pattern="[0-9]{11}" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>

                                <!-- Religion -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Religion</label>
                                    <input type="text" name="religion" value="{{ old('religion', $guard->religion ?? '') }}" placeholder="Christianity, Islam, etc." class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                            </div>
                        </div>

                        <!-- LOCATION INFO -->
                        <div class="border-t-2 border-gray-200 pt-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">📍 Location Information</h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <!-- State -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">State of Origin</label>
                                    <select name="state_of_origin" class="state w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                        <option value="">Select State</option>
                                        @foreach(\App\Models\State::all() as $state)
                                            <option value="{{ $state->id }}" {{ old('state_of_origin', $guard->state_of_origin ?? '') == $state->id ? 'selected' : '' }}>
                                                {{ $state->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- LGA -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">LGA</label>
                                    <select name="lga" class="lga w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                        <option value="">Select LGA</option>
                                        @php
                                            $selectedState = \App\Models\State::where('id', $guard->state_of_origin ?? null)->first();
                                        @endphp

                                        @if($selectedState && $selectedState->lgas)
                                            @foreach($selectedState->lgas as $lga)
                                                <option value="{{ $lga->id }}" {{ old('lga', $guard->lga ?? '') == $lga->id ? 'selected' : '' }}>
                                                    {{ $lga->name }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- ADDRESSES -->
                        <div class="border-t-2 border-gray-200 pt-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">🏠 Addresses</h3>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Deployment State</label>
                                    <select name="state_id" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                        <option value="">Select State</option>
                                        @foreach($states as $state)
                                            <option value="{{ $state->id }}" {{ old('state_id', $guard->state_id ?? '') == $state->id ? 'selected' : '' }}>
                                                {{ $state->name }}
                                            </option>
                                        @endforeach
                                    </select>
                            </div>  
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Residential Address</label>
                                    <textarea name="residential_address" rows="3" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Enter current address">{{ old('residential_address', $guard->residential_address ?? '') }}</textarea>
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Permanent Address</label>
                                    <textarea name="permanent_address" rows="3" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Enter permanent address">{{ old('permanent_address', $guard->permanent_address ?? '') }}</textarea>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Buttons -->
                    <div class="mt-8 pt-6 border-t-2 border-gray-200 flex justify-between gap-4">
                        <a href="{{ route('admin.guards.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-3 rounded-lg font-medium transition">
                            ← Cancel
                        </a>

                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-medium transition shadow-md">
                            Save & Continue →
                        </button>
                    </div>

                </form>

            </div>
        </div>

        <!-- RIGHT COLUMN - PASSPORT PHOTO (1/3) -->
        <div>
            <div class="bg-white shadow-lg rounded-xl p-6 sticky top-6">

                <h3 class="text-lg font-bold mb-4 pb-3 border-b-2 border-blue-500">📸 Passport Photo</h3>

                <!-- Photo Preview -->
                <div id="photoPreview" class="mb-4 bg-gray-100 rounded-lg overflow-hidden" style="display: none;">
                    <img id="capturedPhoto" src="" alt="Captured Photo" class="w-full h-auto">
                </div>

                <div id="noPhotoPlaceholder" class="mb-4 bg-gradient-to-br from-gray-100 to-gray-200 rounded-lg p-6 text-center">
                    <p class="text-4xl mb-2">📷</p>
                    <p class="text-sm text-gray-600">No photo yet</p>
                </div>

                <!-- Webcam Section -->
                <div id="webcamSection" class="mb-4">
                    <div id="webcamContainer" class="hidden mb-4 rounded-lg overflow-hidden bg-black">
                        <video id="webcam" width="100%" height="auto" autoplay playsinline></video>
                    </div>

                    <div class="space-y-2">
                        <button type="button" id="startCameraBtn" onclick="startCamera()" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg font-medium transition">
                            📷 Start Camera
                        </button>

                        <button type="button" id="capturePhotoBtn" onclick="capturePhoto()" class="w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded-lg font-medium transition hidden">
                            ✓ Capture Photo
                        </button>

                        <button type="button" id="stopCameraBtn" onclick="stopCamera()" class="w-full bg-red-600 hover:bg-red-700 text-white py-2 rounded-lg font-medium transition hidden">
                            Stop Camera
                        </button>

                        <button type="button" id="retakeBtn" onclick="retakePhoto()" class="w-full bg-yellow-600 hover:bg-yellow-700 text-white py-2 rounded-lg font-medium transition hidden">
                            🔄 Retake Photo
                        </button>
                    </div>
                </div>

                <!-- Hidden Canvas -->
                <canvas id="canvas" style="display: none;"></canvas>

                <!-- Or Upload -->
                <div class="relative mb-4">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-300"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-2 bg-white text-gray-500">or</span>
                    </div>
                </div>

                <!-- Info Box -->
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 mt-4 text-sm text-blue-800">
                    <p><strong>💡 Tip:</strong> Use a clear, front-facing photo for best results.</p>
                </div>

            </div>
        </div>

    </div>

</div>

<script>
let stream = null;
let photoData = null;

async function startCamera() {
    try {
        stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' } });
        const video = document.getElementById('webcam');
        video.srcObject = stream;
        
        document.getElementById('webcamContainer').classList.remove('hidden');
        document.getElementById('startCameraBtn').classList.add('hidden');
        document.getElementById('capturePhotoBtn').classList.remove('hidden');
        document.getElementById('stopCameraBtn').classList.remove('hidden');
    } catch (err) {
        alert('Unable to access camera: ' + err.message);
    }
}

function capturePhoto() {
    const video = document.getElementById('webcam');
    const canvas = document.getElementById('canvas');
    const ctx = canvas.getContext('2d');
    
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    ctx.drawImage(video, 0, 0);
    
    photoData = canvas.toDataURL('image/jpeg');
    
    // Display preview
    document.getElementById('capturedPhoto').src = photoData;
    document.getElementById('photoPreview').style.display = 'block';
    document.getElementById('noPhotoPlaceholder').style.display = 'none';
    
    document.getElementById('photoDataInput').value = canvas.toDataURL('image/jpeg');
    
    stopCamera();
    document.getElementById('retakeBtn').classList.remove('hidden');
    document.getElementById('capturePhotoBtn').classList.add('hidden');
}

function stopCamera() {
    if (stream) {
        stream.getTracks().forEach(track => track.stop());
        document.getElementById('webcamContainer').classList.add('hidden');
        document.getElementById('startCameraBtn').classList.remove('hidden');
        document.getElementById('capturePhotoBtn').classList.add('hidden');
        document.getElementById('stopCameraBtn').classList.add('hidden');
    }
}

function retakePhoto() {
    photoData = null;
    document.getElementById('photoPreview').style.display = 'none';
    document.getElementById('noPhotoPlaceholder').style.display = 'block';
    document.getElementById('retakeBtn').classList.add('hidden');
    document.getElementById('startCameraBtn').classList.remove('hidden');
}

function handlePhotoUpload(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            photoData = e.target.result;
            document.getElementById('capturedPhoto').src = photoData;
            document.getElementById('photoPreview').style.display = 'block';
            document.getElementById('noPhotoPlaceholder').style.display = 'none';
            document.getElementById('retakeBtn').classList.remove('hidden');
            
            let input = document.getElementById('photoDataInput');
            if (!input) {
                input = document.createElement('input');
                input.id = 'photoDataInput';
                input.type = 'hidden';
                input.name = 'photo_data';
                document.querySelector('form').appendChild(input);
            }
            input.value = photoData;
        };
        reader.readAsDataURL(file);
    }
}

document.addEventListener('change', function (e) {

    if (e.target.classList.contains('state')) {

        let stateSelect = e.target;
        let lgaSelect = document.querySelector('.lga');

        let stateId = stateSelect.value;

        lgaSelect.innerHTML = '<option>Loading...</option>';

        if (stateId) {
            fetch(`/admin/lgas/${stateId}`)
                .then(res => res.json())
                .then(data => {
                    lgaSelect.innerHTML = '<option value="">Select LGA</option>';

                    data.forEach(lga => {
                        lgaSelect.innerHTML += `<option value="${lga.id}">${lga.name}</option>`;
                    });
                });
        } else {
            lgaSelect.innerHTML = '<option value="">Select LGA</option>';
        }
    }

});
</script>
@endsection