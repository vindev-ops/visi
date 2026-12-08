<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('successful login flashes a status alert displayed on the dashboard', function () {
    $user = User::factory()->create([
        'name' => 'Budi Santoso',
        'email' => 'budi@example.com',
        'password' => 'secret-password',
        'is_active' => true,
    ]);

    $response = $this->post(route('login.store'), [
        'email' => 'budi@example.com',
        'password' => 'secret-password',
    ]);

    $expectedMessage = 'Anda berhasil masuk. Selamat datang, Budi Santoso.';

    $response
        ->assertRedirect(route('dashboard'))
        ->assertSessionHas('status', $expectedMessage);

    $this->assertAuthenticatedAs($user);

    $this->get(route('dashboard'))
        ->assertOk()
        ->assertSee('id="flash-alert"', false)
        ->assertSee('Berhasil')
        ->assertSee($expectedMessage);
});

test('failed login shows validation error alert on login page', function () {
    User::factory()->create([
        'email' => 'budi@example.com',
        'password' => 'secret-password',
        'is_active' => true,
    ]);

    $response = $this->from(route('login'))->post(route('login.store'), [
        'email' => 'budi@example.com',
        'password' => 'wrong-password',
    ]);

    $response
        ->assertRedirect(route('login'))
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});
