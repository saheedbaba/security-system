<?php

/**
 * ============================================================
 * UPDATED FingerprintVerificationController methods
 * ============================================================
 *
 * Key change: the browser no longer sends a 'template'/'fmd' in the request
 * body — the .NET agent captures the finger itself. So:
 *   - verify()   no longer validates/uses an incoming template
 *   - identify() no longer validates/uses an incoming template
 *   - capture()  is NEW — used by the enrollment page (step 8) to grab a
 *                fresh Fmd from the agent and hand it back to the browser
 *                so it can be saved into fingerprint_template on submit.
 */

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\FingerprintMatchService;
use App\Models\Guard;
use App\Models\FingerprintIdentificationRecord;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class FingerprintVerificationController extends Controller
{
    public function __construct(private FingerprintMatchService $matchService) {}

    // ─── Views (unchanged) ──────────────────────────────────────────────────

    public function verifyPage(int $guardId)
    {
        $guard = Guard::findOrFail($guardId);
        $hasTemplate = !empty($guard->fingerprint_template);

        return view('admin.guards.fingerprint_verify', compact('guard', 'hasTemplate'));
    }

    public function identifyPage()
    {
        $totalEnrolled = Guard::whereNotNull('fingerprint_template')->count();
        return view('admin.guards.fingerprint_identify', compact('totalEnrolled'));
    }

    // ─── NEW: capture for enrollment (step 8) ───────────────────────────────

    /**
     * POST /admin/fingerprint/capture
     * Triggers a capture on the .NET agent and returns the Fmd (base64 XML)
     * so the browser can stash it in the enrollment form before submitting.
     */
    public function capture(): JsonResponse
    {
        if (!$this->matchService->isAvailable()) {
            return response()->json([
                'success' => false,
                'message' => 'Fingerprint capture service is not running.',
            ], 503);
        }

        try {
            $result = $this->matchService->captureTemplate();

            return response()->json([
                'success' => $result['success'] ?? false,
                'message' => $result['message'] ?? null,
                'fmd'     => $result['fmd']
                        ?? $result['template']
                        ?? null,
            ]);
        } catch (\RuntimeException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    // ─── 1:1 Verify — capture happens on the agent, no body needed ─────────

    /**
     * POST /admin/fingerprint/verify/{guard}
     */
    public function verify(Request $request, int $guardId): JsonResponse
    {
        if (!$this->matchService->isAvailable()) {
            return response()->json([
                'success' => false,
                'message' => 'Fingerprint match service is not running.',
            ], 503);
        }

        try {
            $result = $this->matchService->verify($guardId);

            $guard = $result['guard'];

            if (!empty($result['verified'])) {
                FingerprintIdentificationRecord::create([
                    'guard_id'          => $guard->id,
                    'identified_guard_id' => $guard->id,
                    'method'            => 'verify',
                    'success'           => true,
                    'score'             => $result['score'] ?? null,
                    'threshold'         => $result['threshold'] ?? null,
                    'created_by'        => optional(auth()->user())->id,
                ]);
            }

            return response()->json([
                'success'   => true,
                'verified'  => $result['verified'] ?? false,
                'score'     => $result['score'] ?? null,
                'threshold' => $result['threshold'] ?? null,
                'message'   => ($result['verified'] ?? false)
                    ? "✅ Verified: {$guard->first_name} {$guard->last_name}"
                    : ($result['message'] ?? '❌ Fingerprint does not match this guard.'),
                'guard'     => ($result['verified'] ?? false) ? [
                    'id'    => $guard->id,
                    'name'  => $guard->first_name . ' ' . $guard->last_name,
                    'photo' => $guard->passport_photo
                                ? asset('storage/' . $guard->passport_photo)
                                : null,
                ] : null,
            ]);

        } catch (\RuntimeException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    // ─── 1:N Identify — capture happens on the agent ───────────────────────

    /**
     * POST /admin/fingerprint/identify
     * Body (optional): { scope_site: <id> }
     */
    public function identify(Request $request): JsonResponse
    {
        $request->validate([
            'scope_site' => 'nullable|integer|exists:client_sites,id',
        ]);

        if (!$this->matchService->isAvailable()) {
            return response()->json([
                'success' => false,
                'message' => 'Fingerprint match service is not running.',
            ], 503);
        }

        $scopeIds = null;
        if ($request->filled('scope_site')) {
            $scopeIds = Guard::whereHas('activeDeployment', function ($q) use ($request) {
                $q->where('client_site_id', $request->scope_site);
            })->pluck('id')->toArray();
        }

        try {
            $result = $this->matchService->identify($scopeIds);

            if (!empty($result['identified']) && !empty($result['guard'])) {
                $guard = $result['guard'];
                FingerprintIdentificationRecord::create([
                    'method'             => 'identify',
                    'identified_guard_id' => $guard->id,
                    'scope_site_id'      => $request->get('scope_site'),
                    'success'            => true,
                    'score'              => $result['score'] ?? null,
                    'threshold'          => $result['threshold'] ?? null,
                    'created_by'         => optional(auth()->user())->id,
                ]);

                return response()->json([
                    'success'    => true,
                    'identified' => true,
                    'score'      => $result['score'] ?? null,
                    'threshold'  => $result['threshold'] ?? null,
                    'message'    => "✅ Identified: {$guard->first_name} {$guard->last_name}",
                    'guard'      => [
                        'id'          => $guard->id,
                        'name'        => $guard->first_name . ' ' . $guard->last_name,
                        'photo'       => $guard->passport_photo
                                        ? asset('storage/' . $guard->passport_photo)
                                        : null,
                        'profile_url' => route('admin.guards.show', $guard->id),
                    ],
                ]);
            }

            return response()->json([
                'success'    => true,
                'identified' => false,
                'score'      => $result['score'] ?? null,
                'threshold'  => $result['threshold'] ?? null,
                'message'    => $result['message'] ?? '❌ No matching guard found in the system.',
            ]);

        } catch (\RuntimeException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function serviceStatus(): JsonResponse
    {
        return response()->json(['available' => $this->matchService->isAvailable()]);
    }

    public function records(Request $request)
    {
        $monthInput = $request->get('month');
        if ($monthInput && str_contains($monthInput, '-')) {
            [$year, $month] = explode('-', $monthInput) + [now()->year, now()->month];
            $year = (int) $year;
            $month = (int) $month;
        } else {
            $month = $request->get('month', now()->month);
            $year = $request->get('year', now()->year);
        }

        // $query = FingerprintIdentificationRecord::with([
        //     'scannedGuard',
        //     'identifiedGuard.resumedDeployment.site',
        //     'identifiedGuard.pendingDeployment.site',
        //     'identifiedGuard.abandonedDeployment.site',
        //     'identifiedGuard.activeCoverDuty.site',
        //     'createdBy',
        // ]);
        $query = FingerprintIdentificationRecord::with(['identifiedGuard', 'scannedGuard', 'createdBy', 'activeDeployment'])
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->orderByDesc('created_at');

        if ($request->filled('method')) {
            $query->where('method', $request->method);
        }

        if ($request->filled('guard_name')) {
            $filter = $request->guard_name;
            $query->whereHas('identifiedGuard', function ($q) use ($filter) {
                $q->where('first_name', 'like', "%{$filter}%")
                  ->orWhere('last_name', 'like', "%{$filter}%");
            });
        }

        $records = $query->paginate(25)->appends($request->query());
        //dd($records);
        return view('admin.guards.fingerprint_records', compact('records', 'month', 'year'));
    }

    public function downloadRecords(Request $request)
    {
        $monthInput = $request->get('month');
        if ($monthInput && str_contains($monthInput, '-')) {
            [$year, $month] = explode('-', $monthInput) + [now()->year, now()->month];
            $year = (int) $year;
            $month = (int) $month;
        } else {
            $month = $request->get('month', now()->month);
            $year = $request->get('year', now()->year);
        }

        $records = FingerprintIdentificationRecord::with(['identifiedGuard', 'scannedGuard', 'createdBy'])
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->where('success', true)
            ->orderByDesc('created_at')
            ->get();

        $monthName = now()->setDate($year, $month, 1)->format('F Y');
        $pdf = Pdf::loadView('admin.guards.fingerprint_records_pdf', compact('records', 'monthName'));

        return $pdf->download(sprintf('fingerprint_records_%s_%s.pdf', $year, str_pad($month, 2, '0', STR_PAD_LEFT)));
    }

    public function downloadRecordsCsv(Request $request)
    {
        $monthInput = $request->get('month');
        if ($monthInput && str_contains($monthInput, '-')) {
            [$year, $month] = explode('-', $monthInput) + [now()->year, now()->month];
            $year = (int) $year;
            $month = (int) $month;
        } else {
            $month = $request->get('month', now()->month);
            $year = $request->get('year', now()->year);
        }

        $records = FingerprintIdentificationRecord::with(['identifiedGuard', 'scannedGuard', 'createdBy'])
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->where('success', true)
            ->orderByDesc('created_at')
            ->get();

        $filename = sprintf('fingerprint_records_%s_%s.csv', $year, str_pad($month, 2, '0', STR_PAD_LEFT));
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $columns = ['Scanned At', 'Method', 'Guard', 'Identified Guard', 'Score', 'Threshold', 'Recorded By'];
        $callback = function () use ($records, $columns) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, $columns);
            foreach ($records as $record) {
                fputcsv($handle, [
                    $record->created_at->toDateTimeString(),
                    ucfirst($record->method),
                    optional($record->scannedGuard)->first_name ? $record->scannedGuard->first_name . ' ' . $record->scannedGuard->last_name : 'N/A',
                    optional($record->identifiedGuard)->first_name ? $record->identifiedGuard->first_name . ' ' . $record->identifiedGuard->last_name : 'N/A',
                    $record->score,
                    $record->threshold,
                    optional($record->createdBy)->name ?? 'System',
                ]);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function identifyTemplate(Request $request): JsonResponse
    {
        $request->validate([
            'fmd' => 'required|string',
        ]);

        try {
            $result = $this->matchService->identifyWithTemplate($request->fmd);

            return response()->json($result);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function candidates(): JsonResponse
    {
        $guards = Guard::whereNotNull('fingerprint_template')
            ->get(['id', 'first_name', 'last_name', 'photo', 'fingerprint_template']);

        return response()->json([
            'success' => true,
            'candidates' => $guards->map(fn ($g) => [
                'guard_id' => $g->id,
                'name' => trim($g->first_name.' '.$g->last_name),
                'photo' => $g->photo
                    ? asset('storage/'.$g->photo)
                    : null,
                'profile_url' => route('admin.guards.show', $g->id),
                'fmd' => $g->fingerprint_template,
            ]),
        ]);
    }

    public function storeIdentifyResult(Request $request): JsonResponse
    {
        \Log::info('storeIdentifyResult called', $request->all());

        try {

            $request->validate([
                'guard_id'   => 'required|integer|exists:guards,id',
                'score'      => 'nullable|numeric',
                'threshold'  => 'nullable|numeric',
                'scope_site' => 'nullable|integer',
            ]);

            $guard = Guard::findOrFail($request->guard_id);

            $record = FingerprintIdentificationRecord::create([
                'identified_guard_id' => $guard->id,
                'scope_site_id'       => $request->scope_site,
                'created_by'          => optional(auth()->user())->id,
                'method'              => 'identify',
                'success'             => true,
                'score'               => $request->score,
                'threshold'           => $request->threshold,
            ]);

            \Log::info('Identification record created', ['id' => $record->id]);

            return response()->json([
                'success'    => true,
                'identified' => true,
                'message'    => 'Record saved successfully',
                'guard'      => [
                    'id'   => $guard->id,
                    'name' => trim($guard->first_name . ' ' . $guard->last_name),
                ],
            ]);

        } catch (\Throwable $e) {

            \Log::error('storeIdentifyResult failed', [
                'message' => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}


/**
 * ============================================================
 * ADD THIS ROUTE — routes/web.php (inside the existing
 * admin.fingerprint. group, alongside verify/identify/service-status)
 * ============================================================
 */

/*
Route::post('/capture', [FingerprintVerificationController::class, 'capture'])
     ->name('capture');
*/
