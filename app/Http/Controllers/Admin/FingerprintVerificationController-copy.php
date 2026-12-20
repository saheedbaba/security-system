<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\FingerprintMatchService;
use App\Models\Guard;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class FingerprintVerificationController extends Controller
{
    public function __construct(private FingerprintMatchService $matchService) {}

    // ─── Views ────────────────────────────────────────────────────────────────

    /**
     * Verification page: scan a guard's finger to confirm their identity (1:1)
     */
    public function verifyPage(int $guardId)
    {
        $guard = Guard::findOrFail($guardId);
        $hasTemplate = !empty($guard->fingerprint_template);

        return view('admin.guards.fingerprint_verify', compact('guard', 'hasTemplate'));
    }

    /**
     * Identification page: scan unknown finger and find who it belongs to (1:N)
     */
    public function identifyPage()
    {
        $totalEnrolled = Guard::whereNotNull('fingerprint_template')->count();
        return view('admin.guards.fingerprint_identify', compact('totalEnrolled'));
    }

    // ─── API endpoints ────────────────────────────────────────────────────────

    /**
     * POST /admin/fingerprint/verify/{guard}
     * 1:1 — does this scan match the given guard?
     */
    public function verify(Request $request, int $guardId): JsonResponse
    {
        $request->validate([
            'template' => 'required|string',
        ]);

        if (!$this->matchService->isAvailable()) {
            return response()->json([
                'success' => false,
                'message' => 'Fingerprint match service is not running. Start it with: node src/server.js',
            ], 503);
        }

        try {
            $result = $this->matchService->verify($request->input('template'), $guardId);

            return response()->json([
                'success'  => true,
                'verified' => $result['verified'],
                'score'    => $result['score'],
                'message'  => $result['verified']
                    ? "✅ Verified: {$result['guard']->first_name} {$result['guard']->last_name}"
                    : '❌ Fingerprint does not match this guard.',
                'guard'    => $result['verified'] ? [
                    'id'         => $result['guard']->id,
                    'name'       => $result['guard']->first_name . ' ' . $result['guard']->last_name,
                    'photo'      => $result['guard']->passport_photo
                                    ? asset('storage/' . $result['guard']->passport_photo)
                                    : null,
                ] : null,
            ]);

        } catch (\RuntimeException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * POST /admin/fingerprint/identify
     * 1:N — who does this fingerprint belong to?
     */
    public function identify(Request $request): JsonResponse
    {
        $request->validate([
            'template'   => 'required|string',
            'scope_site' => 'nullable|integer|exists:client_sites,id', // optional: narrow to a site
        ]);

        if (!$this->matchService->isAvailable()) {
            return response()->json([
                'success' => false,
                'message' => 'Fingerprint match service is not running.',
            ], 503);
        }

        // Optionally scope to guards deployed at a specific site
        $scopeIds = null;
        if ($request->filled('scope_site')) {
            $scopeIds = Guard::whereHas('activeDeployment', function ($q) use ($request) {
                $q->where('client_site_id', $request->scope_site);
            })->pluck('id')->toArray();
        }

        try {
            $result = $this->matchService->identify($request->input('template'), $scopeIds);

            if ($result['identified'] && $result['guard']) {
                $guard = $result['guard'];
                return response()->json([
                    'success'    => true,
                    'identified' => true,
                    'score'      => $result['score'],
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
                'score'      => $result['score'],
                'message'    => '❌ No matching guard found in the system.',
            ]);

        } catch (\RuntimeException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * GET /admin/fingerprint/service-status
     * Quick health check for the blade UI
     */
    public function serviceStatus(): JsonResponse
    {
        return response()->json([
            'available' => $this->matchService->isAvailable(),
        ]);
    }
}
