<?php

namespace App\Filters;

use App\Libraries\Identity;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class Access implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $identity = Identity::current();
        if (! $identity) {
            session()->remove(['user_id', 'version']);

            return redirect()->to('login');
        }
        if (isset($arguments[0]) && ! $identity->can($arguments[0])) {
            return service('response')->setStatusCode(403)->setBody('Access denied. Contact your superadmin.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        $response->noCache();
    }
}
