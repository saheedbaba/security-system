@extends('layouts.admin')

@section('content')

<div class="max-w-5xl mx-auto">

    <!-- Progress -->
    <div class="mb-6">
        <div class="flex justify-between text-sm font-medium text-gray-600">
            <span class="text-blue-600 font-bold">Step 8: Document Upload</span>
            <span>Step 8 of 10</span>
        </div>
        <div class="w-full bg-gray-200 h-2 rounded-full mt-2">
            <div class="bg-blue-600 h-2 rounded-full" style="width: 80%"></div>
        </div>
    </div>

    <div class="bg-white shadow rounded-2xl p-6">

        <h2 class="text-xl font-semibold mb-2">Upload Documents</h2>
        <p class="text-sm text-gray-500 mb-6">
            Ensure all uploaded documents are clear and valid.
        </p>

        <form method="POST"
              action="{{ route('admin.guards.save.step', [$guard->id, 8]) }}"
              enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Passport Photo -->
                <div>
                    <label class="block text-sm font-medium mb-1">Passport Photo *</label>

                    @if($guard->passport_photo)
                        <img src="{{ asset('storage/'.$guard->passport_photo) }}"
                             class="w-24 h-24 rounded-full mb-2 object-cover">
                    @endif

                    <input type="file"
                           name="passport_photo"
                           accept="image/*"
                           class="border p-2 rounded-lg w-full">

                    <small class="text-gray-400">JPG/PNG only</small>
                </div>

                <!-- ID Card -->
                <div>
                    <label class="block text-sm font-medium mb-1">Valid ID Card *</label>

                    @if($guard->id_card)
                        <a href="{{ asset('storage/'.$guard->id_card) }}"
                           target="_blank"
                           class="text-blue-600 text-sm block mb-2">
                           View Uploaded ID
                        </a>
                    @endif

                    <input type="file"
                           name="id_card"
                           class="border p-2 rounded-lg w-full">

                    <small class="text-gray-400">PDF, JPG, or PNG</small>
                </div>

            </div>

            <!-- Certificates -->
            <div class="mt-6">
                <label class="block text-sm font-medium mb-2">
                    Certificates (Optional)
                </label>

                @if($guard->certificate)
                    <a href="{{ asset('storage/'.$guard->certificate) }}"
                       target="_blank"
                       class="text-blue-600 text-sm block mb-2">
                       View Uploaded Certificate
                    </a>
                @endif

                <input type="file"
                       name="certificate"
                       class="border p-2 rounded-lg w-full">

                <small class="text-gray-400">PDF or Image</small>
            </div>

            <!-- Fingerprint Capture -->
            <div class="mt-6 p-4 border rounded-2xl bg-gray-50">
                <div class="flex flex-col gap-3">
                    <div>
                        <h3 class="text-lg font-semibold">Fingerprint Capture</h3>
                        <p class="text-sm text-gray-500">Connect a local fingerprint device, or use the fallback upload/template option below.</p>
                    </div>

                    <a href="{{ route('admin.guards.fingerprint.scan', $guard->id) }}" class="inline-flex items-center justify-center rounded-lg bg-green-600 px-4 py-2 text-white hover:bg-green-700">
                        Scan with fingerprint device
                    </a>

                    <div>
                        <label class="block text-sm font-medium mb-1">Upload fingerprint scan</label>
                        <input type="file" name="fingerprint_file" accept="image/*" class="border p-2 rounded-lg w-full">
                        <small class="text-gray-400">Optional fallback if the device bridge is unavailable.</small>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Fingerprint template (optional)</label>
                        <textarea name="fingerprint_template" rows="3" class="border p-2 rounded-lg w-full">{{ old('fingerprint_template', $guard->fingerprint_template ?? '') }}</textarea>
                        <small class="text-gray-400">Paste scanner template data when available.</small>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <div class="flex justify-between mt-8">
                <a href="{{ route('admin.guards.step', [$guard->id, 7]) }}"
                   class="bg-gray-200 px-4 py-2 rounded-lg">
                    ← Previous
                </a>

                <button type="submit"
                        class="bg-blue-600 text-white px-6 py-2 rounded-lg">
                    Save & Continue →
                </button>
            </div>

        </form>

    </div>

</div>

@endsection