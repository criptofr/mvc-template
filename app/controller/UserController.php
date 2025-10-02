<?php

declare(strict_types=1);

namespace app\controller;

use app\core\Controller;

class UserController extends Controller
{
    protected $middlewares = [
        "AuthMiddleware"
    ];

    protected $middlewareMethods = [];

    public function dashboard(): void
    {
        $this->view('user/dashboard');
    }
}
