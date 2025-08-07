<?php

declare(strict_types=1);

namespace App\Controller;



use App\Repository\UserRepository;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class AuthController
{
    private UserRepository $users;

    public function __construct(UserRepository $users)
    {
        $this->users = $users;
    }


    public function register(Request $request, Response $response, array $args = []): Response
    {
        $data = $request->getParsedBody();

        $userExists = $this->users->findByEmail($data['email']);
        if ($userExists) {
            $response->getBody()->write(json_encode(['error' => 'Email already exists']));
            return $response->withStatus(400)->withHeader('Content-Type', 'application/json');
        }

        $secret = bin2hex(random_bytes(32));
        $user = $this->users->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => password_hash($data['password'], PASSWORD_BCRYPT),
            'role' => $data['role'] ?? 'editor',
            'jwt_secret' => $secret
        ]);

        return $response->withStatus(302)->withHeader('Location', '/guides');
    }

    public function login(Request $request, Response $response, array $args = []): Response
    {
        $data = $request->getParsedBody();
        $user = $this->users->findByEmail($data['email']);

        if (!$user || !password_verify($data['password'], $user->password)) {
            $response->getBody()->write(json_encode(['error' => 'Invalid credentials']));
            return $response->withStatus(401)->withHeader('Content-Type', 'application/json');
        }

        $payload = [
            'sub' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'iat' => time(),
            'exp' => time() + 3600
        ];

        $token = JWT::encode($payload, $user->jwt_secret, 'HS256');
        
        $_SESSION['token'] = $token;
        $_SESSION['user'] = [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role
        ];
        //  var_dump($_SESSION); exit;

        return $response->withStatus(302)->withHeader('Location', '/guides');
    }
    public function logout(Request $request, Response $response, array $args = []): Response
    {
        unset($_SESSION['token']);
        unset($_SESSION['user']);
        return $response->withStatus(302)->withHeader('Location', '/login');
    }
}
