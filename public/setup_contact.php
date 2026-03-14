<?php
require_once __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

$host = $_ENV['DB_HOST'];
$db = $_ENV['DB_NAME'];
$user = $_ENV['DB_USER'];
$pass = $_ENV['DB_PASS'];
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);

    // 1. Ajouter la colonne contact_email à la table about (si elle n'existe pas déjà)
    $sqlAddContactEmail = "ALTER TABLE `about` ADD COLUMN `contact_email` varchar(255) DEFAULT NULL";

    try {
        $pdo->exec($sqlAddContactEmail);
        echo "<div style='color: green; font-family: monospace; font-size: 14px; margin-bottom: 10px;'>[SUCCESS] Champ 'contact_email' ajouté à la table 'about'.</div>";
    }
    catch (PDOException $e) {
        if ($e->getCode() == '42S21') {
            echo "<div style='color: orange; font-family: monospace; font-size: 14px; margin-bottom: 10px;'>[INFO] Le champ 'contact_email' existe déjà dans 'about'.</div>";
        }
        else {
            throw $e;
        }
    }

    // 2. Créer la table messages
    $sqlCreateTable = "
        CREATE TABLE IF NOT EXISTS `messages` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `name` varchar(255) NOT NULL,
            `email` varchar(255) NOT NULL,
            `message` text NOT NULL,
            `is_read` tinyint(1) DEFAULT 0,
            `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ";

    $pdo->exec($sqlCreateTable);
    echo "<div style='color: green; font-family: monospace; font-size: 14px; margin-bottom: 10px;'>[SUCCESS] Table 'messages' créée ou déjà existante.</div>";

    // 3. Définir un email de contact par défaut si vide
    $sqlSetDefaultEmail = "UPDATE `about` SET `contact_email` = 'contact@ktk-designed.com' WHERE `contact_email` IS NULL AND `id` = 1";
    $pdo->exec($sqlSetDefaultEmail);
    echo "<div style='color: green; font-family: monospace; font-size: 14px; margin-bottom: 10px;'>[SUCCESS] Email de contact par défaut initialisé.</div>";

    echo "<hr><div style='color: white; background: #3B82F6; padding: 10px; font-family: sans-serif; border-radius: 4px;'><strong>TERMINÉ.</strong> La base de données est prête pour le système de contact. Vous pouvez maintenant supprimer ce fichier `setup_contact.php` par sécurité.</div>";

}
catch (\PDOException $e) {
    echo "<div style='color: red; font-family: monospace; font-size: 14px;'>[ERREUR FATALE] " . $e->getMessage() . "</div>";
}
?>
