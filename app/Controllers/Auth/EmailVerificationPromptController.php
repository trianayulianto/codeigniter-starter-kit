<?php

namespace App\Controllers\Auth;

use App\Controllers\BaseController;
use Inertia\Inertia;

use function auth;

class EmailVerificationPromptController extends BaseController
{
    /**
     * Display the email verification prompt.
     *
     * @return mixed
     */
    public function new()
    {
        return auth()->user()->hasVerifiedEmail()
            ? redirect()->to(session('intended') ?? config('Auth')->home)
            : Inertia::render('auth/verify-email', ['status' => session('status')]);
    }
}
