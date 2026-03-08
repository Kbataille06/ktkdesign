<?php

namespace KTK\Core;

use AltoRouter;
use Exception;

class Router
{
    private AltoRouter $router;

    public function __construct()
    {
        $this->router = new AltoRouter();
        // Si installé dans un sous-dossier, AltoRouter a besoin de la basePath
        // Dans Laragon avec vhost, la basePath est vide, mais on la calcule au cas où
        $this->router->setBasePath($_SERVER['BASE_URI'] ?? '');
    }

    public function get(string $route, string $target, ?string $name = null): self
    {
        $this->router->map('GET', $route, $target, $name);
        return $this;
    }

    public function post(string $route, string $target, ?string $name = null): self
    {
        $this->router->map('POST', $route, $target, $name);
        return $this;
    }

    public function match (string $method, string $route, string $target, ?string $name = null): self
    {
        $this->router->map($method, $route, $target, $name);
        return $this;
    }

    public function run(): void
    {
        $match = $this->router->match();

        if (is_array($match)) {
            list($controllerName, $action) = explode('#', $match['target']);
            $controllerClass = "KTK\\Controllers\\" . $controllerName;

            if (class_exists($controllerClass)) {
                $controller = new $controllerClass();
                if (is_callable([$controller, $action])) {
                    call_user_func_array([$controller, $action], $match['params']);
                }
                else {
                    $this->sendNotFound("L'action {$action} est introuvable sur {$controllerClass}.");
                }
            }
            else {
                $this->sendNotFound("Le contrôleur {$controllerClass} est introuvable.");
            }
        }
        else {
            $this->sendNotFound("Page introuvable.");
        }
    }

    private function sendNotFound(string $message): void
    {
        header($_SERVER["SERVER_PROTOCOL"] . ' 404 Not Found');
        echo "<h1>Erreur 404</h1>";
        echo "<p>{$message}</p>";
    // TODO: Afficher une belle page 404 Twig plus tard
    }
}
