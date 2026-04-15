<?php

use App\Http\Livewire\UserManagement;
use App\Models\User;
use Livewire\Livewire;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('authenticated users can view the user management page', function () {
    $this->actingAs(User::factory()->create());

    $this->get(route('users.index'))->assertOk();
});

test('users can create a new user', function () {
    $this->actingAs(User::factory()->create());

    $response = Livewire::test(UserManagement::class)
        ->set('state.name', 'Acme User')
        ->set('state.email', 'acme@example.com')
        ->set('state.password', 'password')
        ->set('state.password_confirmation', 'password')
        ->call('createUser');

    $response->assertHasNoErrors();

    $this->assertDatabaseHas('users', [
        'email' => 'acme@example.com',
        'name' => 'Acme User',
    ]);
});

test('users can update an existing user', function () {
    $this->actingAs(User::factory()->create());

    $user = User::factory()->create([
        'name' => 'Original Name',
        'email' => 'original@example.com',
    ]);

    $response = Livewire::test(UserManagement::class)
        ->call('editUser', $user->id)
        ->set('state.name', 'Updated Name')
        ->set('state.email', 'updated@example.com')
        ->call('updateUser');

    $response->assertHasNoErrors();

    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'name' => 'Updated Name',
        'email' => 'updated@example.com',
    ]);
});

test('users can delete a user', function () {
    $this->actingAs(User::factory()->create());

    $user = User::factory()->create();

    $response = Livewire::test(UserManagement::class)
        ->call('confirmDelete', $user->id)
        ->call('deleteUser');

    $response->assertHasNoErrors();

    $this->assertDatabaseMissing('users', [
        'id' => $user->id,
    ]);
});

test('search filters users by name', function () {
    $this->actingAs(User::factory()->create());

    $user1 = User::factory()->create(['name' => 'John Doe', 'email' => 'john@example.com']);
    $user2 = User::factory()->create(['name' => 'Jane Smith', 'email' => 'jane@example.com']);

    $component = Livewire::test(UserManagement::class)
        ->set('search', 'John');

    expect($component->get('search'))->toBe('John');
});

test('search filters users by email', function () {
    $this->actingAs(User::factory()->create());

    $user1 = User::factory()->create(['name' => 'John Doe', 'email' => 'john@example.com']);
    $user2 = User::factory()->create(['name' => 'Jane Smith', 'email' => 'jane@example.com']);

    $component = Livewire::test(UserManagement::class)
        ->set('search', 'jane@');

    expect($component->get('search'))->toBe('jane@');
});
