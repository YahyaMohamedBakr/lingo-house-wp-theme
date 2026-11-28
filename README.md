# Lingo House DACH — WordPress Theme

Individuelles WordPress-Theme für **Lingo House – Deutschsprachiger Kundenservice** (DACH-Region).

## Voraussetzungen

- WordPress 6.7+ (`de_DE`)
- PHP 7.4+
- **Advanced Custom Fields PRO** (empfohlen für volle Redaktionskontrolle; integrierter Fallback-Speicher greift automatisch, falls ACF PRO noch nicht aktiv ist)

## Installation auf dem Server

```bash
cd wp-content/themes/
git clone https://github.com/YahyaMohamedBakr/lingo-house-wp-theme.git lingohouse-theme
```

1. **Advanced Custom Fields PRO** installieren und aktivieren.
2. Theme **Lingo House DACH** unter **Design → Themes** aktivieren.
3. Beim ersten Aufruf (oder unter **Lingo House Einstellungen → Seeder & Daten-Sync**) legt `LingoHouse_Seeder` automatisch alle Seiten (`Startseite`, `Leistungen`, `Über uns`, `Erstgespräch buchen`, `Impressum`, `Datenschutzerklärung`, `Cookie-Richtlinie`), Menüs und Standardinhalte an.
4. Alle Texte, Rechenfaktoren, Formularlabels und rechtlichen Platzhalter können vollständig über das WordPress-Dashboard bearbeitet werden.
