@extends('layouts.admin')

@section('content')

<div class="max-w-6xl mx-auto">

    <!-- Progress Bar -->
    <div class="mb-8">
        <div class="flex items-center justify-between text-sm font-medium text-gray-600 mb-3">
            <span class="text-blue-600 font-bold">📎 Step 8: Document Upload</span>
            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-bold">8 of 10</span>
        </div>

        <div class="w-full bg-gray-200 rounded-full h-3 mt-2 overflow-hidden">
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 h-3 rounded-full" style="width: 80%; transition: width 0.3s;"></div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <div class="lg:col-span-2">
            <div class="bg-white shadow-lg rounded-xl p-8">

                <h2 class="text-2xl font-bold mb-2">Upload Documents</h2>
                <p class="text-sm text-gray-500 mb-6">Ensure all uploaded documents are clear and valid.</p>

                <form id="step8Form" method="POST" action="{{ route('admin.guards.save.step', [$guard->id, 8]) }}" enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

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

                <!-- Certificates -->
                <div>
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


            </div>

            
            <!-- Fingerprint Capture -->
            <div class="mt-6 p-4 border rounded-2xl bg-gray-50">
                <div class="flex flex-col gap-3">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold">Fingerprint Capture</h3>
                            <p class="text-sm text-gray-500">Click scan, then place the guard's finger on the local scanner.</p>
                        </div>
                        <span id="fpServiceBadge"
                              class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-500 whitespace-nowrap">
                            <span class="w-2 h-2 rounded-full bg-gray-400"></span> Checking...
                        </span>
                    </div>

                    <button type="button" id="fpScanButton"
                            class="inline-flex items-center justify-center gap-2 rounded-lg bg-green-600 px-4 py-2.5 text-white hover:bg-green-700 disabled:opacity-50 disabled:cursor-not-allowed font-medium transition">
                        <span id="fpScanButtonText">Scan with fingerprint device</span>
                    </button>

                    <p id="fpStatus" class="text-sm text-gray-500">
                        @if($guard->fingerprint_template)
                            ✅ Fingerprint already enrolled for this guard.
                        @else
                            No fingerprint captured yet.
                        @endif
                    </p>

                    <!-- Hidden field that the JS fills with the captured Fmd (base64 XML) -->
                    <input type="hidden" name="fingerprint_template" id="fingerprintTemplateField"
                           value="{{ old('fingerprint_template', $guard->fingerprint_template ?? '') }}">

                    <div>
                        <label class="block text-sm font-medium mb-1">Upload fingerprint scan</label>
                        <input type="file" name="fingerprint_file" accept="image/*" class="border p-2 rounded-lg w-full">
                        <small class="text-gray-400">Optional fallback if the device bridge is unavailable.</small>
                    </div>

                    <details class="text-sm">
                        <summary class="cursor-pointer text-gray-500">Advanced: paste template manually</summary>
                        <textarea id="fingerprintTemplateManual" rows="3" class="border p-2 rounded-lg w-full mt-2"
                                  placeholder="Paste base64 Fmd XML if entering manually">{{ old('fingerprint_template', $guard->fingerprint_template ?? '') }}</textarea>
                        <small class="text-gray-400">Editing this also updates the hidden field used on save.</small>
                    </details>
                </div>
            </div>

                    <!-- Navigation -->
                    <div class="mt-8 pt-6 border-t-2 border-gray-100 flex justify-between gap-4">
                        <a href="{{ route('admin.guards.step', [$guard->id, 7]) }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-3 rounded-lg font-medium transition">← Previous</a>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-medium transition shadow-md">Save & Continue →</button>
                    </div>

        </form>

    </div>

        </div>

        <div>
            <div class="bg-white shadow-lg rounded-xl p-6 sticky top-6">
                <h3 class="text-lg font-bold mb-4 pb-3 border-b-2 border-blue-500">Document Tips</h3>
                <p class="text-sm text-gray-600">Upload high-resolution images and PDFs to ensure verification succeeds.</p>
            </div>
        </div>

    </div>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', async function () {
    const scanButton      = document.getElementById('fpScanButton');
    const scanButtonText  = document.getElementById('fpScanButtonText');
    const fpStatus        = document.getElementById('fpStatus');
    const fpServiceBadge  = document.getElementById('fpServiceBadge');
    const templateField   = document.getElementById('fingerprintTemplateField');
    const templateManual  = document.getElementById('fingerprintTemplateManual');
    const csrfToken       = document.querySelector('meta[name="csrf-token"]').content;

    const LOCAL_CAPTURE_URL = 'http://127.0.0.1:8765/capture';
    const LOCAL_STATUS_URL  = 'http://127.0.0.1:8765/health';

    // Keep the hidden field and the manual textarea in sync
    templateManual.addEventListener('input', () => {
        templateField.value = templateManual.value;
    });

    // ── Service status ───────────────────────────────────────────────────────
    async function checkServiceStatus() {
        try {
            const r = await fetch(LOCAL_STATUS_URL);
            const d = await r.json();

            const online = d.success !== false;

            fpServiceBadge.innerHTML = online
                ? `<span class="w-2 h-2 rounded-full bg-green-500"></span> Scanner service online`
                : `<span class="w-2 h-2 rounded-full bg-red-500"></span> Scanner service offline`;

            fpServiceBadge.className = fpServiceBadge.className.replace(
                'bg-gray-100 text-gray-500',
                online ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-700'
            );

            scanButton.disabled = !online;
        } catch (e) {
            fpServiceBadge.innerHTML =
                `<span class="w-2 h-2 rounded-full bg-red-500"></span> Service unreachable`;
            fpServiceBadge.className = fpServiceBadge.className.replace(
                'bg-gray-100 text-gray-500',
                'bg-red-50 text-red-700'
            );
            scanButton.disabled = true;
        }
    }
    await checkServiceStatus();

    // ── Scan button ──────────────────────────────────────────────────────────
    scanButton.addEventListener('click', async () => {
        scanButton.disabled = true;
        scanButtonText.textContent = 'Scanning...';
        fpStatus.textContent = '👉 Place finger on the scanner now...';

        try {
            scanButton.addEventListener('click', async () => {
    scanButton.disabled = true;
    scanButtonText.textContent = 'Scanning...';
    fpStatus.textContent = '👉 Place finger on the scanner now...';

    try {
        const response = await fetch(LOCAL_CAPTURE_URL, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: '{}'
                });

                const result = await response.json();

                if (!result.success) {
                    fpStatus.textContent =
                        '❌ ' + (result.message || 'Capture failed.');
                } else {
                    const fmd = result.fmd || result.template;

                    templateField.value  = fmd;
                    templateManual.value = fmd;

                    fpStatus.textContent =
                        '✅ Fingerprint captured successfully. Click "Save & Continue" to store it.';
                }
            } catch (err) {
                fpStatus.textContent =
                    '❌ Cannot reach local fingerprint service. Make sure FingerprintService.exe is running on this computer.';
            } finally {
                scanButton.disabled = false;
                scanButtonText.textContent = 'Scan with fingerprint device';
            }
        });
            const result = await response.json();

            if (!result.success) {
                fpStatus.textContent = '❌ ' + (result.message || 'Capture failed.');
            } else {
                templateField.value  = result.fmd;
                templateManual.value = result.fmd;
                fpStatus.textContent = '✅ Fingerprint captured successfully. Click "Save & Continue" to store it.';
            }
        } catch (err) {
            fpStatus.textContent = '❌ Error: ' + err.message;
        } finally {
            scanButton.disabled = false;
            scanButtonText.textContent = 'Scan with fingerprint device';
        }
    });
});
</script>
@endpush

@endsection
