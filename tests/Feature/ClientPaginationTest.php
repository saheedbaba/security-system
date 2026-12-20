<?php

use App\Models\Client;
use App\Models\User;

test('clients index page shows pagination controls when more records exist', function () {
    $user = User::factory()->create();
    $user->assignRole('super_admin');

    foreach (range(1, 11) as $i) {
        Client::create([
            'name' => 'Client ' . $i,
            'email' => 'client' . $i . '@example.com',
            'phone' => '080000000' . $i,
            'state_id' => 1,
        ]);
    }

    $response = $this->actingAs($user)->get(route('admin.clients.index'));

    $response->assertStatus(200);
    $response->assertSee('Next');
});
