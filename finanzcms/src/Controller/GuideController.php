<?php
 declare(strict_types=1);
namespace App\Controller;



use App\Models\Guide;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Views\PhpRenderer;


class GuideController
{
    /**
     * @var PhpRenderer
     */
    public function __construct(private PhpRenderer $view) {}
    public function index(Request $request, Response $response, array $args = []): Response
    {
        $guides = Guide::all();
        return $this->view->render($response, 'guides-list.phtml', ['guides' => $guides]);
    }
    public function show(Request $request, Response $response, array $args = []): Response
    {
        // Logic to fetch a specific guide by slug
        $slug = $args['slug'] ?? '';
        $guide = Guide::where('slug', $slug)->first();

        if (!$guide) {
            $response->getBody()->write("Guide not found");
            return $response->withStatus(404);
        }

         return $this->view->render($response, 'guide-detail.phtml', ['guide' => $guide]);
    }

    public function create(Request $request, Response $response, array $args = []): Response
    {
        // Logic to create a new guide
        $data = $request->getParsedBody();
        $data['user_id'] = $_SESSION['user']['id'] ?? null; // Assuming user_id is set from the session or request
        // Assuming user_id is set from the session or request
        $guide = Guide::create($data);

        return $response
            ->withStatus(302)
            ->withHeader('Location', '/guides');
    }
    // Additional methods for creating, updating, and deleting guides can be added here
}
// this controller handles the guides
// it fetches all guides for the index and a specific guide by slug for the detail view