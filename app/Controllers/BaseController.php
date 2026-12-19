<?php

namespace App\Controllers;

use App\Libraries\Identity;
use CodeIgniter\Controller;
use CodeIgniter\Database\BaseConnection;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 *
 * Extend this class in any new controllers:
 * ```
 *     class Home extends BaseController
 * ```
 *
 * For security, be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    protected BaseConnection $db;
    protected ?Identity $identity;

    protected function page(string $view, string $title, array $data = []): string
    {
        return view($view, ['identity' => $this->identity, 'title' => $title] + $data);
    }

    protected function field(string $key): string
    {
        $value = $this->request->getPost($key);
        return is_string($value) ? trim($value) : '';
    }

    protected function error(string $url, string $message)
    {
        return redirect()->to($url)->with('error', $message);
    }

    /**
     * @param CLIRequest|IncomingRequest $request
     *
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        helper(['form', 'ui']);
        $this->db = db_connect();
        $this->identity = Identity::current();
    }
}
