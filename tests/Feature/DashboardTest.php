<?php

use App\Models\User;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;

test('guests are redirected to the login page', function () {
    $response = $this->get('/dashboard');

    $response->assertRedirect(route('login'));
});

test('authenticated users can visit the dashboard', function () {
    $permission = Permission::query()->firstOrCreate(
        ['name' => 'access_dashboard', 'guard_name' => 'web'],
        ['id' => (string) Str::ulid()]
    );

    $user = User::factory()->create();
    $user->givePermissionTo($permission);

    $response = $this->actingAs($user)->get('/dashboard');

    $response->assertStatus(200);
});
