
<?php

use App\Models\Permission;
use App\Models\User;

test('guests are redirected to the login page', function () {
    $response = $this->get('/dashboard');

    $response->assertRedirect('/dashboard/login');
});

test('authenticated users can visit the dashboard', function () {
    $permission = Permission::query()->firstOrCreate([
        'name' => 'access_dashboard',
        'guard_name' => 'web',
    ]);

    $user = User::factory()->create();
    $user->givePermissionTo($permission);

    $response = $this->actingAs($user)->get('/dashboard');

    $response->assertStatus(200);
});
