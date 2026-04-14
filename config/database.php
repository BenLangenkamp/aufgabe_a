<?php
// =============================================
// Datenbank-Verbindung (MySQLi)
// Referenz: WE1_10 (PHP Grundlagen), WE1_11 (Datenbankzugriff)
// =============================================

$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "rezepte_db";

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Datenbankverbindung fehlgeschlagen: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>
