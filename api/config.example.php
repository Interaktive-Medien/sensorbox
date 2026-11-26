<?php
/**
 * Vorlage für die Datenbankverbindung (PDO)
 * -----------------------------------------
 * Kopiere diese Datei als `api/config.php` und trage deine echten
 * MariaDB-/MySQL-Zugangsdaten ein. `api/config.php` steht in `.gitignore`
 * und wird nicht ins Repository eingecheckt.
 */

$host = "DEIN_DB_HOST";
$db   = "DEIN_DATENBANKNAME";
$user = "DEIN_BENUTZERNAME";
$pass = "DEIN_PASSWORT";

try {
    $dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    echo "Database connection error: " . $e->getMessage();
    exit;
}
?>

