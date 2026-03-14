<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../src/Core/Database.php';

try {
    $db = KTK\Core\Database::getInstance();

    // Vérifier si la colonne is_featured existe déjà
    $stmt = $db->query("SHOW COLUMNS FROM `projects` LIKE 'is_featured'");
    if (!$stmt->fetch()) {
        $db->exec("ALTER TABLE `projects` ADD COLUMN `is_featured` TINYINT(1) DEFAULT 0 AFTER `is_published`");
        echo "<h1 style='color:green; font-family:monospace;'>Succès ! La colonne 'is_featured' a été ajoutée à la table 'projects'.</h1>";
    }
    else {
        echo "<h1 style='color:blue; font-family:monospace;'>Info : La colonne 'is_featured' existe déjà dans la table 'projects'.</h1>";
    }

    // Créer le dossier d'uploads si inexistant
    $uploadDir = __DIR__ . '/uploads/projects';
    if (!is_dir($uploadDir)) {
        if (mkdir($uploadDir, 0755, true)) {
            echo "<h1 style='color:green; font-family:monospace;'>Succès ! Dossier d'upload créé : public/uploads/projects/</h1>";
        }
        else {
            echo "<h1 style='color:red; font-family:monospace;'>Erreur : Impossible de créer le dossier d'upload : /public/uploads/projects/</h1>";
        }
    }
    else {
        echo "<h1 style='color:blue; font-family:monospace;'>Info : Le dossier d'upload existe déjà.</h1>";
    }

    echo "<p style='font-family:monospace;'><a href='/admin/portfolio'>Aller à l'Admin Portfolio</a></p>";
}
catch (Exception $e) {
    echo "<h1 style='color:red; font-family:monospace;'>Erreur Base de données</h1><p>{$e->getMessage()}</p>";
}
