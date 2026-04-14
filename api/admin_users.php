<?php
// =============================================
// API: Admin User-Verwaltung
// CRUD: speichern, auslesen, bearbeiten, loeschen (Projektvorgabe)
// Referenz: WE1_03 (Autorisierung), WE1_11 (Sessions)
// =============================================

require_once '../includes/auth.php';
require_once '../config/database.php';

// Nur Admins!
admin_erforderlich();

$aktion = isset($_POST['aktion']) ? $_POST['aktion'] : (isset($_GET['aktion']) ? $_GET['aktion'] : '');

// --- Alle User auslesen (READ) ---
if ($aktion === 'liste') {
    $result = $conn->query("SELECT user_id, username, email, rolle, gesperrt, erstellt_am FROM users ORDER BY user_id");
    $users = [];
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
    header('Content-Type: application/json');
    echo json_encode($users);
}

// --- User bearbeiten (UPDATE) ---
else if ($aktion === 'bearbeiten') {
    $user_id  = (int) $_POST['user_id'];
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $rolle    = $_POST['rolle'];
    $passwort = trim($_POST['passwort']);

    if (!empty($passwort)) {
        $hash = password_hash($passwort, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET username=?, email=?, rolle=?, passwort=? WHERE user_id=?");
        $stmt->bind_param("ssssi", $username, $email, $rolle, $hash, $user_id);
    } else {
        $stmt = $conn->prepare("UPDATE users SET username=?, email=?, rolle=? WHERE user_id=?");
        $stmt->bind_param("sssi", $username, $email, $rolle, $user_id);
    }

    header('Content-Type: application/json');
    if ($stmt->execute()) {
        echo json_encode(["erfolg" => true, "meldung" => "User wurde aktualisiert."]);
    } else {
        echo json_encode(["erfolg" => false, "meldung" => "Fehler: " . $stmt->error]);
    }
    $stmt->close();
}

// --- User sperren / entsperren (UPDATE) ---
else if ($aktion === 'sperren') {
    $user_id = (int) $_POST['user_id'];
    $status  = (int) $_POST['gesperrt'];

    $stmt = $conn->prepare("UPDATE users SET gesperrt=? WHERE user_id=?");
    $stmt->bind_param("ii", $status, $user_id);

    header('Content-Type: application/json');
    if ($stmt->execute()) {
        $text = ($status == 1) ? "gesperrt" : "entsperrt";
        echo json_encode(["erfolg" => true, "meldung" => "User wurde " . $text . "."]);
    } else {
        echo json_encode(["erfolg" => false, "meldung" => "Fehler: " . $stmt->error]);
    }
    $stmt->close();
}

// --- User loeschen (DELETE) ---
else if ($aktion === 'loeschen') {
    $user_id = (int) $_POST['user_id'];

    if ($user_id == $_SESSION['user_id']) {
        header('Content-Type: application/json');
        echo json_encode(["erfolg" => false, "meldung" => "Du kannst dich nicht selbst loeschen!"]);
    } else {
        $stmt = $conn->prepare("DELETE FROM users WHERE user_id=?");
        $stmt->bind_param("i", $user_id);

        header('Content-Type: application/json');
        if ($stmt->execute()) {
            echo json_encode(["erfolg" => true, "meldung" => "User wurde geloescht."]);
        } else {
            echo json_encode(["erfolg" => false, "meldung" => "Fehler: " . $stmt->error]);
        }
        $stmt->close();
    }
}

// --- Passwort zuruecksetzen (UPDATE) ---
else if ($aktion === 'passwort_reset') {
    $user_id = (int) $_POST['user_id'];
    $hash = password_hash("passwort123", PASSWORD_DEFAULT);

    $stmt = $conn->prepare("UPDATE users SET passwort=? WHERE user_id=?");
    $stmt->bind_param("si", $hash, $user_id);

    header('Content-Type: application/json');
    if ($stmt->execute()) {
        echo json_encode(["erfolg" => true, "meldung" => "Passwort auf 'passwort123' zurueckgesetzt."]);
    } else {
        echo json_encode(["erfolg" => false, "meldung" => "Fehler: " . $stmt->error]);
    }
    $stmt->close();
}

$conn->close();
?>
