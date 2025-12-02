<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class HandleAppearance implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        //
    }

    /**
     * @param  \CodeIgniter\HTTP\IncomingRequest  $request
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        service('renderer')->setVar('appearance', $request->getCookie('appearance') ?? 'system');
    }
}
