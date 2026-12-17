<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Routeur minimal : associe une méthode HTTP et un chemin à une action de contrôleur.
 * « {id} » n'accepte que des chiffres, convertis en entier.
 */
final class Router
{
    private array $routes = [];

    public function get(string $chemin, callable $action): void
    {
        $this->ajouter('GET', $chemin, $action);
    }

    public function post(string $chemin, callable $action): void
    {
        $this->ajouter('POST', $chemin, $action);
    }

    private function ajouter(string $methode, string $chemin, callable $action): void
    {
        $motif = '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>\d+)', $chemin) . '$#';
        $this->routes[] = [$methode, $motif, $action];
    }

    public function traiter(string $methode, string $uri): void
    {
        $chemin = parse_url($uri, PHP_URL_PATH) ?: '/';
        $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
        if ($base !== '' && str_starts_with($chemin, $base)) {
            $chemin = substr($chemin, strlen($base));
        }
        $chemin = '/' . trim((string) $chemin, '/');
        if ($chemin === '/index.php') {
            $chemin = '/';
        }

        foreach ($this->routes as [$m, $motif, $action]) {
            if ($m === $methode && preg_match($motif, $chemin, $trouve)) {
                $params = array_map('intval', array_filter($trouve, 'is_string', ARRAY_FILTER_USE_KEY));
                $action(...array_values($params));
                return;
            }
        }

        http_response_code(404);
        View::afficher('erreur', ['titre' => 'Page introuvable', 'message' => 'Cette page n’existe pas.']);
    }
}
