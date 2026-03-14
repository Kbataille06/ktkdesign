<?php
require __DIR__ . '/vendor/autoload.php';

// Si pas d'autoload pour Dotenv, on charge manuellement les variables d'environnement si nécessaire
// Sinon, PDO prendra les valeurs par défaut définies dans Database.php (root / root / localhost)

require __DIR__ . '/src/Core/Database.php';

try {
    $db = KTK\Core\Database::getInstance();

    // Vérifier si l'utilisateur existe
    $stmt = $db->query("SELECT id FROM users WHERE username = 'ktkadmin'");
    if (!$stmt->fetch()) {
        // Le créer s'il n'existe pas
        $hash = password_hash('admin', PASSWORD_DEFAULT);
        $stmt = $db->prepare("INSERT INTO users (username, password_hash) VALUES ('ktkadmin', ?)");
        $stmt->execute([$hash]);
        echo "Utilisateur 'ktkadmin' créé avec le mot de passe 'admin'.\n";
    }
    else {
        // Le mettre à jour s'il existe
        $hash = password_hash('admin', PASSWORD_DEFAULT);
        $stmt = $db->prepare("UPDATE users SET password_hash = ? WHERE username = 'ktkadmin'");
        $stmt->execute([$hash]);
        echo "Mot de passe de 'ktkadmin' réinitialisé à 'admin'.\n";
    }
}
catch (Exception $e) {
    echo "Erreur BDD : " . $e->getMessage() . "\n";
}
