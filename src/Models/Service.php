<?php

namespace KTK\Models;

use KTK\Core\Database;
use PDO;

class Service
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getAll(): array
    {
        $stmt = $this->db->prepare("SELECT * FROM services ORDER BY display_order ASC, created_at DESC");
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
