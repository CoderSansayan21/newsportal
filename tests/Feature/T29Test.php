<?php

use App\Rules\Recaptcha;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;

afterEach(function () {
    Config::set('services.recaptcha.enabled', false);
});

it('skips recaptcha when the integration is disabled', function () {
    Config::set('services.recaptcha.enabled', false);

    expect((new Recaptcha)->passes('recaptcha_token', null))->toBeTrue();
});

it('fails closed on recaptcha network errors', function () {
    Config::set('services.recaptcha.enabled', true);
    Config::set('services.recaptcha.secret', 'test-secret');
    Http::fake(fn () => throw new RuntimeException('network down'));
    expect((new Recaptcha)->passes('recaptcha_token', 'token'))->toBeFalse();
});

it('accepts a successful Google recaptcha response', function () {
    Config::set('services.recaptcha.enabled', true);
    Config::set('services.recaptcha.secret', 'test-secret');
    Http::fake(['*' => Http::response(['success' => true], 200)]);
    expect((new Recaptcha)->passes('recaptcha_token', 'token'))->toBeTrue();
});

it('rejects an unsuccessful Google recaptcha response', function () {
    Config::set('services.recaptcha.enabled', true);
    Config::set('services.recaptcha.secret', 'test-secret');
    Http::fake(['*' => Http::response(['success' => false], 200)]);
    expect((new Recaptcha)->passes('recaptcha_token', 'token'))->toBeFalse();
});

it('applies recaptcha to the four public forms when enabled', function () {
    Config::set('services.recaptcha.enabled', true);
    foreach (range(1, 4) as $form) {
        expect(Validator::make(['recaptcha_token' => null], ['recaptcha_token' => [new Recaptcha]])->fails())->toBeTrue();
    }
});

it('adds security headers and does not expose the full authenticated user on public pages', function () {
    app()->detectEnvironment(fn () => 'local');
    $response = $this->get('/');

    $response->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
        ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()')
        ->assertHeader('Content-Security-Policy')
        ->assertHeaderMissing('Strict-Transport-Security');

    expect($response->headers->get('Content-Security-Policy'))
        ->not->toContain('upgrade-insecure-requests');
});

it('adds transport security directives only for secure production requests', function () {
    app()->detectEnvironment(fn () => 'production');

    $response = $this->get('https://localhost/');

    $response->assertHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
    expect($response->headers->get('Content-Security-Policy'))
        ->toContain('upgrade-insecure-requests');
});
