<?php
// =============================================
// API: System-Einstellungen (Feature-Sperren)
// Referenz: WE1_03 (Autorisierung), Projektvorgabe (AJAX, JSON)
// =============================================

require_once '../includes/auth.php';
require_once '../config/database.php';

admin_erforderlich();

$aktion = isset($_POST['aktion']) ? $_POST['aktion'] : (isset($_GET['aktion']) ? $_GET['aktion'] : '');

// --- Alle Einstellungen auslesen ---
if ($aktion === 'liste') {
    $result = $conn->query("SELECT * FROM app_settings ORDER BY setting_key");
    $settings = [];
    while ($row = $result->fetch_assoc()) {
        $settings[] = $row;
    }
    header('Content-Type: application/json');
    echo json_encode($settings);
}

// --- Einstellung aendern ---
else if ($aktion === 'aendern') {
    $key   = trim($_POST['setting_key']);
    $value = trim($_POST['setting_value']);

    $stmt = $conn->prepare("UPDATE app_settings SET setting_value=? WHERE setting_key=?");
    $stmt->bind_param("ss", $value, $key);

    header('Content-Type: application/json');
    if ($stmt->execute()) {
        echo json_encode(["erfolg" => true, "meldung" => "Einstellung geaendert."]);
    } else {
        echo json_encode(["erfolg" => false, "meldung" => "Fehler: " . $stmt->error]);
    }
    $stmt->close();
}

$conn->close();
?>
