<?php
// =============================================
// API: Rezept-Moderation (Admin)
// Referenz: WE1_03 (Autorisierung), Projektvorgabe (AJAX, JSON, CRUD)
// =============================================

require_once '../includes/auth.php';
require_once '../config/database.php';

admin_erforderlich();

$aktion = isset($_POST['aktion']) ? $_POST['aktion'] : (isset($_GET['aktion']) ? $_GET['aktion'] : '');

// --- Alle Rezepte auslesen mit Username ---
if ($aktion === 'liste') {
    $result = $conn->query("
        SELECT r.rezept_id, r.titel, r.beschreibung, r.erstellt_am, u.username
        FROM rezepte r
        JOIN users u ON r.user_id = u.user_id
        ORDER BY r.erstellt_am DESC
    ");
    $rezepte = [];
    while ($row = $result->fetch_assoc()) {
        $rezepte[] = $row;
    }
    header('Content-Type: application/json');
    echo json_encode($rezepte);
}

// --- Rezept bearbeiten (UPDATE) ---
else if ($aktion === 'bearbeiten') {
    $rezept_id    = (int) $_POST['rezept_id'];
    $titel        = trim($_POST['titel']);
    $beschreibung = trim($_POST['beschreibung']);

    $stmt = $conn->prepare("UPDATE rezepte SET titel=?, beschreibung=? WHERE rezept_id=?");
    $stmt->bind_param("ssi", $titel, $beschreibung, $rezept_id);

    header('Content-Type: application/json');
    if ($stmt->execute()) {
        echo json_encode(["erfolg" => true, "meldung" => "Rezept wurde aktualisiert."]);
    } else {
        echo json_encode(["erfolg" => false, "meldung" => "Fehler: " . $stmt->error]);
    }
    $stmt->close();
}

// --- Rezept loeschen (DELETE) ---
else if ($aktion === 'loeschen') {
    $rezept_id = (int) $_POST['rezept_id'];

    // Zuerst abhaengige Daten loeschen (Foreign Keys)
    $conn->prepare("DELETE FROM kommentare WHERE rezept_id=?")->bind_param("i", $rezept_id);
    $stmt = $conn->prepare("DELETE FROM kommentare WHERE rezept_id=?");
    $stmt->bind_param("i", $rezept_id);
    $stmt->execute();
    $stmt->close();

    $stmt = $conn->prepare("DELETE FROM likes WHERE rezept_id=?");
    $stmt->bind_param("i", $rezept_id);
    $stmt->execute();
    $stmt->close();

    $stmt = $conn->prepare("DELETE FROM rezept_kategorien WHERE rezept_id=?");
    $stmt->bind_param("i", $rezept_id);
    $stmt->execute();
    $stmt->close();

    // Dann das Rezept selbst loeschen
    $stmt = $conn->prepare("DELETE FROM rezepte WHERE rezept_id=?");
    $stmt->bind_param("i", $rezept_id);

    header('Content-Type: application/json');
    if ($stmt->execute()) {
        echo json_encode(["erfolg" => true, "meldung" => "Rezept wurde geloescht."]);
    } else {
        echo json_encode(["erfolg" => false, "meldung" => "Fehler: " . $stmt->error]);
    }
    $stmt->close();
}

$conn->close();
?>
