# aufgabe_a

Wir erstellen eine Webapp..
[Projektvorgaben_A.pdf](https://github.com/user-attachments/files/26380470/Projektvorgaben_A.pdf)

htdocs/aufgabe_a/
│
├── config/
│   └── database.php
│
├── includes/
│   ├── auth.php              # Login, Registrierung, Session
│   └── functions.php         # Hilfsfunktionen
│
├── pages/
│   ├── login.php
│   ├── register.php
│   ├── logout.php
│   ├── dashboard.php         # Startseite nach Login
│   │
│   ├── rezepte_erstellen.php  # Neues Rezept anlegen
│   ├── rezepte_ansicht.php    # Einzelnes Rezept (+ Like, Bewertung, Kommentare)
│   ├── rezepte_liste.php      # Alle Rezepte (+ Filter nach Kategorie)
│   ├── rezepte_suche.php      # Suche nach Zutaten / Vorschläge
│   └── gespeicherte.php      # Gespeicherte Rezepte des Users
│
├── api/
│   ├── like.php              # Like/Unlike per AJAX
│   ├── bewertung.php         # Bewertung speichern per AJAX
│   ├── speichern.php         # Rezept speichern/entfernen per AJAX
│   └── vorschlaege.php       # Zutaten eingeben → passende Rezepte zurückgeben
│
└── assets/
    ├── css/style.css
    └── js/script.js          # AJAX-Calls für Like, Bewertung, etc.
