<?php

namespace App\Controllers\Auth;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\RedirectResponse;
use Fluent\Auth\Contracts\PasswordBrokerInterface;
use Fluent\Auth\Facades\Passwords;

use function auth;

class EmailVerificationNotificationController extends BaseController
{
    /**
     * Send a new verification notification.
     *
     * @return RedirectResponse
     */
    public function create()
    {
        $user = auth()->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->to(session('intended') ?? config('Auth')->home);
        }

        $status = Passwords::sendVerifyLink([
            'email' => $user->email,
        ]);

        if ($status === PasswordBrokerInterface::VERIFY_LINK_SENT) {
            return redirect()->back()->with('status', lang($status));
        }

        return redirect()->back()->with('error', lang($status));
    }
}
