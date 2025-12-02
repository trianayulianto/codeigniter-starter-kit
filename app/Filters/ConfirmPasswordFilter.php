<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Fluent\Auth\Filters\ConfirmPasswordFilter as BaseConfirmPasswordFilter;

class ConfirmPasswordFilter extends BaseConfirmPasswordFilter
{
    /**
     * {@inheritdoc}
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        if ($this->shouldConfirmPassword()) {
            if ($request->getHeaderLine('Accept') === 'application/json') {
                return $this->fail('Password confirmation required.', ResponseInterface::HTTP_LOCKED);
            }

            session()->set('intended', current_url());

            return redirect()->route('password.confirm')->with('error', 'Password confirmation required.');
        }
    }
}
