<?php
// =============================================
// SETUP-HELPER: Einmal ausfuehren, dann loeschen!
// =============================================

echo "<h2>Rezepte-App: Setup</h2>";

$conn = new mysqli("localhost", "root", "");
if ($conn->connect_error) {
    die("<p style='color:red'>DB-Verbindung fehlgeschlagen: " . $conn->connect_error . "</p>");
}

$conn->query("CREATE DATABASE IF NOT EXISTS rezepte_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
$conn->select_db("rezepte_db");
echo "<p>Datenbank 'rezepte_db' erstellt.</p>";

$conn->query("CREATE TABLE IF NOT EXISTS users (
    user_id     INT AUTO_INCREMENT PRIMARY KEY,
    username    VARCHAR(50)  NOT NULL UNIQUE,
    email       VARCHAR(100) NOT NULL UNIQUE,
    passwort    VARCHAR(255) NOT NULL,
    rolle       ENUM('admin','user') NOT NULL DEFAULT 'user',
    gesperrt    TINYINT(1)   NOT NULL DEFAULT 0,
    erstellt_am DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
)");
echo "<p>Tabelle 'users' erstellt.</p>";

$conn->query("CREATE TABLE IF NOT EXISTS app_settings (
    setting_key   VARCHAR(50) PRIMARY KEY,
    setting_value VARCHAR(255) NOT NULL,
    beschreibung  VARCHAR(255)
)");
echo "<p>Tabelle 'app_settings' erstellt.</p>";

$check = $conn->query("SELECT COUNT(*) as anzahl FROM users");
$row = $check->fetch_assoc();

if ($row['anzahl'] == 0) {
    $admin_hash = password_hash("admin123", PASSWORD_DEFAULT);
    $user_hash  = password_hash("user123", PASSWORD_DEFAULT);

    $conn->query("INSERT INTO users (username, email, passwort, rolle) VALUES
        ('admin', 'admin@rezepte.local', '$admin_hash', 'admin'),
        ('testuser', 'user@rezepte.local', '$user_hash', 'user'),
        ('maria', 'maria@rezepte.local', '$user_hash', 'user')
    ");
    echo "<p>3 Test-User angelegt.</p>";

    $conn->query("INSERT INTO app_settings VALUES
        ('rezepte_erstellen', '1', 'Duerfen User neue Rezepte anlegen?'),
        ('kommentare_aktiv',  '1', 'Kommentarfunktion aktiv?'),
        ('registrierung',     '1', 'Registrierung offen?')
    ");
    echo "<p>Einstellungen angelegt.</p>";
} else {
    echo "<p>User existieren bereits.</p>";
}

$conn->close();
echo "<hr><h3 style='color:green'>Setup fertig!</h3>";
echo "<p><a href='pages/login.php'>Zum Login</a></p>";
echo "<p><strong>Admin:</strong> admin / admin123<br><strong>User:</strong> testuser / user123</p>";
echo "<p style='color:red'><strong>Diese Datei jetzt loeschen!</strong></p>";
?>
