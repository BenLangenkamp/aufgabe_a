// =============================================
// Admin-Bereich: JavaScript / AJAX
// Projektvorgabe: jQuery, AJAX, dynamisches Nachladen
// =============================================

$(document).ready(function() {
    userListeLaden();
    settingsLaden();
});

// =============================================
// USER-VERWALTUNG
// =============================================

function userListeLaden() {
    $.ajax({
        url:  '../api/admin_users.php',
        type: 'GET',
        data: { aktion: 'liste' },
        dataType: 'json',
        success: function(users) {
            var html = '<table class="table table-striped table-hover">';
            html += '<thead><tr>';
            html += '<th>ID</th><th>Username</th><th>E-Mail</th>';
            html += '<th>Rolle</th><th>Status</th><th>Erstellt</th><th>Aktionen</th>';
            html += '</tr></thead><tbody>';

            for (var i = 0; i < users.length; i++) {
                var u = users[i];
                var statusBadge = (u.gesperrt == 1)
                    ? '<span class="badge bg-danger">Gesperrt</span>'
                    : '<span class="badge bg-success">Aktiv</span>';
                var rolleBadge = (u.rolle === 'admin')
                    ? '<span class="badge bg-primary">Admin</span>'
                    : '<span class="badge bg-secondary">User</span>';

                html += '<tr>';
                html += '<td>' + u.user_id + '</td>';
                html += '<td>' + u.username + '</td>';
                html += '<td>' + u.email + '</td>';
                html += '<td>' + rolleBadge + '</td>';
                html += '<td>' + statusBadge + '</td>';
                html += '<td>' + u.erstellt_am + '</td>';
                html += '<td>';
                html += '<button class="btn btn-sm btn-outline-primary me-1" ';
                html += 'onclick="userBearbeitenModal(' + u.user_id + ',\'' + u.username + '\',\'' + u.email + '\',\'' + u.rolle + '\')">Bearbeiten</button>';

                if (u.gesperrt == 0) {
                    html += '<button class="btn btn-sm btn-outline-warning me-1" ';
                    html += 'onclick="userSperren(' + u.user_id + ', 1)">Sperren</button>';
                } else {
                    html += '<button class="btn btn-sm btn-outline-success me-1" ';
                    html += 'onclick="userSperren(' + u.user_id + ', 0)">Entsperren</button>';
                }

                html += '<button class="btn btn-sm btn-outline-info me-1" ';
                html += 'onclick="passwortReset(' + u.user_id + ')">PW Reset</button>';
                html += '<button class="btn btn-sm btn-outline-danger" ';
                html += 'onclick="userLoeschen(' + u.user_id + ',\'' + u.username + '\')">X</button>';
                html += '</td></tr>';
            }

            html += '</tbody></table>';
            $('#user-tabelle').html(html);
        },
        error: function() {
            $('#user-tabelle').html('<div class="alert alert-danger">Fehler beim Laden.</div>');
        }
    });
}

function userBearbeitenModal(id, username, email, rolle) {
    $('#edit-user-id').val(id);
    $('#edit-username').val(username);
    $('#edit-email').val(email);
    $('#edit-rolle').val(rolle);
    $('#edit-passwort').val('');
    var modal = new bootstrap.Modal(document.getElementById('userEditModal'));
    modal.show();
}

function userSpeichern() {
    $.ajax({
        url:  '../api/admin_users.php',
        type: 'POST',
        data: {
            aktion:   'bearbeiten',
            user_id:  $('#edit-user-id').val(),
            username: $('#edit-username').val(),
            email:    $('#edit-email').val(),
            rolle:    $('#edit-rolle').val(),
            passwort: $('#edit-passwort').val()
        },
        dataType: 'json',
        success: function(antwort) {
            alert(antwort.meldung);
            if (antwort.erfolg) {
                bootstrap.Modal.getInstance(document.getElementById('userEditModal')).hide();
                userListeLaden();
            }
        }
    });
}

function userSperren(userId, gesperrt) {
    var text = (gesperrt == 1) ? 'sperren' : 'entsperren';
    if (!confirm('User wirklich ' + text + '?')) return;

    $.ajax({
        url:  '../api/admin_users.php',
        type: 'POST',
        data: { aktion: 'sperren', user_id: userId, gesperrt: gesperrt },
        dataType: 'json',
        success: function(antwort) {
            alert(antwort.meldung);
            if (antwort.erfolg) userListeLaden();
        }
    });
}

function userLoeschen(userId, username) {
    if (!confirm('User "' + username + '" wirklich loeschen?')) return;

    $.ajax({
        url:  '../api/admin_users.php',
        type: 'POST',
        data: { aktion: 'loeschen', user_id: userId },
        dataType: 'json',
        success: function(antwort) {
            alert(antwort.meldung);
            if (antwort.erfolg) userListeLaden();
        }
    });
}

function passwortReset(userId) {
    if (!confirm('Passwort zuruecksetzen auf "passwort123"?')) return;

    $.ajax({
        url:  '../api/admin_users.php',
        type: 'POST',
        data: { aktion: 'passwort_reset', user_id: userId },
        dataType: 'json',
        success: function(antwort) { alert(antwort.meldung); }
    });
}

// =============================================
// SYSTEM-EINSTELLUNGEN
// =============================================

function settingsLaden() {
    $.ajax({
        url:  '../api/admin_settings.php',
        type: 'GET',
        data: { aktion: 'liste' },
        dataType: 'json',
        success: function(settings) {
            var html = '<table class="table">';
            html += '<thead><tr><th>Feature</th><th>Beschreibung</th><th>Status</th></tr></thead><tbody>';

            for (var i = 0; i < settings.length; i++) {
                var s = settings[i];
                var checked = (s.setting_value === '1') ? 'checked' : '';
                html += '<tr><td><strong>' + s.setting_key + '</strong></td>';
                html += '<td>' + (s.beschreibung || '') + '</td>';
                html += '<td><div class="form-check form-switch">';
                html += '<input class="form-check-input" type="checkbox" ' + checked + ' ';
                html += 'onchange="settingAendern(\'' + s.setting_key + '\', this.checked)">';
                html += '</div></td></tr>';
            }

            html += '</tbody></table>';
            $('#settings-bereich').html(html);
        }
    });
}

function settingAendern(key, aktiv) {
    $.ajax({
        url:  '../api/admin_settings.php',
        type: 'POST',
        data: { aktion: 'aendern', setting_key: key, setting_value: aktiv ? '1' : '0' },
        dataType: 'json',
        success: function(antwort) { console.log(antwort.meldung); }
    });
}
