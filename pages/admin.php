<?php
// =============================================
// Admin-Bereich (nur fuer Admins zugaenglich)
// Referenz: WE1_03 (Autorisierung), WE1_11 (Sessions)
// Projektvorgabe: Bootstrap, AJAX, Modals
// =============================================

require_once '../includes/auth.php';
require_once '../config/database.php';

// Nur Admins duerfen diese Seite sehen!
admin_erforderlich();
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin-Bereich - Rezepte-App</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/styles.css">
</head>
<body>

<!-- NAVIGATION -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">Rezepte-App</a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="dashboard.php">Dashboard</a>
            <a class="nav-link active" href="admin.php">Admin</a>
            <span class="navbar-text ms-3 me-3">
                <strong><?php echo $_SESSION['username']; ?></strong> (<?php echo $_SESSION['rolle']; ?>)
            </span>
            <a class="btn btn-outline-light btn-sm" href="logout.php">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h2>Admin-Bereich</h2>

    <!-- Unter-Tabs (Bootstrap Pills) -->
    <ul class="nav nav-pills mt-3 mb-3">
        <li class="nav-item">
            <button class="nav-link active" data-bs-toggle="pill"
                    data-bs-target="#admin-users" type="button">
                User-Verwaltung
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="pill"
                    data-bs-target="#admin-rezepte" type="button">
                Rezept-Moderation
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="pill"
                    data-bs-target="#admin-settings" type="button">
                System-Einstellungen
            </button>
        </li>
    </ul>

    <div class="tab-content">

        <!-- USER-VERWALTUNG -->
        <div class="tab-pane fade show active" id="admin-users">
            <h5>Alle User</h5>
            <div id="user-tabelle">
                <p class="text-muted">Lade User...</p>
            </div>
        </div>

        <!-- REZEPT-MODERATION -->
        <div class="tab-pane fade" id="admin-rezepte">
            <h5>Rezept-Moderation</h5>
            <p class="text-muted">Wird befuellt wenn die Rezepte-Tabelle steht.</p>
        </div>

        <!-- SYSTEM-EINSTELLUNGEN -->
        <div class="tab-pane fade" id="admin-settings">
            <h5>System-Einstellungen</h5>
            <div id="settings-bereich">
                <p class="text-muted">Lade Einstellungen...</p>
            </div>
        </div>
    </div>
</div>

<!-- MODAL: User bearbeiten (Projektvorgabe: Bootstrap Modals) -->
<div class="modal fade" id="userEditModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">User bearbeiten</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="edit-user-id">
                <div class="mb-3">
                    <label class="form-label">Benutzername</label>
                    <input type="text" class="form-control" id="edit-username">
                </div>
                <div class="mb-3">
                    <label class="form-label">E-Mail</label>
                    <input type="email" class="form-control" id="edit-email">
                </div>
                <div class="mb-3">
                    <label class="form-label">Rolle</label>
                    <select class="form-select" id="edit-rolle">
                        <option value="user">User</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Neues Passwort (leer = nicht aendern)</label>
                    <input type="password" class="form-control" id="edit-passwort">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Abbrechen</button>
                <button type="button" class="btn btn-primary" onclick="userSpeichern()">Speichern</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/admin.js"></script>
</body>
</html>
