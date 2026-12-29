<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;

class Home extends BaseController
{
    public function index(): ResponseInterface
    {
        return $this->response
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setHeader('X-Frame-Options', 'DENY')
            ->setHeader('Cache-Control', 'no-store')
            ->setJSON(['status' => 'ok', 'service' => 'CloudRevol CodeIgniter staging']);
    }
}
