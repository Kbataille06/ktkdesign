<?php
namespace KTK\Models;

use KTK\Core\Database;
use PDO;

class Message
{
    /**
     * Récupère tous les messages, du plus récent au plus ancien.
     */
    public static function getAll(): array
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    /**
     * Enregistre un nouveau message depuis le front
     */
    public static function create(string $name, string $email, string $messageContent): bool
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare("INSERT INTO messages (name, email, message) VALUES (:name, :email, :message)");
        return $stmt->execute([
            'name' => $name,
            'email' => $email,
            'message' => $messageContent
        ]);
    }

    /**
     * Marque un message comme lu
     */
    public static function markAsRead(int $id): bool
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare("UPDATE messages SET is_read = 1 WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Supprime un message
     */
    public static function delete(int $id): bool
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare("DELETE FROM messages WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Compte le nombre de messages non lus (Notification Admin)
     */
    public static function countUnread(): int
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->query("SELECT COUNT(id) FROM messages WHERE is_read = 0");
        return (int)$stmt->fetchColumn();
    }
}
