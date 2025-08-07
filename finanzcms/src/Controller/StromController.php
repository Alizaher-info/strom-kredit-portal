<?php

namespace App\Controller;

 
use App\Helper\JsonResponse;
use App\Service\GoApiStromService;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class StromController
{
    public function berechnen(Request $request, Response $response, array $args = [] ): Response
    {
        
        $token = $_SESSION['token'] ?? null;
        if (!$token) {
            $response->getBody()->write("Kein Token – bitte einloggen");
            return $response->withStatus(401);
        }

        $data = $request->getParsedBody();
        $consumption = floatval($data['consumption']);
        $price = floatval($data['price']);

        if ($consumption <= 0 || $price <= 0) {
            $response->getBody()->write("Ungültige Eingaben");
            return $response->withStatus(400);
        }
        // Call the GoApiService to get the electricity calculation
        $goApi = new GoApiStromService('http://localhost:8080');
        $result = $goApi->sendElectricityRequest([
            'consumption' => $consumption,
            'price' => $price,
        ], $token);

        return JsonResponse::build($response, $result);
    }

}
// this controller handles the electricity calculation
// it checks if the user is logged in, validates input, and calls the GoApiService