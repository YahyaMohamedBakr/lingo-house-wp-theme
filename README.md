# Lingo House DACH — Custom WordPress Theme

Custom classic PHP WordPress theme built for **Lingo House** (DACH B2B Nearshore Customer Experience Hub), featuring 100% database-driven content via **ACF PRO**, self-hosted German-ready fonts (zero external CDN requests), an interactive ROI calculator, GDPR-compliant 2-click Calendly integration, and a built-in Leads Inbox (`lh_lead` CPT).

## Requirements

- WordPress 6.7+ (tested on 7.1.5, German `de_DE`)
- PHP 7.4+ (tested on 8.3/8.4)
- **Advanced Custom Fields PRO** (installed and active)

## Server Deployment (`git clone` / `git pull`)

```bash
cd wp-content/themes/
git clone https://github.com/YahyaMohamedBakr/lingo-house-wp-theme.git lingohouse-theme
```

1. Ensure **Advanced Custom Fields PRO** is installed and active.
2. Activate **Lingo House DACH** in **Design → Themes** (or via WP-CLI: `wp theme activate lingohouse-theme`).
3. On first page load (or via **Lingo House Einstellungen → Seeder & Daten-Sync**), the built-in `LingoHouse_Seeder` automatically creates:
   - The Front Page (`Startseite`) populated with all 9 sections
   - Mandatory DACH legal pages (`Impressum`, `Datenschutzerklärung`, `Cookie-Richtlinie`) with clear placeholder notices
   - Header (`primary`) and Footer (`footer_legal`) navigation menus
4. Configure your Calendly / Cal.com link and notification email in **Lingo House Einstellungen → 2. Terminbuchung & Formulare**.
5. Replace temporary placeholder data in **Impressum**, **Datenschutzerklärung**, and **Lingo House Einstellungen → 3. Footer & Rechtliches** before going live.
