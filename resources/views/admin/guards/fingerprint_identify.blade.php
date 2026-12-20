@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white shadow rounded-2xl p-6">

        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold">Fingerprint Identification</h1>
                <p class="text-sm text-gray-500 mt-1">
                    Scan an unknown fingerprint to identify the guard from all
                    <strong>{{ $totalEnrolled }}</strong> enrolled records.
                </p>
            </div>
            <a href="{{ route('admin.guards.index') }}"
               class="bg-gray-200 px-4 py-2 rounded-lg text-sm whitespace-nowrap">← Guards</a>
        </div>

        {{-- Service status --}}
        <div id="serviceStatusBadge"
             class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-medium mb-6
                    bg-gray-100 text-gray-500">
            <span class="w-2 h-2 rounded-full bg-gray-400"></span>
            Checking match service...
        </div>

        {{-- Optional: scope to a site --}}
        <div class="mb-6 p-4 rounded-xl border border-gray-200 bg-gray-50">
            <label class="block text-sm font-medium mb-1">
                Search scope <span class="text-gray-400 font-normal">(optional)</span>
            </label>
            <select id="scopeSite" class="border p-2 rounded-lg text-sm w-full max-w-xs">
                <option value="">All guards ({{ $totalEnrolled }} enrolled)</option>
                {{-- You can populate this with your ClientSite model --}}
                {{-- @foreach($sites as $site) --}}
                {{-- <option value="{{ $site->id }}">{{ $site->name }}</option> --}}
                {{-- @endforeach --}}
            </select>
            <p class="text-xs text-gray-400 mt-1">
                Narrowing the scope speeds up identification and reduces false positives.
            </p>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">

            {{-- Left: scanner --}}
            <div class="space-y-4">
                <div class="p-4 rounded-xl border border-gray-200 bg-gray-50 text-center">
                    <div id="scannerIcon" class="text-4xl mb-2">🖐️</div>
                    <p id="scannerStatus" class="text-sm text-gray-600">Initialising scanner...</p>
                </div>

                <button id="scanButton" type="button" disabled
                        class="w-full bg-blue-600 text-white px-4 py-3 rounded-xl
                               hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed
                               font-medium transition">
                    Scan fingerprint to identify
                </button>

                <div class="p-4 rounded-xl border border-gray-100 bg-gray-50 text-sm text-gray-500 space-y-1">
                    <p>Total enrolled guards: <strong class="text-gray-700">{{ $totalEnrolled }}</strong></p>
                    <p>Method: DPUruNet Fmd extraction + native minutiae matching</p>
                </div>
            </div>

            {{-- Right: result --}}
            <div class="space-y-4">
                <div id="resultCard"
                     class="hidden p-5 rounded-xl border-2 border-gray-200 text-center space-y-3">

                    <div id="resultIcon" class="text-5xl"></div>
                    <p id="resultMessage" class="font-semibold text-lg"></p>
                    <p id="resultScore" class="text-sm text-gray-500"></p>

                    {{-- Identified guard info --}}
                    <div id="guardInfo" class="hidden mt-4 p-4 rounded-xl bg-green-50 text-left space-y-3">
                        <div class="flex items-center gap-4">
                            <img id="guardPhoto"
                                 class="w-16 h-16 rounded-full object-cover border-2 border-green-300"
                                 src="" alt="" style="display:none">
                            <div>
                                <p id="guardName" class="font-bold text-green-800 text-lg"></p>
                                <p class="text-xs text-green-600">Identity confirmed ✓</p>
                            </div>
                        </div>
                        <a id="guardProfileLink" href="#"
                           class="inline-flex items-center text-sm text-blue-600 hover:underline font-medium">
                            View guard profile →
                        </a>
                    </div>
                </div>

                <div id="resultPlaceholder" class="p-5 rounded-xl border-2 border-dashed border-gray-200 text-center text-gray-400 text-sm">
                    Results will appear here after scanning.
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', async function () {

    const scanButton         = document.getElementById('scanButton');
    const scannerStatus      = document.getElementById('scannerStatus');
    const scannerIcon        = document.getElementById('scannerIcon');
    const resultCard         = document.getElementById('resultCard');
    const resultPlaceholder  = document.getElementById('resultPlaceholder');
    const resultIcon         = document.getElementById('resultIcon');
    const resultMessage      = document.getElementById('resultMessage');
    const resultScore        = document.getElementById('resultScore');
    const guardInfo          = document.getElementById('guardInfo');
    const guardName          = document.getElementById('guardName');
    const guardPhoto         = document.getElementById('guardPhoto');
    const guardProfileLink   = document.getElementById('guardProfileLink');
    const serviceStatusBadge = document.getElementById('serviceStatusBadge');
    const scopeSite          = document.getElementById('scopeSite');
    const csrfToken          = document.querySelector('meta[name="csrf-token"]').content;

    const LOCAL_CAPTURE_URL = 'http://127.0.0.1:8765/capture';
    const LOCAL_STATUS_URL  = 'http://127.0.0.1:8765/health';

    const CANDIDATES_URL =
        @json(route('admin.fingerprint.candidates'));
    
    const STORE_RESULT_URL =
    @json(route('admin.fingerprint.identify-result'));

    const LOCAL_IDENTIFY_URL =
        'http://127.0.0.1:8765/identify';


    // ── Service status ───────────────────────────────────────────────────────
    async function checkServiceStatus() {
        try {
            const r = await fetch(LOCAL_STATUS_URL);
            const d = await r.json();

            const online = d.success !== false;

            serviceStatusBadge.innerHTML = online
                ? `<span class="w-2 h-2 rounded-full bg-green-500"></span><span class="text-green-700">Scanner service online</span>`
                : `<span class="w-2 h-2 rounded-full bg-red-500"></span><span class="text-red-700">Scanner service offline</span>`;

            scannerStatus.textContent = online
                ? 'Ready. Click below to scan.'
                : 'Scanner service is not running.';

            scanButton.disabled = !online;

        } catch {
            serviceStatusBadge.innerHTML =
                `<span class="w-2 h-2 rounded-full bg-red-500"></span><span class="text-red-700">Service unreachable</span>`;

            scannerStatus.textContent =
                'Could not reach the scanner service.';

            scanButton.disabled = true;
        }
    }
    await checkServiceStatus();

    // ── Scan button ──────────────────────────────────────────────────────────
    scanButton.addEventListener('click', async () => {

        scanButton.disabled = true;
        scannerIcon.textContent = '⏳';
        scannerStatus.textContent =
            'Place unknown finger on scanner now...';

        showResult(null);

        try {

            // Step 1: get enrolled templates from Laravel
            const candidatesResponse = await fetch(CANDIDATES_URL);

            if (!candidatesResponse.ok) {
                throw new Error('Failed to load enrolled templates from server.');
            }

            const candidatesData = await candidatesResponse.json();

            if (!candidatesData.success) {
                throw new Error('Could not load enrolled templates.');
            }

            // Step 2: identify locally on this PC
            const identifyResponse = await fetch(LOCAL_IDENTIFY_URL, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    candidates: candidatesData.candidates
                })
            });

            if (!identifyResponse.ok) {
                throw new Error('Local fingerprint service returned an error.');
            }

            const localResult = await identifyResponse.json();

            // Step 3: if identified locally, save the record in Laravel
            if (localResult.identified) {

                const saveResponse = await fetch(STORE_RESULT_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        guard_id: localResult.guard_id,
                        score: localResult.score,
                        threshold: localResult.threshold ?? null,
                        scope_site: scopeSite?.value || null
                    })
                });

                if (!saveResponse.ok) {
                    const text = await saveResponse.text();
                    throw new Error('Failed to save identification record: ' + text);
                }

                const finalResult = await saveResponse.json();

                showResult(finalResult);

            } else {

                // No match found locally
                showResult({
                    success: true,
                    identified: false,
                    score: localResult.score ?? null,
                    threshold: localResult.threshold ?? null,
                    message: localResult.message || '❌ No matching guard found.'
                });
            }

        } catch (err) {

            console.error(err);

            showResult({
                success: false,
                message: err.message || 'Unexpected error occurred.'
            });

        } finally {

            scannerIcon.textContent = '🖐️';
            scanButton.disabled = false;
        }
    });

    // ── Result renderer ──────────────────────────────────────────────────────
    function showResult(result) {
        if (!result) {
            resultCard.classList.add('hidden');
            resultPlaceholder.classList.remove('hidden');
            return;
        }
        resultPlaceholder.classList.add('hidden');
        resultCard.classList.remove('hidden');

        if (!result.success) {
            resultIcon.textContent = '⚠️';
            resultMessage.textContent = result.message || 'Service error';
            resultScore.textContent = '';
            guardInfo.classList.add('hidden');
            scannerStatus.textContent = result.message || 'An error occurred.';
            return;
        }

        const confidence = result.threshold
            ? Math.max(0, Math.min(100, Math.round((1 - result.score / result.threshold) * 100)))
            : null;
        const scoreLabel = confidence !== null
            ? `Confidence: ${confidence}%  (score ${result.score} / threshold ${result.threshold})`
            : `Score: ${result.score}`;

        if (result.identified) {
            resultIcon.textContent = '✅';
            resultMessage.textContent = result.message || 'Guard identified.';
            resultScore.textContent = scoreLabel;
            scannerStatus.textContent = 'Identification successful.';

            guardInfo.classList.remove('hidden');
            guardName.textContent = result.guard?.name ?? 'Unknown';
            if (result.guard?.profile_url) guardProfileLink.href = result.guard.profile_url;

            if (result.guard?.photo) {
                guardPhoto.src = result.guard.photo;
                guardPhoto.style.display = 'block';
            } else {
                guardPhoto.style.display = 'none';
            }
        } else {
            resultIcon.textContent = '❌';
            resultMessage.textContent = result.message || 'No matching guard found.';
            resultScore.textContent = scoreLabel;
            guardInfo.classList.add('hidden');
            scannerStatus.textContent = 'No match found.';
        }
    }
});
</script>
@endpush
@endsection
