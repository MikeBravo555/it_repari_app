<?php
// config/routes.php

// 1. Get the path portion of the request URI, e.g.
//    "/it_repair_app/public/customer/dashboard"
$fullPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// 2. Remove the BASE_URL prefix ("/it_repair_app/public") so we get
//    "/customer/dashboard"
$path = substr($fullPath, strlen(BASE_URL));

// 3. Trim leading/trailing slashes
$uri = trim($path, '/');

// 4. Dispatch based on $uri
switch ($uri) {
    case '':
    case 'login':
        AuthController::showLogin();
        break;

    case 'login/process':
        AuthController::login();
        break;

    case 'register':
        AuthController::showRegister();
        break;

    case 'register/process':
        AuthController::register();
        break;

    case 'customer/dashboard':
        CustomerController::dashboard();
        break;

    // (you can add more routes here…)

    default:
        header("HTTP/1.0 404 Not Found");
        echo "404 – Page not found";
        break;
}
