@extends('layouts.admin')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white shadow rounded-2xl p-6">

        {{-- Header --}}
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold">Fingerprint Verification</h1>
                <p class="text-sm text-gray-500 mt-1">
                    Confirm that the scanned fingerprint belongs to
                    <strong>{{ $guard->first_name }} {{ $guard->last_name }}</strong>.
                </p>
            </div>
            <a href="{{ route('admin.guards.show', $guard->id) }}"
               class="bg-gray-200 px-4 py-2 rounded-lg text-sm whitespace-nowrap">← Back to Guard</a>
        </div>

        @if(!$hasTemplate)
            <div class="p-4 rounded-xl bg-yellow-50 border border-yellow-200 text-yellow-800 text-sm mb-6">
                ⚠️ This guard has no enrolled fingerprint template. Please complete
                <a href="{{ route('admin.guards.step', [$guard->id, 8]) }}"
                   class="underline font-medium">fingerprint enrollment</a> first.
            </div>
        @endif

        {{-- Service status badge --}}
        <div id="serviceStatusBadge"
             class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-medium mb-6
                    bg-gray-100 text-gray-500">
            <span class="w-2 h-2 rounded-full bg-gray-400"></span>
            Checking match service...
        </div>

        <div class="grid gap-6 sm:grid-cols-2">

            {{-- Left: Scanner --}}
            <div class="space-y-4">
                <div class="p-4 rounded-xl border border-gray-200 bg-gray-50 text-center">
                    <div id="scannerIcon" class="text-4xl mb-2">🖐️</div>
                    <p id="scannerStatus" class="text-sm text-gray-600">Initialising...</p>
                </div>

                <button id="scanButton" type="button" disabled
                        class="w-full bg-blue-600 text-white px-4 py-3 rounded-xl
                               hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed
                               font-medium transition">
                    Scan finger to verify
                </button>

                <div class="p-4 rounded-xl border border-gray-100 bg-gray-50 text-sm text-gray-600 space-y-1">
                    <p><strong>Guard ID:</strong> #{{ $guard->id }}</p>
                    <p><strong>Name:</strong> {{ $guard->first_name }} {{ $guard->last_name }}</p>
                    <p><strong>Enrollment:</strong>
                        @if($hasTemplate)
                            <span class="text-green-600 font-medium">Enrolled</span>
                        @else
                            <span class="text-red-500 font-medium">Not enrolled</span>
                        @endif
                    </p>
                </div>
            </div>

            {{-- Right: Result --}}
            <div class="space-y-4">
                <div id="resultCard"
                     class="hidden p-5 rounded-xl border-2 border-gray-200 text-center space-y-3">

                    <div id="resultIcon" class="text-5xl"></div>
                    <p id="resultMessage" class="font-semibold text-lg"></p>
                    <p id="resultScore" class="text-sm text-gray-500"></p>

                    {{-- Guard info (shown on success) --}}
                    <div id="guardInfo" class="hidden mt-4 p-4 rounded-xl bg-green-50 text-left">
                        <div class="flex items-center gap-4">
                            <img id="guardPhoto"
                                 class="w-16 h-16 rounded-full object-cover border-2 border-green-300"
                                 src="" alt="Guard photo" style="display:none">
                            <div>
                                <p id="guardName" class="font-bold text-green-800"></p>
                                <p class="text-xs text-green-600">Verified ✓</p>
                            </div>
                        </div>
                    </div>
                </div>

                @unless($hasTemplate)
                <div class="p-5 rounded-xl border-2 border-dashed border-gray-200 text-center text-gray-400 text-sm">
                    Results will appear here once a fingerprint has been scanned.
                </div>
                @endunless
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
    const resultIcon         = document.getElementById('resultIcon');
    const resultMessage      = document.getElementById('resultMessage');
    const resultScore        = document.getElementById('resultScore');
    const guardInfo          = document.getElementById('guardInfo');
    const guardName          = document.getElementById('guardName');
    const guardPhoto         = document.getElementById('guardPhoto');
    const serviceStatusBadge = document.getElementById('serviceStatusBadge');
    const csrfToken          = document.querySelector('meta[name="csrf-token"]').content;

    const VERIFY_URL = @json(route('admin.fingerprint.verify', $guard->id));
    const STATUS_URL = @json(route('admin.fingerprint.service-status'));
    const hasTemplate = @json($hasTemplate);

    // ── Service status ───────────────────────────────────────────────────────
    async function checkServiceStatus() {
        try {
            const r = await fetch(STATUS_URL);
            const d = await r.json();
            if (d.available) {
                serviceStatusBadge.innerHTML = `<span class="w-2 h-2 rounded-full bg-green-500"></span><span class="text-green-700">Match service online</span>`;
                serviceStatusBadge.className = serviceStatusBadge.className.replace('bg-gray-100 text-gray-500', 'bg-green-50 text-green-700');
                scannerStatus.textContent = hasTemplate ? 'Ready. Click below to scan.' : 'Service online, but no enrollment found.';
                scanButton.disabled = !hasTemplate;
            } else {
                serviceStatusBadge.innerHTML = `<span class="w-2 h-2 rounded-full bg-red-500"></span><span class="text-red-700">Match service offline</span>`;
                scannerStatus.textContent = 'Scanner service is not running.';
                scanButton.disabled = true;
            }
        } catch {
            scannerStatus.textContent = 'Could not reach the scanner service.';
        }
    }
    await checkServiceStatus();

    // ── Scan button ──────────────────────────────────────────────────────────
    scanButton.addEventListener('click', async () => {
        scanButton.disabled = true;
        scannerIcon.textContent = '⏳';
        scannerStatus.textContent = 'Place finger on the scanner now...';
        showResult(null);

        try {
            const response = await fetch(VERIFY_URL, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            });
            const result = await response.json();
            showResult(result);
        } catch (err) {
            showResult({ success: false, message: 'Network error: ' + err.message });
        } finally {
            scannerIcon.textContent = '🖐️';
            scanButton.disabled = false;
        }
    });

    // ── Show result ──────────────────────────────────────────────────────────
    function showResult(result) {
        if (!result) { resultCard.classList.add('hidden'); return; }
        resultCard.classList.remove('hidden');

        if (!result.success) {
            resultIcon.textContent = '⚠️';
            resultMessage.textContent = result.message || 'Service error';
            resultScore.textContent = '';
            guardInfo.classList.add('hidden');
            scannerStatus.textContent = result.message || 'An error occurred.';
            return;
        }

        // Lower DPFJ score = better match. Show a friendly approximate confidence.
        const confidence = result.threshold
            ? Math.max(0, Math.min(100, Math.round((1 - result.score / result.threshold) * 100)))
            : null;

        if (result.verified) {
            resultIcon.textContent = '✅';
            resultMessage.textContent = result.message || 'Fingerprint verified.';
            resultScore.textContent = confidence !== null
                ? `Confidence: ${confidence}%  (score ${result.score} / threshold ${result.threshold})`
                : `Score: ${result.score}`;
            scannerStatus.textContent = 'Verification successful.';

            if (result.guard) {
                guardInfo.classList.remove('hidden');
                guardName.textContent = result.guard.name ?? `${result.guard.first_name ?? ''} ${result.guard.last_name ?? ''}`.trim();
                if (result.guard.photo) {
                    guardPhoto.src = result.guard.photo;
                    guardPhoto.style.display = 'block';
                }
            }
        } else {
            resultIcon.textContent = '❌';
            resultMessage.textContent = result.message || 'Fingerprint does not match.';
            resultScore.textContent = confidence !== null
                ? `Confidence: ${confidence}%  (score ${result.score} / threshold ${result.threshold})`
                : `Score: ${result.score}`;
            guardInfo.classList.add('hidden');
            scannerStatus.textContent = 'Verification failed. Try again.';
        }
    }
});
</script>
@endpush
@endsection
