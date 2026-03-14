<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../src/Core/Database.php';

try {
    $db = KTK\Core\Database::getInstance();

    // Créer la table si elle n'existe pas
    $db->exec("
        CREATE TABLE IF NOT EXISTS `users` (
          `id` int(11) NOT NULL AUTO_INCREMENT,
          `username` varchar(50) NOT NULL,
          `password_hash` varchar(255) NOT NULL,
          `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
          PRIMARY KEY (`id`),
          UNIQUE KEY `username` (`username`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");

    $stmt = $db->query("SELECT id FROM users WHERE username = 'ktkadmin'");
    $hash = password_hash('admin', PASSWORD_DEFAULT);

    if (!$stmt->fetch()) {
        $stmt = $db->prepare("INSERT INTO users (username, password_hash) VALUES ('ktkadmin', ?)");
        $stmt->execute([$hash]);
        echo "<h1 style='color:green; font-family:monospace;'>Succès ! L'utilisateur 'ktkadmin' a été créé avec le mot de passe 'admin'.</h1>";
    }
    else {
        $stmt = $db->prepare("UPDATE users SET password_hash = ? WHERE username = 'ktkadmin'");
        $stmt->execute([$hash]);
        echo "<h1 style='color:green; font-family:monospace;'>Succès ! Le mot de passe de 'ktkadmin' a bien été mis à jour pour être 'admin'.</h1>";
    }

    echo "<p style='font-family:monospace;'><a href='/admin/login'>Retourner au Login</a></p>";
}
catch (Exception $e) {
    echo "<h1 style='color:red; font-family:monospace;'>Erreur Base de données</h1><p>{$e->getMessage()}</p>";
}
