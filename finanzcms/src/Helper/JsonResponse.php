<?php
namespace App\Helper;

use Psr\Http\Message\ResponseInterface;

class JsonResponse
{
    public static function build(ResponseInterface $response, array $data, int $status = 200): ResponseInterface
    {
        $payload = json_encode($data, JSON_UNESCAPED_UNICODE);
        $response->getBody()->write($payload);

        return $response
            ->withHeader('Content-Type', 'application/json')
            ->withStatus($status);
    }
}
