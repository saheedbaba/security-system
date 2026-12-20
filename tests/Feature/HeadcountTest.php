<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class HeadcountTest extends TestCase
{
    use RefreshDatabase;

    public function test_headcount_page_requires_auth()
    {
        $response = $this->get(route('admin.guards.headcount'));
        $response->assertRedirect('/login');
    }

    public function test_headcount_page_for_authenticated_admin()
    {
        $user = User::factory()->create();
        $user->assignRole('super_admin');

        $response = $this->actingAs($user)->get(route('admin.guards.headcount'));
        $response->assertStatus(200);
        $response->assertSee('Guard Biometric Headcount');
    }
}
