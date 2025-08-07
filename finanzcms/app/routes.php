<?php

declare(strict_types=1);

use Slim\App;
use App\Controller\AuthController;
use App\Controller\GuideController;
use App\Controller\StromController;
use App\Application\Middleware\AuthMiddleware;
use App\Application\Middleware\AdminMiddleware;
use App\Application\Middleware\SessionMiddleware;
use App\Controller\KreditController;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Interfaces\RouteCollectorProxyInterface as Group;


return function (App $app) {
    $app->options('/{routes:.*}', function (Request $request, Response $response) {
        // CORS Pre-Flight OPTIONS Request Handler
        return $response;
    });


    $app->get('/register', fn($req, $res) => $this->get('view')->render($res, 'register.phtml'));
    $app->post('/register', [AuthController::class, 'register']);

    $app->get('/login', fn($req, $res) => $this->get('view')->render($res, 'login.phtml'));
    $app->post('/login', [AuthController::class, 'login']);

    $app->post('/logout', [AuthController::class, 'logout'])->add(AuthMiddleware::class);;


    $app->get('/guides', [GuideController::class, 'index'])->add(AuthMiddleware::class);;



    $app->get('/guide/create', function ($request, $response, $args) {
        return $this->get('view')->render($response, 'guide-create.phtml');
    })->add(AdminMiddleware::class);
    $app->post('/guide/create', [GuideController::class, 'create'])->add(AdminMiddleware::class);

    $app->get('/guide/{slug}', [GuideController::class, 'show'])->add(AuthMiddleware::class);;

    $app->get('/stromrechner', fn($req, $res) => $this->get('view')->render($res, 'strom-form.phtml'))->add(AuthMiddleware::class);;
    $app->post('/strom-berechnen', [StromController::class, 'berechnen'])->add(AuthMiddleware::class);
 
    $app->get('/kreditrechner', fn($req, $res) => $this->get('view')->render($res, 'loan-form.phtml'))->add(AuthMiddleware::class);;
    $app->post('/kredit-berechnen', [KreditController::class, 'berechnen'])->add(AuthMiddleware::class);;
};
