<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Guard;
use App\Models\User;
use App\Services\FingerprintMatchService;
use Illuminate\Foundation\Testing\RefreshDatabase;

class FingerprintRecordTest extends TestCase
{
    use RefreshDatabase;

    public function test_fingerprint_records_page_requires_auth()
    {
        $response = $this->get(route('admin.fingerprint.records.page'));
        $response->assertRedirect('/login');
    }

    public function test_fingerprint_records_page_for_authenticated_admin()
    {
        $user = User::factory()->create();
        $user->assignRole('super_admin');

        $response = $this->actingAs($user)->get(route('admin.fingerprint.records.page'));

        $response->assertStatus(200);
        $response->assertSee('Fingerprint Match Records');
    }

    public function test_successful_identify_creates_a_record()
    {
        $user = User::factory()->create();
        $user->assignRole('super_admin');

        $guard = Guard::factory()->create([
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'fingerprint_template' => 'dummy-template',
        ]);

        $service = \Mockery::mock(FingerprintMatchService::class);
        $service->shouldReceive('isAvailable')->once()->andReturn(true);
        $service->shouldReceive('identify')->once()->andReturn([
            'identified' => true,
            'score' => 1234,
            'threshold' => 2500,
            'guard' => $guard,
        ]);

        $this->app->instance(FingerprintMatchService::class, $service);

        $response = $this->actingAs($user)->post(route('admin.fingerprint.identify'));

        $response->assertStatus(200);
        $response->assertJson(['success' => true, 'identified' => true]);

        $this->assertDatabaseHas('fingerprint_identification_records', [
            'identified_guard_id' => $guard->id,
            'method' => 'identify',
            'success' => 1,
        ]);
    }
}
