<?php

namespace KTK\Models;

use KTK\Core\Database;
use PDO;

class About
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getInfo(): array
    {
        $stmt = $this->db->prepare("SELECT * FROM about WHERE id = 1 LIMIT 1");
        $stmt->execute();
        $result = $stmt->fetch();

        // Décoder le JSON des skills s'il existe
        if ($result && !empty($result['skills_json'])) {
            $result['skills'] = json_decode($result['skills_json'], true) ?: [];
        }
        else {
            $result['skills'] = [];
        }

        return $result ?: [
            'bio_short' => 'Graphiste Freelance basé à Dole.',
            'bio_long' => 'Aucune biographie disponible.',
            'skills' => []
        ];
    }
}
