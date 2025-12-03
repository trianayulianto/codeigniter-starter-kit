<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Fluent\Auth\Contracts\VerifyEmailInterface;
use Fluent\Auth\Filters\EmailVerifiedFilter as BaseEmailVerifiedFilter;

class EmailVerifiedFilter extends BaseEmailVerifiedFilter
{
    /**
     * {@inheritdoc}
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        $user = auth()->user();

        if (
            ! $user ||
            ($user instanceof VerifyEmailInterface &&
            ! $user->hasVerifiedEmail())
        ) {
            if ($request->getHeaderLine('Accept') === 'application/json') {
                return $this->fail('Your email address is not verified', ResponseInterface::HTTP_FORBIDDEN);
            }

            session()->set('intended', current_url());

            return redirect()->route('verification.notice');
        }
    }
}
