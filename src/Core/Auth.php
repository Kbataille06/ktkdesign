<?php

namespace KTK\Core;

use PDO;

class Auth
{
    /**
     * Tente de connecter l'utilisateur
     */
    public static function login(string $username, string $password): bool
    {
        $db = Database::getInstance();

        $stmt = $db->prepare("SELECT id, username, password_hash FROM users WHERE username = :username LIMIT 1");
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            // Regénérer l'ID de session pour éviter la fixation
            session_regenerate_id(true);

            $_SESSION['user'] = [
                'id' => $user['id'],
                'username' => $user['username']
            ];
            return true;
        }

        return false;
    }

    /**
     * Vérifie si l'utilisateur est connecté
     */
    public static function check(): bool
    {
        return isset($_SESSION['user']) && !empty($_SESSION['user']['id']);
    }

    /**
     * Déconnecte l'utilisateur
     */
    public static function logout(): void
    {
        $_SESSION = [];
        session_destroy();
    }

    /**
     * Redirige vers la page de login si non connecté
     */
    public static function requireLogin(): void
    {
        if (!self::check()) {
            header("Location: /admin/login");
            exit;
        }
    }
}
