<?php

namespace App\Controller;

use App\Service\GoApiKreditService;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Helper\JsonResponse;

class KreditController
{
    public function berechnen(Request $request, Response $response, array $args = []): Response
    {
        $token = $_SESSION['token'] ?? null;
        if (!$token) {
            $response->getBody()->write("Kein Token – bitte einloggen");
            return $response->withStatus(401);
        }

        $data = $request->getParsedBody();
        $bank = $data['bank'] ?? '';
        $amount = floatval($data['amount'] ?? 0);
        $months = intval($data['months'] ?? 0);

        if ($amount <= 0 || $months <= 0) {
            $response->getBody()->write("Ungültige Eingaben");
            return $response->withStatus(400);
        }
        // Call the GoApiKreditrechner service to get the credit calculation
        $goApi = new GoApiKreditService('http://localhost:8080');
        $result = $goApi->sendCreditRequest([
            'bank' => $bank,
            'amount' => $amount,
            'months' => $months
        ], $token);
        return JsonResponse::build($response, $result);
    }
}
// this controller handles the credit calculation
// it checks if the user is logged in, validates input, and calls the GoApiKreditService
// it returns the result as a JSON response
// the GoApiKreditService is responsible for making the API request to the credit service