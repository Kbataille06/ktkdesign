<?php

namespace KTK\Core;

use Twig\Environment;
use Twig\Loader\FilesystemLoader;
use PDO;

abstract class Controller
{
    protected Environment $twig;
    protected ?PDO $db;

    public function __construct()
    {
        // Initialisation de Twig
        $loader = new FilesystemLoader(__DIR__ . '/../../templates');

        // Options Twig (activer le cache en production)
        $twigOptions = [
            'cache' => false, // __DIR__ . '/../../cache/twig'
            'debug' => ($_ENV['APP_ENV'] ?? 'production') === 'local'
        ];

        $this->twig = new Environment($loader, $twigOptions);

        // Ajout de variables globales pour tous les templates
        $this->twig->addGlobal('app_url', $_ENV['APP_URL'] ?? '');
        $this->twig->addGlobal('session_user', $_SESSION['user'] ?? null);

        // Connexion BDD partagée
        $this->db = Database::getInstance();
    }

    /**
     * Rendu raccourci d'un template
     */
    protected function render(string $template, array $data = []): void
    {
        try {
            echo $this->twig->render($template, $data);
        }
        catch (\Exception $e) {
            echo "Erreur Twig : " . $e->getMessage();
        }
    }

    /**
     * Redirection HTTP
     */
    protected function redirect(string $url): void
    {
        header("Location: $url");
        exit;
    }
}
