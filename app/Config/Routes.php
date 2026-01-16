<?php

use CodeIgniter\Router\RouteCollection;
use Fluent\Auth\Facades\Auth;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('dashboard', 'Dashboard::index', ['filter' => 'auth']);

$routes->group('settings', function ($routes) {
    $routes->get('profile', 'Settings::edit', ['filter' => 'auth']);
    $routes->put('profile', 'Settings::update', ['filter' => 'auth']);
    $routes->delete('profile/delete', 'Settings::delete', ['filter' => 'auth']);

    $routes->get('password', 'Settings::password', ['filter' => 'auth']);
    $routes->put('password', 'Settings::updatePassword', ['filter' => 'auth']);

    $routes->get('two-factor', 'Settings::twoFactorAuth', ['filter' => 'auth']);

    $routes->get('appearance', 'Settings::appearance', ['filter' => 'auth']);
});

$routes->group('users', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'UserController::index');
    $routes->post('/', 'UserController::store');
    $routes->get('(:num)', 'UserController::show/$1');
    $routes->put('(:num)', 'UserController::update/$1');
    $routes->delete('(:num)', 'UserController::destroy/$1');
});

$routes->group('user', function($routes) {
    $routes->get('two-factor-qr-code', 'TwoFactor::showQRCode', ['filter' => 'auth']);
    $routes->post('two-factor-authentication', 'TwoFactor::enable', ['filter' => 'auth']);
    $routes->delete('two-factor-authentication', 'TwoFactor::disable', ['filter' => 'auth']);
    $routes->post('confirmed-two-factor-authentication', 'TwoFactor::confirm', ['filter' => 'auth']);
    $routes->get('two-factor-recovery-codes', 'TwoFactor::showRecoveryCodes', ['filter' => 'auth']);
    $routes->post('two-factor-recovery-codes', 'TwoFactor::regenerateRecoveryCodes', ['filter' => 'auth']);
    $routes->get('two-factor-secret-key', 'TwoFactor::showSecretKey', ['filter' => 'auth']);
});

$routes->get('two-factor-challenge', 'Auth\TwoFactorAuthenticatedSessionController::challenge');
$routes->post('two-factor-challenge', 'Auth\TwoFactorAuthenticatedSessionController::verify', ['filter' => 'throttle:60,5']);

Auth::routes();
