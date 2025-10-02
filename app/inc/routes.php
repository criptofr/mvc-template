<?php

return [
    ['method' => "GET", 'path' => "/", 'controller' => "Home", 'action' => "index"],
    ['method' => "GET", 'path' => "/home", 'controller' => "Home", 'action' => "index"],
    ['method' => "GET", 'path' => "/home/index", 'controller' => "Home", 'action' => "index"],

    ['method' => "GET", 'path' => "/home/contact", 'controller' => "Home", 'action' => "contact"],

    ['method' => "GET", 'path' => "/home/login", 'controller' => "Home", 'action' => "loginForm"],
    ['method' => "POST", 'path' => "/home/login", 'controller' => "Home", 'action' => "login"],

    ['method' => "GET", 'path' => "/user/dashboard", 'controller' => "User", 'action' => "dashboard"],
];
