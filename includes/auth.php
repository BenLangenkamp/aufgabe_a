<?php
// =============================================
// Authentifizierung & Autorisierung
// Referenz: WE1_03 (AAA-Prinzip), WE1_11 (Sessions)
// =============================================

session_start();

// Ist der User eingeloggt?
function ist_eingeloggt() {
    return isset($_SESSION['user_id']);
}

// Ist der User ein Admin? (Autorisierung - WE1_03)
function ist_admin() {
    return (ist_eingeloggt() && $_SESSION['rolle'] === 'admin');
}

// Weiterleitung wenn nicht eingeloggt
function login_erforderlich() {
    if (!ist_eingeloggt()) {
        header("Location: /aufgabe_a/pages/login.php");        exit;
    }
}

// Zugriff nur fuer Admins
function admin_erforderlich() {
    login_erforderlich();
    if (!ist_admin()) {
        http_response_code(403);
        die("Zugriff verweigert: Keine Admin-Rechte.");
    }
}

// Prueft ob ein Feature aktiviert ist (aus app_settings)
function feature_aktiv($conn, $feature_key) {
    $stmt = $conn->prepare("SELECT setting_value FROM app_settings WHERE setting_key = ?");
    $stmt->bind_param("s", $feature_key);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        return $row['setting_value'] === '1';
    }
    return false;
}
?>
