<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use Fluent\Auth\Filters\ThrottleFilter as BaseThrottleFilter;
use Fluent\Auth\Facades\RateLimiter;

class ThrottleFilter extends BaseThrottleFilter
{
    /**
     * {@inheritdoc}
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        if ($this->tooManyAttempts($request, $arguments)) {
            $seconds = RateLimiter::availableIn($this->throttleKey($request));

            if ($request->getHeaderLine('Accept') === 'application/json') {
                return $this->fail(lang('Auth.throttle', [$seconds]));
            }

            return redirect()->back()->with('error', lang('Auth.throttler', [$this->maxAttempt($arguments), $seconds]));
        }


        RateLimiter::hit($this->throttleKey($request), $this->decaySecond($arguments));
    }

    /**
     * Get the rate limiting throttle key for the request.
     *
     * @return string
     */
    public function throttleKey(RequestInterface $request)
    {
        if (auth()->user()) {
            return 'throttle_'.md5(sprintf('%s|%s', auth()->user()->email, $request->getIPAddress()));
        }

        return 'throttle_'.md5(sprintf('%s|%s', $request->getUri()->getHost(), $request->getIPAddress()));
    }
}
