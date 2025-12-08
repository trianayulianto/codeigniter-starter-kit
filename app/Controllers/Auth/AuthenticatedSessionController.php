<?php

namespace App\Controllers\Auth;

use App\Controllers\BaseController;
use App\Entities\User;
use CodeIgniter\Http\RedirectResponse;
use CodeIgniter\View\RendererInterface;
use Fluent\Auth\Facades\Auth;
use Fluent\Auth\Facades\RateLimiter;
use Inertia\Inertia;

use function func_get_args;
use function is_array;
use function is_bool;
use function trim;

class AuthenticatedSessionController extends BaseController
{
    /**
     * Max attempt login throttle.
     *
     * @var int
     */
    const MAX_ATTEMPT = 5;

    /**
     * Decay in second if failed attempt.
     *
     * @var int
     */
    const DECAY_SECOND = 60;

    /**
     * Display the login view.
     *
     * @return RendererInterface
     */
    public function new()
    {
        return Inertia::render('auth/login', [
            'canResetPassword' => true,
            'canRegister' => true,
            'status' => session()->get('status'),
        ]);
    }

    /**
     * Handle an incoming authentication request.
     *
     * @return RedirectResponse
     */
    public function create()
    {
        // Populate request to object.
        $request = (object) $this->request->getJSON();

        // Credentials for attempt login.
        $credentials = ['email' => $request->email, 'password' => $request->password];

        // Credential if remember.
        $remember = $this->filled('remember');

        // Rate limiter how many can be attempt.
        if (RateLimiter::tooManyAttempts($this->throttleKey(), static::MAX_ATTEMPT)) {
            $seconds = RateLimiter::availableIn($this->throttleKey());

            $this->validator->setError('email', lang('Auth.throttle', [$seconds]));

            return redirect()->back();
        }

        // Validate this credentials request.
        if (! $this->validate(['email' => 'required|valid_email', 'password' => 'required'])) {
            return redirect()->back()->withInput();
        }

        $provider = Auth::getProvider();

        /** @var User $user */
        $user = tap($provider->findByCredentials($credentials), function (User|null $user) use ($provider, $credentials) {
            if (! $user || ! $provider->validateCredentials($user, $credentials)) {
                // Save throttle state.
                RateLimiter::hit($this->throttleKey(), static::DECAY_SECOND);

                $this->validator->setError('email', lang('Auth.failed'));

                return redirect()->back()->withInput();
            }

            // Clear the throttle key
            RateLimiter::clear($this->throttleKey());

            return $user;
        });

        if (config('Auth')->twoFactor && $user->hasEnabledTwoFactorAuthentication()) {
            session()->set([
                'login.id' => $user->id,
                'login.remember' => $remember,
            ]);

            return redirect()->to('/two-factor-challenge');
        }

        // Login with user
        Auth::login($user, $remember);

        // Finnaly we're success login.
        return redirect(config('Auth')->home);
    }

    /**
     * Destroy an authenticated session.
     *
     * @return RedirectResponse
     */
    public function delete()
    {
        Auth::logout();

        return redirect('/');
    }

    /**
     * Determine if the request contains a non-empty value for an input item.
     *
     * @param  string|array  $key
     * @return bool
     */
    protected function filled($key)
    {
        $keys = is_array($key) ? $key : func_get_args();

        foreach ($keys as $value) {
            if ($this->isEmptyString($value)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Determine if the given input key is an empty string for "has".
     *
     * @param  string  $key
     * @return bool
     */
    protected function isEmptyString($key)
    {
        $value = $this->request->getVar($key);

        return ! is_bool($value) && ! is_array($value) && trim((string) $value) === '';
    }

    /**
     * Get the rate limiting throttle key for the request.
     *
     * @param  object  $request
     * @return string
     */
    public function throttleKey()
    {
        return md5("{$this->request->getVar('email')}|{$this->request->getIPAddress()}");
    }
}
