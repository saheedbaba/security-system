<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Guard;

/**
 * Talks to the local .NET FingerprintMatchService (DPUruNet-backed).
 *
 * IMPORTANT: capture now happens INSIDE the .NET agent (it owns the reader),
 * not in the browser. The browser just triggers the call and shows the
 * "place your finger" prompt while waiting for the response.
 */
class FingerprintMatchService
{
    private string $baseUrl;
    private string $token;
    private int    $timeout;

    public function __construct()
    {
        $this->baseUrl = rtrim(config('biometrics.match_service_url', 'http://127.0.0.1:8765'), '/');
        $this->token   = config('biometrics.match_service_token', '');
        // Capture can take up to ~15s (waiting for a finger) + compare time.
        $this->timeout = (int) config('biometrics.match_service_timeout', 25);
    }

    public function isAvailable(): bool
    {
        try {
            return Http::timeout(3)->get("{$this->baseUrl}/health")->successful();
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * Trigger a capture on the .NET agent and return the Fmd (base64 XML).
     * Used during ENROLLMENT.
     */
    public function captureTemplate(): array
    {
        return $this->post('/capture', []);
    }

    /**
     * Trigger a capture, then verify against ALL templates stored for a guard.
     */
    public function verify(int $guardId): array
    {
        $guard = Guard::findOrFail($guardId);
        $templates = array_values(array_filter([$guard->fingerprint_template]));

        if (empty($templates)) {
            return [
                'success'  => true,
                'verified' => false,
                'message'  => 'No fingerprint templates enrolled for this guard.',
                'guard'    => $guard,
            ];
        }

        $response = $this->post('/verify', ['templates' => $templates]);

        return array_merge($response, ['guard' => $guard]);
    }

    /**
     * Trigger a capture, then identify against ALL enrolled guards (1:N).
     */
    public function identify(?array $scopeGuardIds = null): array
    {
        $query = Guard::whereNotNull('fingerprint_template');
        if ($scopeGuardIds !== null) {
            $query->whereIn('id', $scopeGuardIds);
        }

        $guards = $query->get(['id', 'first_name', 'last_name', 'fingerprint_template']);

        if ($guards->isEmpty()) {
            return ['success' => true, 'identified' => false, 'message' => 'No enrolled guards found.'];
        }

        $candidates = $guards->map(fn ($g) => [
            'guard_id' => $g->id,
            'fmd'      => $g->fingerprint_template,
        ])->values()->toArray();

        
        \Log::info('Identify candidates', [
            'count' => count($candidates),
            'first' => $candidates[0] ?? null,
        ]);

        $response = $this->post('/identify', ['candidates' => $candidates]);

        $guard = null;
        if (!empty($response['identified']) && !empty($response['guard_id'])) {
            $guard = $guards->firstWhere('id', $response['guard_id']);
        }

        return array_merge($response, ['guard' => $guard]);
    }

    private function post(string $endpoint, array $payload): array
    {
        try {
            $response = Http::timeout($this->timeout)
                ->withHeaders(['X-Service-Token' => $this->token])
                ->post("{$this->baseUrl}{$endpoint}", $payload);

            if ($response->failed()) {
                Log::error("FingerprintMatchService.NET: {$endpoint} failed", [
                    'status' => $response->status(),
                    'body'   => $response->body(),
                ]);
                throw new \RuntimeException(
                    $response->json('message') ?? "Match service error ({$response->status()})"
                );
            }

            return $response->json();

        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            $isTimeout = stripos($e->getMessage(), 'time') !== false;
            throw new \RuntimeException($isTimeout
                ? "No finger was placed in time, or the comparison took too long (timeout: {$this->timeout}s)."
                : "Cannot reach the fingerprint service. Ensure it is running on {$this->baseUrl}"
            );
        }
    }

    public function identifyWithTemplate(string $capturedFmd): array
    {
        $guards = Guard::whereNotNull('fingerprint_template')
            ->get(['id', 'first_name', 'last_name', 'fingerprint_template']);

        if ($guards->isEmpty()) {
            return [
                'success' => true,
                'identified' => false,
                'message' => 'No enrolled guards found.',
            ];
        }

        foreach ($guards as $guard) {

            $response = $this->post('/match', [
                'template1' => $capturedFmd,
                'template2' => $guard->fingerprint_template,
            ]);

            if (!empty($response['match'])) {
                return [
                    'success'    => true,
                    'identified' => true,
                    'guard_id'   => $guard->id,
                    'score'      => $response['score'] ?? null,
                    'message'    => 'Guard identified.',
                    'guard'      => [
                        'name' => trim($guard->first_name.' '.$guard->last_name),
                        'profile_url' => route('admin.guards.show', $guard->id),
                    ],
                ];
            }
        }

        return [
            'success'    => true,
            'identified' => false,
            'message'    => 'No matching guard found.',
        ];
    }
}
