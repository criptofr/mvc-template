<?php

declare(strict_types=1);

namespace app\controller;

use app\core\Controller;

class HomeController extends Controller
{
    protected $middlewares = [];

    protected $middlewareMethods = [
        'login' => [
            "CSRFMiddleware",
            "ThrottleMiddleware"
        ]
    ];

    public function contact(): void
    {
        $this->view('home/contact');
    }

    public function index(): void
    {
        $this->view('home/index');
    }

    public function login(): void
    {
        $this->view('home/login');
    }

    public function loginForm(): void
    {
        $this->view('home/loginForm');
    }
}
