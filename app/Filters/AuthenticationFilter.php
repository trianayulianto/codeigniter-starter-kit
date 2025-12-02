<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Fluent\Auth\Exceptions\AuthenticationException;
use Fluent\Auth\Filters\AuthenticationFilter as FiltersAuthenticationFilter;

class AuthenticationFilter extends FiltersAuthenticationFilter
{
    /**
     * Handle an unauthenticated user.
     *
     * @param  RequestInterface  $request
     * @param  array  $guards
     * @return void
     *
     * @throws AuthenticationException
     */
    protected function unauthenticated($request, $guards)
    {
        if ($request->getHeaderLine('Accept') === 'application/json') {
            return $this->fail('Unauthenticated.', ResponseInterface::HTTP_UNAUTHORIZED);
        }

        return redirect()->to('/login');
    }
}
