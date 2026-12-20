<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Guard;

class FingerprintMatchService
{
    private string $baseUrl;
    private string $token;
    private int    $timeout;

    public function __construct()
    {
        $this->baseUrl = rtrim(config('biometrics.match_service_url', 'http://127.0.0.1:8765'), '/');
        $this->token   = config('biometrics.match_service_token', '');
        $this->timeout = (int) config('biometrics.match_service_timeout', 60);
    }

    // ─── Health check ────────────────────────────────────────────────────────

    public function isAvailable(): bool
    {
        try {
            $response = Http::timeout(3)->get("{$this->baseUrl}/health");
            return $response->successful();
        } catch (\Throwable $e) {
            return false;
        }
    }

    // ─── Raw 1:1 compare ─────────────────────────────────────────────────────

    /**
     * Compare two raw base64url fingerprint templates.
     *
     * @return array{ matched: bool, score: float, details: array }
     */
    public function rawMatch(string $probe, string $gallery): array
    {
        return $this->post('/match', [
            'probe'   => $probe,
            'gallery' => $gallery,
        ]);
    }

    // ─── 1:1 Verify — probe vs a specific guard ──────────────────────────────

    /**
     * Verify: does the captured fingerprint belong to the given guard?
     *
     * Pulls ALL stored templates for the guard and compares against each.
     * Returns the best score.
     *
     * @return array{ verified: bool, score: float, guard: Guard }
     */
    public function verify(string $probeTemplate, int $guardId): array
    {
        $guard = Guard::findOrFail($guardId);

        // Collect all templates for this guard
        $templates = $this->collectTemplates($guard);

        if (empty($templates)) {
            return [
                'verified' => false,
                'score'    => 0.0,
                'message'  => 'No fingerprint templates enrolled for this guard.',
                'guard'    => $guard,
            ];
        }

        $response = $this->post('/verify', [
            'probe'     => $probeTemplate,
            'templates' => $templates,
        ]);

        return array_merge($response, ['guard' => $guard]);
    }

    // ─── 1:N Identify — probe vs ALL guards ──────────────────────────────────

    /**
     * Identify: which guard does this fingerprint belong to?
     *
     * Optionally scope to a subset of guard IDs (e.g. deployed to a specific site).
     *
     * @param  int[]|null $scopeGuardIds  - restrict search to these IDs (null = all)
     * @return array{ identified: bool, score: float, guard: Guard|null }
     */
    public function identify(string $probeTemplate, ?array $scopeGuardIds = null): array
    {
        $query = Guard::whereNotNull('fingerprint_template');

        if ($scopeGuardIds !== null) {
            $query->whereIn('id', $scopeGuardIds);
        }

        $guards = $query->get(['id', 'first_name', 'last_name', 'fingerprint_template', 'fingerprint_image']);

        if ($guards->isEmpty()) {
            return [
                'identified' => false,
                'score'      => 0.0,
                'guard'      => null,
                'message'    => 'No enrolled guards found.',
            ];
        }

        // Build candidates payload
        $candidates = $guards->map(fn ($g) => [
            'guard_id'  => $g->id,
            'templates' => array_filter([$g->fingerprint_template]),
        ])->values()->toArray();

        $response = $this->post('/identify', [
            'probe'      => $probeTemplate,
            'candidates' => $candidates,
        ]);

        $guard = null;
        if (!empty($response['identified']) && !empty($response['guard_id'])) {
            $guard = $guards->firstWhere('id', $response['guard_id']);
        }

        return array_merge($response, ['guard' => $guard]);
    }

    // ─── Helpers ─────────────────────────────────────────────────────────────

    /**
     * Collect all usable fingerprint templates for a guard.
     * Currently a guard has one template, but this allows easy expansion
     * to a fingerprints table later.
     */
    private function collectTemplates(Guard $guard): array
    {
        $templates = [];

        if (!empty($guard->fingerprint_template)) {
            $templates[] = $guard->fingerprint_template;
        }

        // If you later add a `fingerprints` relationship (multiple fingers):
        // if ($guard->relationLoaded('fingerprints') || $guard->fingerprints()->exists()) {
        //     foreach ($guard->fingerprints as $fp) {
        //         if (!empty($fp->template)) $templates[] = $fp->template;
        //     }
        // }

        return array_values(array_filter($templates));
    }

    /**
     * POST to the match service with auth header.
     */
    private function post(string $endpoint, array $payload): array
    {
        try {
            $response = Http::timeout($this->timeout)
                ->withHeaders(['X-Service-Token' => $this->token])
                ->post("{$this->baseUrl}{$endpoint}", $payload);

            if ($response->failed()) {
                Log::error("FingerprintMatchService: {$endpoint} failed", [
                    'status' => $response->status(),
                    'body'   => $response->body(),
                ]);

                throw new \RuntimeException(
                    "Match service error ({$response->status()}): " . ($response->json('message') ?? $response->body())
                );
            }

            return $response->json();

        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            $isTimeout = str_contains(strtolower($e->getMessage()), 'timed out')
                      || str_contains(strtolower($e->getMessage()), 'timeout');

            Log::error("FingerprintMatchService: {$endpoint} connection issue", [
                'error'      => $e->getMessage(),
                'is_timeout' => $isTimeout,
                'timeout_s'  => $this->timeout,
            ]);

            if ($isTimeout) {
                throw new \RuntimeException(
                    "Match service timed out after {$this->timeout}s on {$endpoint}. "
                    . "The comparison may be taking too long (check Node console for slow minutiae counts). "
                    . "Try increasing FINGERPRINT_MATCH_SERVICE_TIMEOUT in .env."
                );
            }

            throw new \RuntimeException('Cannot reach the fingerprint match service. Ensure it is running on ' . $this->baseUrl);
        }
    }
}
