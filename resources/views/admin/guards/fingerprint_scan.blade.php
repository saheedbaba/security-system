@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white shadow rounded-2xl p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold">Fingerprint Capture</h1>
                <p class="text-sm text-gray-500">Use a local fingerprint scanner or fallback upload to register a guard biometric.</p>
            </div>
            <div>
                <a href="{{ route('admin.guards.step', [$guard->id, 8]) }}" class="bg-gray-200 px-4 py-2 rounded-lg text-sm">Back to registration</a>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-4 p-4 rounded-lg bg-green-50 text-green-700">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="mb-4 p-4 rounded-lg bg-red-50 text-red-700">{{ session('error') }}</div>
        @endif

        <div class="grid gap-6 lg:grid-cols-2">
            <div class="space-y-4">
                <div class="p-4 rounded-xl border border-gray-200 bg-gray-50">
                    <h2 class="font-semibold mb-2">Device integration</h2>
                    <p class="text-sm text-gray-600">
                        This page connects to a local fingerprint scanner bridge and proxies the request through Laravel.
                        Make sure the local scanner service is running at <code class="bg-white px-1 py-0.5 rounded">{{ config('biometrics.scanner_host') }}/scan</code>.
                    </p>
                </div>

                <button id="scanButton" type="button" class="w-full bg-blue-600 text-white px-4 py-3 rounded-lg hover:bg-blue-700">
                    Capture fingerprint from local scanner
                </button>

                <div class="space-y-3">
                    <div class="rounded-xl border border-gray-200 p-4">
                        <h3 class="font-semibold mb-2">Scanner status</h3>
                        <p id="scannerStatus" class="text-sm text-gray-600">Ready to capture fingerprint...</p>
                    </div>

                    <div class="rounded-xl border border-gray-200 p-4">
                        <h3 class="font-semibold mb-2">Latest captured fingerprint</h3>
                        <div class="space-y-2">
                            <img id="fingerprintPreview" src="{{ $guard->fingerprint_image ? asset('storage/'.$guard->fingerprint_image) : '' }}" class="w-full h-56 object-contain rounded-lg border bg-gray-100" @if(!$guard->fingerprint_image) style="display:none" @endif>
                            <p class="text-sm text-gray-600">{{ $guard->fingerprint_image ? 'Preview of the last captured image.' : 'No fingerprint image captured yet.' }}</p>
                        </div>
                    </div>

                    <div class="rounded-xl border border-gray-200 p-4">
                        <h3 class="font-semibold mb-2">Device info</h3>
                        <p class="text-sm text-gray-600">{{ $guard->fingerprint_device ?? 'No device recorded yet.' }}</p>
                    </div>
                </div>
            </div>

            <div>
                <form method="POST" action="{{ route('admin.guards.fingerprint.save', $guard->id) }}" enctype="multipart/form-data">
                    @csrf

                    <input type="hidden" name="fingerprint_image" id="fingerprintImageInput" value="{{ old('fingerprint_image') }}">
                    <input type="hidden" name="fingerprint_device" id="fingerprintDeviceInput" value="{{ old('fingerprint_device', $guard->fingerprint_device) }}">

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2">Fingerprint template</label>
                        <textarea id="fingerprintTemplateInput" name="fingerprint_template" rows="6" class="border p-3 rounded-lg w-full">{{ old('fingerprint_template', $guard->fingerprint_template) }}</textarea>
                        @error('fingerprint_template') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        <p class="text-xs text-gray-500 mt-1">If your scanner provides template data, paste it here.</p>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-2">Fallback fingerprint image</label>
                        <input type="file" name="fingerprint_file" accept="image/*" class="border p-2 rounded-lg w-full">
                        @error('fingerprint_file') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        <p class="text-xs text-gray-500 mt-1">Use this only if the scanner bridge is unavailable.</p>
                    </div>

                    <div class="flex justify-between items-center">
                        <a href="{{ route('admin.guards.step', [$guard->id, 8]) }}" class="text-gray-600 hover:text-gray-900">Back to step 8</a>
                        <button type="submit" class="bg-green-600 text-white px-5 py-3 rounded-lg hover:bg-green-700">Save fingerprint data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
{{-- Load the official HID DigitalPersona SDKs --}}
<script src="https://unpkg.com/@digitalpersona/websdk@v1"></script>
<script src="https://unpkg.com/@digitalpersona/fingerprint@v1"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const scanButton          = document.getElementById('scanButton');
    const scannerStatus       = document.getElementById('scannerStatus');
    const fingerprintPreview  = document.getElementById('fingerprintPreview');
    const fingerprintImageInput    = document.getElementById('fingerprintImageInput');
    const fingerprintTemplateInput = document.getElementById('fingerprintTemplateInput');
    const fingerprintDeviceInput   = document.getElementById('fingerprintDeviceInput');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    // Initialise the DigitalPersona Web API (talks to local dphost.exe via WebSocket)
    const api = new Fingerprint.WebApi({ debug: false });

    let capturedSample = null;
    let capturedImage  = null;

    // ── Device events ──────────────────────────────────────────────────
    api.onDeviceConnected = (e) => {
        scannerStatus.textContent = `Scanner connected: ${e.deviceUid}`;
        scanButton.disabled = false;
    };

    api.onDeviceDisconnected = (e) => {
        scannerStatus.textContent = 'Scanner disconnected. Please plug in the device.';
    };

    api.onCommunicationFailed = (e) => {
        scannerStatus.textContent =
            'Cannot reach the HID Authentication Device Client. '
            + 'Please install it from: https://digitalpersona.hidglobal.com/lite-client/';
        scanButton.disabled = true;
    };

    // ── Sample captured ────────────────────────────────────────────────
    api.onSamplesAcquired = async (event) => {
        try {
            const samples = JSON.parse(event.samples);
            if (!samples || samples.length === 0) {
                scannerStatus.textContent = 'No sample data received. Try again.';
                return;
            }

            // The sample is a base64url PNG image
            capturedSample = samples[0];
            capturedImage  = `data:image/png;base64,${btoa(Fingerprint.b64UrlToUtf8(capturedSample))}`;

            // Show preview
            fingerprintPreview.src = capturedImage;
            fingerprintPreview.style.display = 'block';

            // Fill hidden inputs so the save form can submit them
            fingerprintImageInput.value    = capturedImage;      // data URI
            fingerprintTemplateInput.value = capturedSample;     // raw base64url template
            fingerprintDeviceInput.value   = event.deviceUid;

            scannerStatus.textContent = '✅ Fingerprint captured! Review and click "Save fingerprint data".';

            await api.stopAcquisition();

        } catch (err) {
            scannerStatus.textContent = 'Error processing sample: ' + err.message;
            console.error(err);
        }
    };

    api.onQualityReported = (e) => {
        const quality = e.quality;
        const messages = {
            0: 'Quality: Good ✅', 1: 'No image', 2: 'Too light',
            3: 'Too dark', 4: 'Too noisy', 6: 'Not enough features',
            7: 'Not centered — place finger properly', 21: 'Wet finger — dry your finger',
            22: 'Fake finger detected', 23: 'Too small — press harder',
        };
        if (quality !== 0) {
            scannerStatus.textContent = messages[quality] || `Quality issue (code ${quality})`;
        }
    };

    api.onErrorOccurred = (e) => {
        scannerStatus.textContent = `Scanner error (code ${e.error}). Replug the device and try again.`;
    };

    // ── Scan button ────────────────────────────────────────────────────
    scanButton.addEventListener('click', async () => {
        scannerStatus.textContent = 'Connecting to scanner...';
        fingerprintPreview.style.display = 'none';
        capturedSample = null;

        try {
            // PngImage = format 5 — gives us a usable image + template
            await api.startAcquisition(Fingerprint.SampleFormat.PngImage);
            scannerStatus.textContent = 'Place your finger on the scanner...';
        } catch (err) {
            scannerStatus.textContent = 'Failed to start scanner: ' + err.message;
            console.error(err);
        }
    });

    // ── Save to Laravel ────────────────────────────────────────────────
    // The form already has the hidden inputs populated by onSamplesAcquired.
    // The existing POST form in your blade will submit fingerprintImageInput,
    // fingerprintTemplateInput, fingerprintDeviceInput to saveFingerprint().

    // ── Auto-connect on page load ──────────────────────────────────────
    // The SDK automatically tries to connect to dphost on page load.
    // Just enumerate devices to show status.
    api.enumerateDevices()
        .then(devices => {
            if (devices.length > 0) {
                scannerStatus.textContent = `${devices.length} scanner(s) detected. Ready.`;
            } else {
                scannerStatus.textContent = 'No scanner detected. Plug in the device.';
            }
        })
        .catch(() => {
            scannerStatus.textContent = 'HID client not running. Install the Authentication Device Client.';
        });
});
</script>
@endpush
@endsection
