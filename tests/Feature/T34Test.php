<?php

use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

it('shares only the admin flag needed by the public user menu', function () {
    $admin = User::factory()->admin()->create();
    $this->actingAs($admin)->get('/')->assertInertia(fn (Assert $page) => $page
        ->where('auth.user.name', $admin->name)
        ->where('auth.user.is_admin', true)
        ->missing('auth.user.email')
        ->missing('auth.user.role')
        ->missing('auth.user.is_active')
    );

    $user = User::factory()->create();
    $this->actingAs($user)->get('/')->assertInertia(fn (Assert $page) => $page
        ->where('auth.user.is_admin', false)
        ->missing('auth.user.email')
        ->missing('auth.user.role')
    );

    auth()->logout();
    $this->get('/')->assertInertia(fn (Assert $page) => $page->where('auth.user', null));
});

it('protects the admin panel from guests and normal users', function () {
    $this->get('/admin')->assertRedirect(route('login'));
    $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
});
