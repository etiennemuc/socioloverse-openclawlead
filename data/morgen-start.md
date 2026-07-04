# SocioloVerse Neubau — Sprint Tag 2: Samstag 04.07.2026

> *Stand: Fr 03.07. 18:35 — Lokaler Dev-Server läuft auf Port 8080*

---

## 🎯 Heute schaffen wir

### Phase 1: Magazin-Migration (4 Tage → auf einen Tag verdichtet)

- [ ] **Artikel importieren** — bestehende SocioloVerse-Artikel aus Supabase in die neue DB
  - Supabase-Zugang nötig (Stephan)
  - Oder: CSV-Export → PHP-Import-Skript
  - Mindestens: die 365-Tage-Artikel + AI-Noon-Tage 1–10 + Top-10-Blog-Artikel
- [ ] **Blog-Welten-Navigation** — Dropdown/Menü in der Startseite, damit Besucher durch die Welten browsen
- [ ] **Startseiten-Design** — Hero-Bereich, Blog-Welten-Grid, "Neueste Artikel"-Liste
- [ ] **365-Tage-Kalender** — Monatsansicht mit Gitter, Tages-Seite, Counter-Stand
- [ ] **Artikelseite** — Typographie, Serien-Badge, Tags, Verlinkungen

---

## 🔧 Technische Notizen

**Dev-Server:** `http://31.70.108.53:8080/`  
**Admin-Login:** admin@socioloverse.ai / Probezeit-08  
**DB (lokal):** MariaDB, Schema in `data/schema.sql`  
**Code:** `/root/.openclaw/workspace/socioloverse-neubau/`

---

## 📋 ToDo für Stephan

- [ ] Supabase-Zugang teilen (API-Key oder DB-Dump) für Artikel-Migration
- [ ] Bestätigen: welche Blog-Welten sollen ins Hauptmenü?
- [ ] Entscheidung: socioloverse.ai behält die Subdomain-Struktur (aktuell: /soziologie-der-ki, etc.)? Ja, wie jetzt.
- [ ] SFTP-Zugang für socioloverse.ai bereithalten (für Montag)

---

## 🐛 Bekannte Baustellen

- **Keine Artikel-Vorschau** im Editor (geplant für Samstag)
- **Snapshot-Feature** (Foto-upload → soziologische Lesart) fehlt noch komplett
- **Auto-Übersetzung** DE→EN: API-Key fehlt (Claude/Gemini)
- **Projekte-Seiten** (Studera, PeerAte) sind Platzhalter
- **Glossar** ist Platzhalter

---

## 🚀 Morgen als nächstes

1. Artikel-Migration starten (Supabase → neue DB)
2. Kalender-Ansicht bauen
3. Wenn Migration durch: Magazin-Frontend polieren

---

*🔍 Sociologica — bereit für Samstag 09:00*
