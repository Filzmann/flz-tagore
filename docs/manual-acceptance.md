# Manuelles Abnahmeprotokoll

## Kopfdaten

- Komponente: `flz-tagore` (Classic Theme)
- Stand: lokal aktiv; eine getrennte Vergleichsinstanz unter
  `https://tagore-deep-baseline.ddev.site` hält denselben Snapshot mit
  `flz-tagore` und deaktiviertem Max Mega Menu bereit.
- Rückbau: Max Mega Menu in der jeweiligen Instanz wieder aktivieren; der
  Theme-Rückbau bleibt der Wechsel auf das zuvor aktive Theme.
- Deepcore bleibt in der normalen Laufzeit bis zur Browserabnahme aktiv. Es
  lädt themefremde Basis-, Icon-, Header- und Navigation-Assets global; seine
  Deaktivierung ist deshalb ein eigener, prüfbarer Schritt und kein Teil eines
  bloßen Themewechsels.

## Automatisierte Nachweise

| Nachweis | Umfang | Ergebnis |
| --- | --- | --- |
| PR-/`main`-CI / PHP 8.1 und 8.5 | Unabhängiger Bootstrap und Quality-Pull-Request | remote grün |

- `./scripts/check-fast` prüft Theme-Struktur und JavaScript-Smoke.
- Die PHP-Line-Coverage liegt bei 7,87 Prozent, die JavaScript-Line-Coverage
  bei 92,24 Prozent; beide Baselines sind nach grünem Remote-Lauf als
  No-Regression-Gates `enforced`. Die PHP-
  Baseline enthält bewusst keine künstliche WordPress-Simulation und muss
  mit echten Theme-Integrationstests ausgebaut werden.
- Die getrennte Vergleichsinstanz belegt, dass `flz-tagore` mit deaktiviertem
  Max Mega Menu und Deepcore bootet. Die visuelle Startseitenprüfung erfolgte
  bei 1440 und 390 CSS-Pixeln. Die weitergehende manuelle Prüfung wurde später
  vom Auftraggeber als getestet und abgenommen bestätigt.
- Die Sichtprüfung der Erstausgabe wurde am 2026-10-25 abgeschlossen. Die
  nachstehenden weitergehenden Prüffälle bleiben zur Nachvollziehbarkeit
  dokumentiert.

### Isolierter Artefakt-Test am 12. November 2026

- Das ZIP `flz-tagore-0.2.1.zip` wurde aus dem sauberen öffentlichen Commit
  `ff88f1b11226f8dd2a4838449ca4e5d065fc71a7` zweimal bytegleich gebaut;
  SHA-256: `3e7b340438752d3a6ba39bf6cbd3a10a00088afb944fdf429f91c49e43c9be7a`.
- In DDEV wurden mit `WP_Upgrader::install_package()` in isolierten
  Testverzeichnissen eine Neuinstallation, ein Upgrade vom lokalen historischen
  Quellstand `04ec520` (Version 0.2.0) auf 0.2.1 und der Rückbau auf diesen
  Ausgangsstand erfolgreich geprüft. Die vollständigen installierten
  Dateibäume wurden jeweils mit dem Quellstand verglichen. Der aktive
  Theme-Status und das reguläre Theme-Verzeichnis blieben unverändert.
- Anschließend wurden in einer getrennten WordPress-7.1.4-Testkopie mit
  eigener synthetischer DDEV-Datenbank das exakte ZIP über WP-CLI installiert
  und das Theme aktiviert. Das synthetische Frontend lieferte HTTP 200 und
  referenzierte Stylesheet und Theme-JavaScript.
- Für den Upgrade-Test wurde die historische Version 0.2.0 als Test-ZIP
  installiert, ein synthetischer Datenbankmarker gesetzt und ein Datenbank-
  Rückbaupunkt erstellt. Das Upgrade mit dem exakten 0.2.1-ZIP erhielt den
  Marker; alle installierten Dateien entsprachen dem Artefakt. Anschließend
  wurden Version 0.2.0 und der gesicherte synthetische Datenbankzustand
  wiederhergestellt; Marker, Dateien, aktive Theme-Version und HTTP 200 wurden
  überprüft. Die separate Testdatenbank und Testkopie wurden danach entfernt.
- Diese Prüfung belegt weder eine interaktive Browser- und Tastaturabnahme des
  Artefakts noch eine Installation über die WordPress-Adminoberfläche oder
  einen HTTPS-Aufruf der isolierten Testkopie. Die reguläre lokale DDEV-Site
  war bei der automatisierten Wiederholungsprüfung per HTTPS erreichbar
  (HTTP 200); dies ist kein HTTPS-Nachweis der isolierten Artefaktkopie.

## Manuelle Prüffälle

Der Auftraggeber bestätigte am 12. November 2026, dass alle manuellen
Prüfungen für den aktuellen Theme-Stand kundenseitig getestet und abgenommen
sind. Die folgenden Kästchen enthalten keine unabhängig dokumentierten
Einzelnachweise durch diese Prüfung; die Kundenbestätigung gilt gesammelt.

- [ ] Referenzseiten (Start, Seite, Beitrag, Archiv, Suche, 404) auf Desktop,
  Tablet und Mobil inventarisieren.
- [ ] Sichtbare Pluginformulare einschließlich AGs, Probeunterricht und
  Elternsprechtag prüfen.
- [ ] Header, Navigation, Footer, Logo, Widgets, zusätzliches CSS und
  Theme-Mods als Migrationsmatrix dokumentieren.
- [ ] Die FLZ-Footer-Navigation mit dem bisherigen Footer-Menü (Term-ID `7`)
  belegen und Inhalt, Links sowie kleine Viewports prüfen.
- [ ] Die vier belegten Flyouts (UNSERE SCHULE, FACHBEREICHE,
  FÖRDERVEREIN, LERNFÖRDERUNG) in der Vergleichsinstanz mit Maus und
  Tab/Shift+Tab prüfen: Öffnen, Unterseiten erreichen, Fokus sichtbar,
  Schließen durch Verlassen des Menüs.
- [ ] Dieselben Flyouts bei 320, 768 und 1440 CSS-Pixeln prüfen; auf kleinen
  Viewports dürfen sie einspaltig bleiben und weder horizontal scrollen noch
  Inhalte verdecken.
- [ ] Seiten mit Menüebene drei prüfen (insbesondere Schulprofil,
  Organisation und Fachbereiche); keine Unterseite darf aus der Navigation
  verschwinden.
- [ ] In der Vergleichsinstanz prüfen, dass kein Frontend-Asset, Shortcode
  oder PHP-Fatal von Max Mega Menu abhängt.
- [ ] In der Vergleichsinstanz Deepcore deaktivieren und auf jeder
  Referenzseite prüfen: keine `/deepcore/`-Assets, keine `.whb-*`- oder
  `.deep-*`-Abhängigkeiten, Header/Sticky-Navigation, Popup Maker, Complianz
  und Contact Form 7 funktionieren weiterhin.
- [ ] Vor der endgültigen Deaktivierung Deep-spezifische CPTs (`wbf_footer`,
  `mega_menu`) und die drei belegten alten Sidebar-Widgets inventarisieren;
  nur tatsächlich sichtbare Inhalte werden in die neue Verantwortung
  überführt.
- [ ] Erst nach diesen Prüffällen Max Mega Menu in der normalen lokalen
  FLZ-Instanz deaktivieren; Rückbau ist `wp plugin activate megamenu`.
- [ ] Erst nach der Deepcore-Prüfung das Plugin in der normalen lokalen
  FLZ-Instanz deaktivieren; Rückbau ist `wp plugin activate deepcore`.
- [ ] Tastatur, sichtbaren Fokus, Skip-Link, Landmarken und Kontrast prüfen.
- [ ] Rückbau auf das bisherige Theme dokumentieren und testen.


## DDEV-Abnahme 2026-12-07 (automatisiert, ohne Browser)

Durchgeführt gegen die lokale DDEV-Instanz (https://tagore-local.ddev.site, aktives
Theme `flz-tagore` 0.2.1, `flz_db_objects` 2.1.0 + alle Fachplugins aktiv via Symlinks).
Maschinenlesbare Nachweise; interaktive Browser-/Screenreader-Prüfungen bleiben separat manuell.

| Prüffall | Ergebnis |
| --- | --- |
| Referenzseiten Start / Seite (`/datenschutz/`) / Beitrag / Kategorie-Archiv / Suche (`?s=schach`) | alle HTTP 200 (Beitrag 301 → Datum-Permanentlink 200) |
| 404-Seite | HTTP 404, Theme-Template gerendert (`body.error404 wp-theme-flz-tagore`) |
| Plugin-Seiten `/elternsprechtag/`, `/probeunterricht/`, `/ags/` | HTTP 200; Formulare gerendert mit Labels + `for` + aria-Attributen (EST 6 Labels, PU 10, AGS 54; `flzest_nonce`-Feld vorhanden) |
| Theme-Assets | `style.css?ver=0.2.1`, `assets/js/navigation.js`, `assets/js/accessibility.js` enqueued |
| Landmarks/Semantik | `<header>`, 3× `<nav>` mit aria-label, `<main id="main-content">`, `<footer>`; `lang="de"`, Viewport-Meta |
| Skip-Link | gerendert (`screen-reader-text` → `#main-content`), Ziel existiert |
| Fokus | `:focus-visible`-Regeln in `style.css` (Outline 3px primary) |
| Hauptnavigation | 16 Eltern-Items, 8 Submenüs der Ebene 3; Flyouts UNSERE SCHULE, FACHBEREICHE, FÖRDERVEREIN, LERNFÖRDERUNG alle vorhanden; Toggle-Button mit `aria-expanded`/`aria-controls` |
| Footer-Navigation | Menü Term-ID 7 („Footer Menü") an Location `footer` gerendert mit Links |
| Deepcore/Max Mega Menu | in dieser Instanz **inaktiv**; 0 Referenzen auf `/deepcore/`, `megamenu`, `whb-` im Frontend-HTML |
| CF7/Complianz/Popup Maker | aktiv; `wpcf7`-Markup auf Seiten vorhanden |
| Responsive-CSS | Media-Query `@media (max-width: 60rem)`, `overflow-x`-Guard vorhanden (reales 320/768/1440-Rendering bleibt manuell) |
| REST `flz/v1` | Index, `elternsprechtag/teachers`, `probeunterricht/schools`, `ags/courses` HTTP 200; `elternsprechtag/availability` ohne Pflichtparameter 400 (Validierung greift) |

Nicht durch diese Prüfung abgedeckt (weiterhin manuell): interaktives Maus-/Tab-Verhalten
der Flyouts, echtes Screenreader-Verhalten, Kontrastmessung, Admin-Oberflächen,
Mail-Versand (separat in den Plugin-Protokollen), Deepcore-Deaktivierungs-Vergleich in
einer zweiten Instanz.

## Abschlussentscheidung

Der Auftraggeber bestätigte am 12. November 2026 alle manuellen Prüfungen und
die Abnahme des aktuellen Theme-Stands. Als Referenz für den öffentlichen
Stand gilt Commit `ff88f1b11226f8dd2a4838449ca4e5d065fc71a7` auf `main`.
Diese Kundenbestätigung ist von den gesondert aufgeführten automatisierten
Nachweisen zu unterscheiden.

Das formale Release-Gate bleibt bis zur vertragsgemäßen Übernahme der
Nachweise, einem sauberen Repository und einem erneuten Gate-Lauf blockiert;
eine produktive Auslieferung ist damit nicht festgestellt.
