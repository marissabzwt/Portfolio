# Notenübersicht Datenbank-System

Dieses Dokument beschreibt das Datenbank-System für die Notenübersicht in Marissa Balzuweits Portfolio.

## Übersicht

Die Notenübersicht verwendet ein zweistufiges Datenbank-System:

1. **LocalStorage (Client-seitig)** - Für lokale Speicherung ohne Server
2. **SQLite + PHP API (Server-seitig)** - Für robuste Server-basierte Speicherung

## Client-seitige Datenbank (LocalStorage)

### Features
- ✅ Persistente lokale Speicherung im Browser
- ✅ Automatische Initialisierung mit Beispieldaten
- ✅ Export/Import Funktionalität (JSON Format)
- ✅ Vollständiges CRUD (Create, Read, Update, Delete)
- ✅ Unique ID-System für jeden Eintrag
- ✅ Datum-Tracking für alle Einträge

### Datenschema
```javascript
{
  id: number,           // Eindeutige ID
  subject: string,      // Fachname
  grade: number,        // Punktzahl (0-15)
  note: string,         // Zusätzliche Notiz
  date: string          // Datum (YYYY-MM-DD)
}
```

### API Methoden
- `getAllGrades()` - Alle Noten abrufen
- `addGrade(subject, grade, note)` - Neue Note hinzufügen
- `deleteGrade(id)` - Note löschen
- `exportData()` - Daten als JSON exportieren
- `importData(jsonData)` - JSON-Daten importieren
- `clearAllData()` - Alle Daten löschen

### Tastenkürzel
- `Ctrl+E` - Daten exportieren
- `Ctrl+I` - Import-Dialog öffnen
- `Escape` - Dialog schließen

## Server-seitige Datenbank (SQLite + PHP)

### Dateien
- `grades_api.php` - PHP API für Datenbankoperationen
- `grades.db` - SQLite Datenbankdatei (wird automatisch erstellt)

### API Endpoints

#### GET Requests
```
GET /grades_api.php          - Alle Noten abrufen
GET /grades_api.php?stats    - Statistiken abrufen
```

#### POST Request (Neue Note hinzufügen)
```json
{
  "subject": "Mathematik",
  "grade": 12,
  "note": "Klassenarbeit",
  "date": "2025-10-21"
}
```

#### PUT Request (Note bearbeiten)
```json
{
  "id": 1,
  "subject": "Mathematik",
  "grade": 13,
  "note": "Klassenarbeit korrigiert",
  "date": "2025-10-21"
}
```

#### DELETE Request (Note löschen)
```json
{
  "id": 1
}
```

### Datenbank Schema (SQLite)
```sql
CREATE TABLE grades (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    subject TEXT NOT NULL,
    grade INTEGER NOT NULL,
    note TEXT,
    date DATE NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
```

## Installation & Setup

### Lokale Verwendung (nur LocalStorage)
1. Öffne `notenubersicht.html` in einem modernen Browser
2. Die LocalStorage-Datenbank wird automatisch initialisiert
3. Alle Funktionen sind sofort verfügbar

### Server-Setup (PHP + SQLite)
1. Server mit PHP 7.4+ und SQLite Support
2. `grades_api.php` auf den Server hochladen
3. Sicherstellen, dass das Verzeichnis schreibbar ist (für SQLite DB)
4. Optional: HTML-Datei anpassen um Server-API zu verwenden

## Daten-Migration

### Export von LocalStorage
1. Auf "Daten exportieren" klicken
2. JSON-Datei wird heruntergeladen
3. Datei enthält alle Noten im strukturierten Format

### Import zu LocalStorage
1. Auf "Daten importieren" klicken
2. JSON-Daten in Textfeld einfügen
3. "Importieren" bestätigen

### Beispiel Export-Format
```json
[
  {
    "id": 1,
    "subject": "Mathematik",
    "grade": 11,
    "note": "Klassenarbeit Algebra",
    "date": "2025-10-15"
  },
  {
    "id": 2,
    "subject": "Deutsch",
    "grade": 12,
    "note": "Aufsatz",
    "date": "2025-10-10"
  }
]
```

## Sicherheit & Datenschutz

### LocalStorage
- ✅ Daten bleiben lokal im Browser
- ✅ Keine Übertragung an externe Server
- ⚠️ Daten können bei Browser-Reset verloren gehen
- ⚠️ Zugriff für andere Benutzer des Computers möglich

### Server-Datenbank
- ✅ Persistente Speicherung
- ✅ Backup-Möglichkeiten
- ⚠️ Erfordert sicheren Server-Setup
- ⚠️ HTTPS für sichere Datenübertragung empfohlen

## Technische Details

### Verwendete Technologien
- **Frontend**: HTML5, CSS3, Vanilla JavaScript
- **Client-Datenbank**: LocalStorage API
- **Server-Datenbank**: SQLite3
- **Server-Logik**: PHP 7.4+
- **API-Format**: REST JSON

### Browser-Kompatibilität
- ✅ Chrome 60+
- ✅ Firefox 55+
- ✅ Safari 11+
- ✅ Edge 79+

### Speicher-Limits
- **LocalStorage**: ~5-10MB pro Domain
- **SQLite**: Praktisch unbegrenzt (bis Serverplatz)

## Troubleshooting

### LocalStorage Probleme
- **Problem**: Daten verschwinden
- **Lösung**: Browser-Cache und Cookies prüfen, regelmäßig exportieren

### Server-API Probleme
- **Problem**: 500 Internal Server Error
- **Lösung**: PHP Error Logs prüfen, Schreibrechte für Verzeichnis setzen

### Import/Export Probleme
- **Problem**: JSON-Format-Fehler
- **Lösung**: JSON-Syntax validieren, Beispielformat verwenden

## Entwicklung & Erweiterungen

### Geplante Features
- 📋 Notizen mit Rich-Text-Editor
- 📊 Erweiterte Statistiken und Diagramme
- 🎯 Zielsetzung und Fortschrittsverfolgung
- 📱 Progressive Web App (PWA)
- 🔄 Automatische Synchronisation zwischen Geräten

### Code-Struktur
```
notenubersicht.html     - Hauptdatei mit UI und JavaScript
grades_api.php         - Server-API
grades.db              - SQLite Datenbank (auto-generiert)
README_DATABASE.md      - Diese Dokumentation
```

---

**Erstellt für**: Marissa Balzuweit Portfolio  
**Datum**: Oktober 2025  
**Version**: 1.0
