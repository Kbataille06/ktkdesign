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

    public function getFeatured(int $limit = 3): array
    {
        $stmt = $this->db->prepare("SELECT * FROM projects WHERE is_published = 1 AND is_featured = 1 ORDER BY display_order ASC, created_at DESC LIMIT :limit");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // --- Admin Methods ---

    public function getAllAdmin(): array
    {
        $stmt = $this->db->query("SELECT * FROM projects ORDER BY display_order ASC, created_at DESC");
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM projects WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function create(array $data): bool
    {
        $sql = "INSERT INTO projects (title, slug, description, cover_image, category, client_name, display_order, is_published, is_featured) 
                VALUES (:title, :slug, :description, :cover_image, :category, :client_name, :display_order, :is_published, :is_featured)";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'title' => $data['title'],
            'slug' => $data['slug'],
            'description' => $data['description'],
            'cover_image' => $data['cover_image'],
            'category' => $data['category'],
            'client_name' => $data['client_name'],
            'display_order' => $data['display_order'],
            'is_published' => $data['is_published'],
            'is_featured' => $data['is_featured'] ?? 0
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE projects 
                SET title = :title, slug = :slug, description = :description, cover_image = :cover_image, 
                    category = :category, client_name = :client_name, display_order = :display_order, 
                    is_published = :is_published, is_featured = :is_featured
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id' => $id,
            'title' => $data['title'],
            'slug' => $data['slug'],
            'description' => $data['description'],
            'cover_image' => $data['cover_image'],
            'category' => $data['category'],
            'client_name' => $data['client_name'],
            'display_order' => $data['display_order'],
            'is_published' => $data['is_published'],
            'is_featured' => $data['is_featured'] ?? 0
        ]);
    }

    public function updateFeaturedStatus(int $id, int $status): bool
    {
        $stmt = $this->db->prepare("UPDATE projects SET is_featured = :status WHERE id = :id");
        return $stmt->execute(['status' => $status, 'id' => $id]);
    }

    public function updatePublishStatus(int $id, int $status): bool
    {
        $stmt = $this->db->prepare("UPDATE projects SET is_published = :status WHERE id = :id");
        return $stmt->execute(['status' => $status, 'id' => $id]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM projects WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
