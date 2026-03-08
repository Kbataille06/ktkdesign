<?php

namespace KTK\Models;

use KTK\Core\Database;
use PDO;

class Project
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getAllPublished(): array
    {
        $stmt = $this->db->prepare("SELECT * FROM projects WHERE is_published = 1 ORDER BY display_order ASC, created_at DESC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getBySlug(string $slug): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM projects WHERE slug = :slug AND is_published = 1 LIMIT 1");
        $stmt->execute(['slug' => $slug]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function getCategories(): array
    {
        $stmt = $this->db->prepare("SELECT DISTINCT category FROM projects WHERE category IS NOT NULL AND is_published = 1");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}
