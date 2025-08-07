<?php

declare(strict_types=1);

namespace App\Application\Middleware;

//use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\MiddlewareInterface as Middleware;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;
use Slim\Psr7\Response;

class AdminMiddleware implements Middleware
{
    public function process(Request $request, RequestHandler $handler): Response
    {
    
        if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin') {
            // Optional: Pass session to route if needed
            $request = $request->withAttribute('session', $_SESSION);
            return $handler->handle($request);
        }

        $response = new Response();
        $response->getBody()->write(json_encode(['error' => 'Unauthorized']));
        return $response
            ->withHeader('Content-Type', 'application/json')
            ->withStatus(401);
    }
}
