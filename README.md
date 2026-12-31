# Job Scanner

Der Job Scanner beobachtet die Jobseiten ausgewählter Firmen und Jobbörsen, bewertet jede Stelle nach meinen Kriterien und zeigt auf einen Blick, welche sich lohnt. Neue Stellen sind markiert, verschwundene werden archiviert. Bewerbungen lassen sich direkt aus der Liste heraus entwerfen.

Semesterprojekt im Modul Interaktive Medien V (Ateliersemester), FH Graubünden, HS26.

**Live:** [jobscanner.alwaysdata.net](https://jobscanner.alwaysdata.net) (Demo-Modus, Änderungen bleiben in der eigenen Sitzung)

![Job Scanner im aktuellen Design](docs/img/design-4-breit-desktop.png)

## Problem und Ziel

**Problem:** Wer gezielt bei bestimmten Firmen arbeiten möchte, muss deren Jobseiten einzeln und immer wieder durchsehen. Das kostet Zeit. Neue Inserate gehen dabei leicht unter. Ob sich eine Bewerbung lohnt, habe ich zudem nach Gefühl entschieden.

**Fragestellung:** Wie kann ich diese Seiten automatisch beobachten und jede Stelle nach festen Kriterien so bewerten, dass ich auf einen Blick sehe, wo sich eine Bewerbung lohnt?

**Zielgruppe:** In erster Linie ich selbst, als Stellensuchende mit klaren Vorgaben zu Pensum, Arbeitsweg und Stellentyp. Das Prinzip passt für alle, die viele Quellen beobachten und schnell entscheiden müssen.

**Vorgehen:** Ich habe den Job Scanner vier Wochen lang selbst für meine Suche genutzt. Jede Schwäche im Alltag wurde zur nächsten Anpassung, etwa beim Pensum, bei den Filtern und beim Design. Für dieses Modul habe ich den Prototyp danach zu einer eigenständigen Webanwendung umgebaut.

## Entstehung

Der Job Scanner begann am 30.10.2026 als Prototyp in Claude (KI-Assistent von Anthropic). Er lief dort als Claude-Artefakt: Datenbank, automatische Prüfläufe und Bewerbungsentwürfe stellte Claude bereit. Ich habe ihn vier Wochen lang für meine eigene Stellensuche eingesetzt. Meine heutige Stelle im IT-Support hat der Scanner am ersten Tag erfasst und mit 85 % Passung markiert. Am 27.11.2026 habe ich die automatische Suche pausiert.

Für dieses Modul habe ich den Prototyp zu einer eigenständigen Webanwendung weiterentwickelt. Sie läuft ohne Claude auf einem eigenen Server mit PHP und MySQL. Die Oberfläche habe ich zuerst bewusst unverändert übernommen, weil sie sich im Alltag bewährt hat. Danach habe ich sie nach eigenen Prüfungen und einem Usertest überarbeitet (siehe «Designprozess»). Neu gebaut sind Backend, Datenbank, Scanner und die Anbindung des Frontends.

### Meine Rolle und die Rolle der KI

Ich habe mit KI gearbeitet, wie im Workshop AI-Coding besprochen. Die Arbeitsteilung war klar: Ich habe festgelegt, was gebaut wird und warum. Claude hat den Code nach meinen Vorgaben geschrieben. Ich habe jedes Ergebnis geprüft und freigegeben oder zurückgewiesen.

Von mir stammen:
- **Idee und Konzept:** das Problem, die Fragestellung und der Umfang
- **Bewertungsregeln:** Pensum, Arbeitsweg, passende und ausgeschlossene Stellentypen, die Schwelle für «Lohnt sich». Diese Regeln habe ich während der Nutzung mehrmals angepasst.
- **Auswahl der 39 Quellen:** welche Firmen und Jobportale beobachtet werden
- **Gestaltung:** vier Designs und die Gründe für jeden Wechsel, Farbrollen, Platzierung und Text des Hauptbuttons
- **Entscheidungen zum Umbau:** siehe Tabelle unten
- **Datenschutz:** was öffentlich sichtbar sein darf und was nicht
- **Prüfung im Alltag:** vier Wochen echte Nutzung, aus der die meisten Verbesserungen kamen

### Entscheidungen

| Frage | Optionen | Entscheid und Begründung |
|---|---|---|
| Artefakt behalten oder Website bauen? | Claude-Artefakt, Website mit PHP und MySQL | Website: Sie läuft ohne Claude-Konto, ist öffentlich erreichbar und hat eine eigene Datenbank. |
| Oberfläche neu schreiben? | neu schreiben, übernehmen | Übernehmen mit Adapter: Die Oberfläche hat sich im Alltag bewährt. Ein Neubau hätte Funktionen gefährdet. |
| Echte oder erfundene Daten? | Beispieldaten, meine echten Daten | Echte Daten aus vier Wochen Nutzung, weil sie zeigen, wie das Tool wirklich gebraucht wurde |
| Bewerbung schreiben für Besucher? | KI-Schnittstelle, Vorlage | Vorlage im Demo-Modus: Bei einer KI-Schnittstelle würde jeder Klick eines Besuchers Kosten auf meinem Konto auslösen. |
| Was dürfen Besucher ändern? | nichts, alles, nur für sich | Nur für sich: Sie können alles ausprobieren, meine Daten bleiben unverändert. |
| Wie werden 39 verschiedene Seiten gelesen? | eigener Code pro Seite, Linkmuster in der Datenbank | Linkmuster: Eine neue Quelle braucht nur einen Eintrag in der Datenbank, keinen neuen Code. |
| Stellen schliessen, wenn eine Seite leer ist? | sofort, nie, nach einer Frist | Nach 14 Tagen: Eine leere Seite kann ein Lesefehler sein, deshalb nicht sofort. Ohne Frist stand aber eine abgelaufene Stelle wochenlang zuoberst. |

### Projektverlauf

| Datum | Schritt |
|---|---|
| 30.10.2026 | Erste Version «Job Watch» im Design «Universe», automatische Suche montags und donnerstags um 07:51. Der erste Lauf nimmt 122 Stellen auf. |
| 30.10.2026 | Button «Jetzt Jobportale prüfen»: jobs.ch wird im Browser geprüft. |
| 31.10.2026 | Indeed kommt als Quelle dazu. |
| 01.11.2026 | Studierendenportale (BFH, Uni Bern) und Button «Bewerbung schreiben» mit Entwürfen in Figma |
| 03.11.2026 | Pensum von 50 bis 70 % auf 50 bis 80 % erweitert. Neuer Name «Job Scanner», Design Pastell auf Salbei. |
| 07.11.2026 | Neue Quellen: berner-stellen.ch, BLS, BKW, BFH, ewb, Visana, PHBern, öffentliche Verwaltung |
| 02.11. bis 23.11.2026 | acht automatische Läufe, vier Bewerbungsentwürfe |
| 27.11.2026 | Automatische Suche pausiert: Ich war bereits im Bewerbungsprozess und habe an diesem Tag die Zusage bekommen. |
| 01.12.2026 | Umbau zur eigenständigen Anwendung: Datenbank, PHP-API, Scanner mit Parsern für drei Quellentypen, Import der echten Daten, automatische Tests |
| 01.12.2026 | Erste UX-Prüfung: Kontraste, Sprache, Tabs auf dem Handy, Rückmeldung nach dem Prüflauf, Demo-Hinweis |
| 02.12.2026 | Zweite UX-Prüfung: Erklärung für Erstbesucher, beschriftete Passung, getrennte Farbrollen, Button «Jobjagd starten», Wartehinweis während des Laufs |
| 02.12.2026 | Online bei alwaysdata (gratis, PHP 8.5, MariaDB, https). Erster echter Lauf auf dem Server, danach zwei Korrekturen (siehe «Schwierigkeiten»). |
| 14.12.2026 | Responsive geprüft und korrigiert |
| 27.12.2026 | Usertest mit zwei Personen ausgewertet, sechs Anpassungen umgesetzt (siehe «Usertest»). Layout für breite Bildschirme. |

### Wirkung

| Was | Anzahl |
|---|---|
| beobachtete Quellen | 39 (32 Arbeitgeber, 7 Jobportale) |
| geprüfte Inserate | ca. 7'500 (inklusive Doppelte zwischen Quellen) |
| in die Liste aufgenommen | 433 |
| davon «Lohnt sich» | 29 |
| von mir archiviert | 81 |
| als geschlossen erkannt | 92 |
| als «Beworben» markiert | 8 |
| Bewerbungsentwürfe | 4 |

## Funktionen

- **Fünf Ansichten:** Lohnt sich, Neue Stellen, Offen, Beworben, Archiviert
- **Bewertung jeder Stelle:** Passung in Prozent, Arbeitsweg ab Bern-Bümpliz, Pensum, Befristung
- **Automatische Prüfung** montags und donnerstags sowie per Button «Jobjagd starten». Eingerichtet sind 26 Quellen. Wie viele davon der Server tatsächlich lesen darf, steht unter «Grenzen».
- **Beworben und Archivieren** mit Rückgängig-Funktion
- **Bewerbung schreiben:** Entwurf eines Motivationsschreibens, als PDF speicherbar (Demo-Modus)
- **Besucherschutz:** Wer nicht angemeldet ist, kann alles ausprobieren. Ein Hinweis erklärt, dass Änderungen nur in der eigenen Sitzung bleiben und die Daten nicht verändern.

## Architektur

```mermaid
flowchart LR
  subgraph Browser
    UI[index.html<br>Oberfläche]
    SHIM[js/claude-shim.js<br>Adapter]
  end
  subgraph Server["Server (PHP 8)"]
    API[api/*.php<br>REST-API]
    SCAN[scanner/<br>Scanner, Parser, Matcher]
    CRON[Cronjob<br>Mo + Do 07:51]
  end
  DB[(MySQL)]
  WEB[Jobseiten<br>jobagent.ch, jobs.ch,<br>Workday, ...]

  UI --> SHIM -->|fetch JSON| API
  API --> DB
  UI -->|Button| SHIM -->|POST scan.php| SCAN
  CRON --> SCAN
  SCAN -->|cURL| WEB
  SCAN --> DB
```

**Warum ein Adapter?** Die Oberfläche wurde für Claude geschrieben und spricht mit `window.claude` (Datenbank und Prüfläufe). Statt diesen Code umzuschreiben, stellt `js/claude-shim.js` genau diese Schnittstelle nach und leitet alle Aufrufe an die eigene PHP-API weiter. Für den Umbau kamen in `index.html` dadurch nur zwei Zeilen dazu. Die späteren Änderungen dort betreffen Gestaltung und Bedienung. Backend und Frontend sind sauber getrennt.

### Datenmodell

```mermaid
erDiagram
  companies ||--o{ jobs : "hat"
  companies {
    varchar id PK
    varchar name
    text jobs_url "eine oder mehrere Adressen"
    varchar source_type "jobagent, links, workday, manual"
    varchar link_pattern "Regex für Stellenlinks"
    tinyint baseline_done
    datetime last_checked
  }
  jobs {
    varchar id PK "quelle--stellenid"
    varchar company_id FK
    varchar title
    enum status "open, closed"
    tinyint match "Passung 0 bis 100"
    tinyint apply "Lohnt sich"
    text note "Begründung der Bewertung"
    date first_seen
    tinyint applied
    tinyint dismissed
  }
  scan_runs {
    int id PK
    datetime started_at
    varchar trigger_by "cron, button"
    text summary
  }
```

### Ablauf eines Scanner-Laufs

1. Jobseite abrufen (`Http.php`, mit Pause zwischen Anfragen)
2. Stellen herauslesen (`Parsers.php`): Links nach Muster, bei Workday über die JSON-Schnittstelle mit Blättern
3. Nur Stellen aus IT, Digital und Kommunikation behalten (`Matcher::isRelevant`)
4. Neue Stellen bewerten (`Matcher::rate`) und speichern
5. Stellen, die nicht mehr auf der Seite stehen, auf «geschlossen» setzen
6. Wenn eine Seite plötzlich gar keine Stellen mehr liefert, nicht sofort schliessen: Das ist eher ein Lesefehler als «alle Stellen weg». Erst nach 14 Tagen ohne Fund schliessen die Stellen (Jobbörsen: 30 Tage). Gesperrte Quellen sind ausgenommen.

### Bewertungsregeln

| Regel | Wert |
|---|---|
| Pensum | Spanne muss sich mit 50 bis 80 % überschneiden |
| Arbeitsweg | höchstens ca. 60 Min. ab Bern-Bümpliz (ÖV). In der Claude-Version durfte es mit Direktzug bis ca. 80 Min. sein, deshalb erscheinen einzelne übernommene Stellen mit längerem Weg. |
| Passende Stellentypen | Testing/QA, Barrierefreiheit, Web/Content, Kommunikation, Marketingkoordination, Product Owner, Business Analyse, UX |
| Ausschluss | Senior- und Leitungsstellen, technischer ICT-Support, Handwerk, Entwicklung |
| «Lohnt sich» | ab 60 % Passung, Pensum passt, keine Senior-Stelle |

Jede Bewertung speichert ihre Begründung, zum Beispiel «Passt: Web/Content · Pensum passt · ca. 15 Min. Arbeitsweg».

## Technologien

| Technologie | Einsatz |
|---|---|
| HTML, CSS, JavaScript | Oberfläche, Adapter zur API |
| PHP 8 | REST-API, Scanner, Login, Bewerbungsseite |
| MySQL / MariaDB | Quellen, Stellen, Scanner-Läufe |
| Externe Schnittstellen | Workday-API (Swisscom), HTML-Seiten per cURL |
| Cronjob | automatische Prüfung zweimal pro Woche |
| Git, GitHub | Versionierung |

## Projektstruktur

```
index.html              Oberfläche (aus der Claude-Version übernommen)
js/claude-shim.js       Adapter: window.claude → PHP-API
api/
  lib/bootstrap.php     Konfiguration, Datenbank, Session, JSON
  lib/mapping.php       Datenbankzeilen ↔ Feldnamen des Frontends
  companies.php         GET Quellen
  jobs.php              GET Stellen, PATCH beworben/archiviert
  scan.php              POST Scanner starten
  bewerbung.php         POST Bewerbungsentwurf anlegen
  config.sample.php     Vorlage für die Zugangsdaten
scanner/
  Scanner.php           Ablauf eines Laufs
  Parsers.php           Stellen aus HTML und JSON lesen
  Matcher.php           Relevanz, Passung, Begründung
  Http.php              Abruf mit cURL
  run.php               Start per Cronjob
bewerbung.php           Seite mit dem Bewerbungsentwurf
login.php               Besitzer-Modus
db/
  schema.sql            Tabellen
  seed_companies.sql    die 39 Quellen
  import.php            Übernahme der Stellen aus der Claude-Version
tests/run.php           automatische Tests
docs/img/               Screenshots
```

## Installation

**Voraussetzungen:** PHP 8.1 oder neuer mit `pdo_mysql`, `curl` und `dom`, dazu MySQL oder MariaDB.

1. Repository auf den Server kopieren.
2. Datenbank anlegen und Tabellen erstellen:
   ```
   mysql -u USER -p DATENBANK < db/schema.sql
   mysql -u USER -p DATENBANK < db/seed_companies.sql
   ```
3. `api/config.sample.php` als `api/config.php` kopieren und Zugangsdaten eintragen. Passwort für den Besitzer-Modus als Hash erzeugen:
   ```
   php -r "echo password_hash('meinpasswort', PASSWORD_DEFAULT);"
   ```
4. Cronjob einrichten (Montag und Donnerstag, 07:51):
   ```
   51 7 * * 1,4 php /pfad/zu/job-scanner/scanner/run.php
   ```
5. Optional: Stellen aus der Claude-Version übernehmen. Die Exportdateien enthalten persönliche Daten und liegen deshalb nicht im Repository.
   ```
   php db/import.php
   ```

**Kurzweg:** `php bin/setup.php [Ordner mit Importdateien]` erledigt die Schritte 2, 3 und 5 in einem Durchgang. Es fragt die Passwörter unsichtbar ab, schreibt `api/config.php` mit Rechten 600 und legt Tabellen, Quellen und die übernommenen Stellen an. Die Datei `.htaccess` sperrt interne Ordner wie `db/`, `scanner/` und `tests/` für Zugriffe von aussen.

Lokal testen: `php -S localhost:8000` im Projektordner, dann `http://localhost:8000` öffnen.

## Tests

```
php tests/run.php                # Parser und Bewertung
TEST_DB=1 php tests/run.php      # zusätzlich Scanner mit Testdatenbank
```

36 Tests prüfen unter anderem:
- Linkmuster aller Quellen gegen nachgebaute Ausschnitte der echten Seiten
- Pensum, Arbeitsweg, Senior-Erkennung und «Lohnt sich»
- Scanner: erster Lauf ohne «neu», neue und verschwundene Stellen, «beworben» bleibt unangetastet
- Workday: Blättern über mehrere Abfragen
- Schutz vor einer leeren Seite, die sonst alle Stellen schliessen würde. Nach 14 Tagen schliessen sie, bei gesperrten Quellen nicht.
- Verlinkte Karten: Nur die Überschrift wird zum Titel

## Datenschutz und Sicherheit

- Zugangsdaten stehen nur in `api/config.php`, die in `.gitignore` steht.
- Alle Datenbankabfragen laufen über Prepared Statements. Spaltennamen für Änderungen kommen nur aus einer festen Liste.
- Besucher können meine Daten nicht ändern. «Beworben», «Archivieren» und «Bewerbung schreiben» landen nur in ihrer eigenen Sitzung. Einzig «Jobjagd starten» schreibt neu gefundene Stellen in die Datenbank, wie der automatische Lauf.
- Besucher sehen keine persönlichen Inhalte: Bewerbungstexte, Begründungen der Bewertung und Links zu privaten Entwürfen liefert die API nur nach dem Login aus.
- Den Scanner-Button dürfen Besucher höchstens alle 10 Minuten auslösen, damit die Jobseiten nicht überlastet werden.
- Der Scanner meldet sich mit eigenem User-Agent und wartet zwei Sekunden zwischen den Anfragen.
- Die Exportdateien mit meinen Bewerbungen liegen nicht im Repository.

## Designprozess

Das Design hat sich während der eigenen Nutzung und nach dem Usertest in vier Schritten entwickelt. Die Oberfläche war anfangs englisch und wurde mit dem dritten Design ganz auf Deutsch umgestellt.

| 1. «Universe» | 2. Grün und minimal | 3. Pastell auf Salbei | 4. Weniger Text, ganze Breite (aktuell) |
|---|---|---|---|
| ![Design 1](docs/img/design-1-universe.png) | ![Design 2](docs/img/design-2-gruen-minimalismus.png) | ![Design 3](docs/img/design-3-pastell-mobile.png) | ![Design 4](docs/img/design-4-breit-mobile.png) |

- **Universe:** dunkler Weltraum mit Sternen. Firmen in Gold, Stellentitel in Hellblau, neue Stellen in Pink, Bewerbungs-Button in Gelb. Die vielen Farben und der Sternenhintergrund haben mich bei der Arbeit abgelenkt.
- **Grün und minimal:** gleicher Aufbau, dunkler Grund, Grün als einzige Akzentfarbe. Ich wollte es ruhiger und minimalistischer haben und die Bedienung überarbeiten, damit die Anwendung professioneller wirkt.
- **Pastell auf Salbei:** Zuerst heller Salbei mit weissen Karten, dann dunkler Salbeigrund mit hellen Pastellkarten. Jeder Tab hat eine eigene Pastellfarbe, die als Rand der Karten wiederkommt. Lavendel nur für den Bewerbungs-Button, Pfirsich für neue Stellen. Aus «Job Watch» wurde «Job Scanner».
- **Weniger Text, ganze Breite:** gleiche Farben, neuer Aufbau. Nach dem Usertest habe ich den Kopfbereich auf einen Satz gekürzt. Auf breiten Bildschirmen stehen die Stellen in zwei oder drei Spalten.

**Der farbige Rand links an den Karten** ist bewusst gesetzt. Er zeigt die Farbe des aktiven Tabs, bei neuen Stellen ist er breiter und orange. Man sieht also an jeder Karte, in welcher Ansicht man ist und was neu ist. Design-Prüfwerkzeuge wie [Impeccable](https://impeccable.style/) melden solche Seitenränder als typisches Muster von KI-Designs. Hier trägt der Rand aber eine Bedeutung und bleibt deshalb.

**Überarbeitung nach einer UX-Prüfung (01.12.2026)**, angelehnt an die Kriterien von Impeccable:
- Alle Textfarben bestehen den WCAG-Kontrast AA (mindestens 4.5:1, schwächster Wert 4.95:1).
- Sprache `de-CH` im HTML gesetzt, damit Screenreader deutsch vorlesen.
- Tabs auf dem Handy auf 44 px Höhe vergrössert, Zahl unter der Beschriftung, damit alle fünf ohne Abschneiden Platz haben.
- Rückmeldung nach «Jobjagd starten», zum Beispiel «24 Quellen geprüft, 3 neue Stellen».
- Hinweis für Besucher, dass ihre Änderungen nur für sie gelten.
- Kurze Erklärung unter dem Titel, was das Tool macht. Dazu aufklappbar «So liest du die Liste». Wer die Seite zum ersten Mal sieht, versteht so «Lohnt sich», die Passung und den Arbeitsweg.
- Die Passung heisst jetzt «Passt zu 80 %» statt «✓ 80 %». Vorher liess sie sich mit dem Pensum (zum Beispiel «100 %») verwechseln.
- Klare Farbrollen: Pfirsich steht nur noch für «Neu». Der Button «Jobjagd starten» (vorher «Jetzt Jobportale prüfen») steht jetzt unter dem Titel, in kräftigem Violett mit weisser Schrift (Kontrast 5.2:1), damit die wichtigste Aktion nicht wie eine neue Stelle aussieht.
- Texte für die Website angepasst: Rückmeldungen und leere Ansichten verweisen nicht mehr auf Claude oder Figma, sondern auf das, was auf der Website passiert.
- Während der Jobjagd steht «Jobjagd läuft…» und ein Hinweis, dass der Lauf ein bis zwei Minuten dauert. Vorher stand nur «Startet…». Es war unklar, ob etwas passiert.
- Fusszeile mit Link zum Code auf GitHub, eigenes Favicon und eine Seitenbeschreibung.

Weitere Entscheidungen zur Bedienung:
- Grosse Klickflächen (mindestens 44 px) für das Handy
- Responsive geprüft auf 320, 375, 768, 1024 und 1440 px (14.12.2026): kein horizontales Scrollen. Lange Jobtitel trennen nach Silben statt mitten im Wort. Auf sehr schmalen Handys (bis 380 px) steht «Beworben» unter dem Titel, damit der Titel die volle Breite hat. Die Login-Seite war auf 320 px breiter als der Bildschirm und passt jetzt. Zwischen 521 und 720 px war der Tab «Archiviert» abgeschnitten, dort stehen jetzt kürzere Tab-Namen (27.12.2026).
- Breite Bildschirme: Zuerst stand alles in einer schmalen Spalte in der Mitte, links und rechts blieb viel Platz leer. Ab 900 px nutzt die Seite die ganze Breite. Die Stellen stehen in zwei Spalten, ab 1400 px in drei. So sind mehr Stellen auf einen Blick sichtbar.
- Weniger Text im Kopfbereich: Nach dem Usertest hatte ich zuerst mehr erklärt. Das wirkte überfordernd und vieles stand doppelt da. Jetzt sagt ein einziger Satz, was das Tool macht. Dauer, Demo-Hinweis und Regeln erscheinen erst, wenn man sie braucht: beim Klick auf den Button oder unter «So liest du die Liste».
- Handy: Der Titel steht mittig, darunter links der Button und rechts daneben die letzte Prüfung. Der erklärende Satz steht klein auf einer Zeile direkt unter dem Titel. Vorher war er fast so auffällig wie der Titel.
- «Archivieren» statt «Entfernen», mit Rückgängig, weil nichts verloren gehen soll
- Leere Ansichten erklären den Grund und bieten einen nächsten Schritt an

![Bewerbungsentwurf im Demo-Modus](docs/img/bewerbung-demo.png)

## Usertest

Im Dezember 2026 haben zwei Personen fünf Aufgaben im Demo-Modus gelöst. Danach beantworteten sie drei Nachfragen. Die ausgefüllten Protokolle stehen im [PDF zum Usertest](docs/usertest.pdf) (5 Seiten, gestaltet in Figma), Aufgaben und Ergebnisse zusätzlich in [docs/usertest.md](docs/usertest.md).

| Aufgabe | Person 1 (Lehrerin) | Person 2 (Software-Entwickler) |
|---|---|---|
| 1. Verstehen, was die Seite macht | ja | ja |
| 2. Die passendste Stelle finden | ja | ja |
| 3. Als beworben markieren und rückgängig machen | teilweise | ja |
| 4. Nach neuen Stellen suchen | teilweise | ja |
| 5. Bewerbungsentwurf als PDF speichern | ja | ja |
| Verständlichkeit, 1 (gar nicht) bis 5 (sehr) | 3 | 4 |

**Was der Test gezeigt hat:** Person 2 hat alles sofort verstanden. Person 1 war beim Suchen nach neuen Stellen unsicher, weil nicht klar war, was hinter «Jobjagd starten» alles passiert. Den Hinweis auf Figma beim Bewerbungsentwurf verstand sie nicht, weil sie Figma nicht kennt.

| Beobachtung | Quelle | Anpassung |
|---|---|---|
| Unklar, was hinter «Jobjagd starten» passiert | Usertest, Person 1 | Ein kurzer Satz direkt unter dem Titel sagt jetzt, was das Tool macht. Nach dem Klick erscheint daneben die Dauer. Was die Buttons auslösen, steht unter «So liest du die Liste». |
| Hinweis auf Figma nicht verständlich | Usertest, Person 1 | Neuer Hinweis ohne Figma: Der Brief entsteht aus einer Vorlage, lässt sich als PDF speichern und wird nicht verschickt. |
| Jobtitel klebt mit Ort und Anstellungsart zusammen | eigene Prüfung | Ist eine ganze Karte verlinkt, liest der Scanner nur die Überschrift. |
| «Rückgängig» verschwindet nach 5 Sekunden | eigene Prüfung | 12 Sekunden sichtbar, mit Pause bei Maus oder Fokus |
| Entwurf beginnt mit «Bewerbung als Studentenjob als …» | eigene Prüfung | Neu: «Bewerbung: …» |
| Eine abgelaufene Stelle steht zuoberst | eigene Prüfung | Stellen schliessen, wenn sie 14 Tage lang nicht mehr gefunden wurden. |

**Grenzen des Tests:** Zwei Personen zeigen Hürden, beweisen aber nichts. Die Zeit pro Aufgabe habe ich nicht gemessen und nicht zu jeder Aufgabe Notizen gemacht. Die Anpassungen kamen nach dem Test und wurden nicht nochmals getestet.

## Feedback und Reflexion

### Coaching

Das Coaching fand vor Ort statt. Die Idee kam gut an. Dazu gab es drei Hinweise:

| Hinweis aus dem Coaching | Im Projekt |
|---|---|
| Datenbanken einbauen | Eigene MySQL-Datenbank mit Quellen, Stellen und Scanner-Läufen (siehe «Datenmodell») |
| Automatismen einbauen | Der Scanner läuft montags und donnerstags von selbst, bewertet neue Stellen und schliesst verschwundene. |
| Gut überlegen, welche Jobs ich will und welche in Frage kommen | Feste Regeln für Pensum, Arbeitsweg und Stellentyp (siehe «Bewertungsregeln») |

**Meine Reflexion:** Der dritte Hinweis hat mich am längsten beschäftigt. Ich habe mir viele Gedanken gemacht: Wie weit darf der Weg sein? Wie gut ist die Zugverbindung? Welches Pensum, welcher Ort? Marketing oder IT? Am Ende wollte ich zu vieles gleichzeitig. Deshalb kamen ziemlich viele Stellen gar nicht erst in Frage.

### Mitstudierende

Das Feedback der Mitstudierenden war mündlich und sehr positiv. Sie fanden vor allem gut, dass der Job Scanner viel Zeit spart, weil man die Stellen nicht mehr selbst zusammensuchen muss.

**Meine Reflexion:** Ganz ohne eigenes Suchen geht es trotzdem nicht. Manche Webseiten blockieren automatische Abfragen. Diese Seiten muss ich weiterhin selbst durchschauen (siehe «Grenzen»).

## Vom Claude-Artefakt zur Website

Ein Claude-Artefakt verhält sich technisch anders als eine normale Website. Vieles, was Claude im Hintergrund erledigt hat, muss die Website selbst lösen oder fällt weg.

| Bereich | In Claude | Auf der Website | Folge |
|---|---|---|---|
| Datenbank | eingebaut über `window.claude.use("db")`, Änderungen erscheinen sofort | eigene MySQL-Datenbank mit PHP-API | Die Seite fragt alle 60 Sekunden neue Daten ab statt in Echtzeit. |
| Zugriff | nur ich sehe das Artefakt, angemeldet über mein Claude-Konto | öffentlich im Internet | Login für mich, Demo-Modus für Besucher, Sperre gegen zu häufige Prüfläufe |
| Buttons | starten geplante Aufgaben in Claude Code | starten PHP-Skripte auf dem Server | Prüflauf und Bewerbung mussten neu programmiert werden. |
| Jobseiten lesen | Claude liest jede Seite, auch solche, die ihre Liste erst per JavaScript aufbauen. jobs.ch und Indeed liefen im echten Browser auf meinem Computer. | PHP holt vom Server aus nur das fertige HTML oder JSON ab | 13 von 39 Quellen haben keine lesbare Liste. Viele weitere sperren Anfragen vom Server (siehe «Grenzen»). Ändert eine Seite ihren Aufbau, braucht es ein neues Linkmuster. |
| Bewertung | Claude vergleicht jede Stelle mit meinem CV und meinen Zeugnissen | feste Regeln im PHP-Code (Stellentitel, Pensum, Arbeitsweg) | Die Passung ist weniger fein. Eine Anbindung an eine KI-Schnittstelle wäre möglich, kostet aber pro Stelle Geld. |
| Bewerbung schreiben | Claude schreibt einen persönlichen Entwurf in Figma | Demo-Vorlage als Briefseite, als PDF speicherbar | Kein persönlicher Text, dafür keine Kosten pro Klick |
| Benachrichtigung | Claude schickt mir eine Nachricht, wenn etwas Neues da ist | keine | Neue Stellen sieht man nur auf der Seite. |
| Betrieb | Claude stellt alles bereit, kein Server nötig | Hosting, Datenbank, Cronjob, Deployment und https muss ich selbst einrichten | Zugangsdaten stehen in `api/config.php`, die nicht auf GitHub landet. |

### Agent oder Automatisierung?

Beide Versionen laufen von selbst, montags und donnerstags um 07:51. Trotzdem sind sie grundverschieden:

| | Claude-Version | Website (PHP) |
|---|---|---|
| Wer startet den Lauf? | geplante Aufgabe in Claude | Cronjob auf dem Server |
| Wer entscheidet, wie eine Seite gelesen wird? | Claude, jedes Mal neu. Bei gesperrten Portalen wechselte er auf den Browser. | fester Code mit einem Linkmuster pro Quelle |
| Wie wird bewertet? | Claude liest das Inserat und vergleicht es mit meinem CV | Stichworte im Titel nach festen Regeln |
| Art | **Agent:** bekommt ein Ziel und wählt die Schritte selbst | **Automatisierung:** führt immer dieselben Schritte aus |

Die Website ist dadurch günstiger, schneller und vorhersehbar. Dafür kann sie nicht auf Unerwartetes reagieren. Ein Agent auf der Website wäre möglich, bräuchte aber eine KI-Schnittstelle mit Kosten pro Lauf.

## Grenzen

- **Viele Seiten sperren den Server.** Beim ersten echten Lauf am 02.12.2026 konnte der Server nur 5 der 26 eingerichteten Quellen lesen: Bedag, jobs.ch, kampajobs, M&S Software und Wistar. jobagent.ch (18 Arbeitgeber) und berner-stellen.ch antworten mit HTTP 403 (Zugriff verweigert), Swisscom mit HTTP 429 (zu viele Anfragen). Liip hat seine Seite umgebaut. Eine Sperre umgehe ich bewusst nicht, zum Beispiel mit einem gefälschten Browser-Kennzeichen: Die Betreiber haben entschieden, dass sie keine automatischen Abrufe wollen. Der Scanner meldet jede gesperrte Quelle mit Namen. Ihre bisherigen Stellen bleiben sichtbar.
- **13 von 39 Quellen werden nicht automatisch geprüft.** Die Mobiliar, die Post und univativ laden ihre Stellen erst per JavaScript. Das kann ein PHP-Skript auf einem normalen Webhosting nicht ausführen. Indeed, die Portale von Bund und Kanton, die Studijobs, SBB und einige weitere Quellen haben keine feste Liste. In der Claude-Version hat Claude diese Seiten im Browser geprüft. Ihre bisherigen Stellen sind weiterhin sichtbar.
- **Die Bewertung liest nur den Titel.** Die Claude-Version hat die Inserate gelesen und mit meinem CV verglichen. Der PHP-Scanner bewertet nach Stichworten im Titel, Ort und Pensum. Die übernommenen Bewertungen aus der Claude-Version bleiben erhalten.
- **Bewerbung schreiben** erzeugt im Demo-Modus einen Entwurf aus einer Vorlage statt eines individuellen Schreibens.

## Ausblick: Anbindung an Figma

In der Claude-Version landeten Bewerbungsentwürfe direkt in Figma. Die Website kann das nicht selbst, weil die REST-API von Figma nur Daten liest und keine Elemente anlegt. Möglich wäre ein eigenes Figma-Plugin (HTML und JavaScript): Es holt die Bewerbungstexte über die PHP-API des Job Scanners ab und füllt damit eine Brief- und CV-Vorlage in Figma. Für persönliche Texte statt einer Vorlage bräuchte es zusätzlich eine KI-Schnittstelle, die pro Bewerbung Kosten verursacht. Darauf habe ich für dieses Modul verzichtet.

## Schwierigkeiten

### In der Claude-Version

- **Gesperrte Jobportale:** jobs.ch ignorierte beim automatischen Abrufen die Suchfilter. Indeed zeigte bei schnellen Suchen eine Prüfseite. Die Lösung war eine zweite Aufgabe, die diese Portale im echten Browser auf meinem Computer prüft, mit Pausen und höchstens 8 Suchseiten.
- **Listen per JavaScript:** BFH Studentjobs, Uni Bern und die Verwaltungsportale bauen ihre Listen erst im Browser auf. Auch sie liefen über den Browser.
- **Seiten ohne lesbare Liste:** Für einige Firmen brauchte es Umwege, etwa jobagent.ch-Listen, Sitemaps oder JSON-Daten.
- **Zu lockere Bewertung:** Die Regeln für «Lohnt sich» wurden verschärft: Ausbildung zuerst prüfen, kein technischer ICT-Support, Passung mindestens 60 %.
- **Nichts erfinden:** Für die Bewerbungsentwürfe bekam die KI eine feste Liste meiner Fakten aus CV und Zeugnissen.

### Beim Umbau

- **Abhängigkeit von Claude:** Die Oberfläche funktionierte nur innerhalb von Claude. Die Lösung war der Adapter `claude-shim.js`, der dieselbe Schnittstelle nachbildet.
- **Jede Jobseite ist anders aufgebaut:** Statt für jede Seite eigenen Code zu schreiben, speichert die Datenbank pro Quelle ein Linkmuster. Ein einziger Parser deckt so 25 Quellen ab.
- **Swisscom liefert nur 20 Stellen pro Abfrage:** Ohne Blättern hätte der Scanner 17 offene Stellen fälschlich geschlossen. Ein Test prüft das jetzt.
- **IDs mussten genau passen:** Damit übernommene Stellen nicht doppelt erscheinen, muss jede ID exakt der Claude-Version entsprechen, inklusive Gross- und Kleinschreibung.
- **Zu viele Stellen:** Ohne Filter hätte der Scanner auch Elektriker und Monteure gespeichert. Der Relevanzfilter beschränkt ihn wie das Original auf IT, Digital und Kommunikation.

### Beim ersten echten Lauf (02.12.2026)

- **Lokal getestet ist nicht live getestet:** Die Tests liefen mit nachgebauten Seiten. Erst auf dem Server zeigte sich, dass die meisten Jobseiten Anfragen von dort sperren.
- **Jobbörsen schlossen zu viel:** Der Scanner setzte 46 ältere Stellen von jobs.ch und kampajobs auf «geschlossen», nur weil sie nicht mehr auf den ersten Suchseiten standen. Eine Jobbörse zeigt aber nur die neusten Treffer. Neu schliesst eine Stelle bei Jobbörsen erst, wenn sie 30 Tage lang nicht mehr aufgetaucht ist. Ein Skript hat die 46 Stellen wieder geöffnet, zwei neue Tests sichern die Regel.
- **PHP 8.5 auf dem Server:** Eine veraltete Funktion (`curl_close`) erzeugte einen Hinweis, der im Web die JSON-Antworten zerstört hätte. Die Funktion ist entfernt. Im Web gibt PHP keine Hinweise mehr aus.
- **Daten sicher übertragen:** Die übernommenen Stellen enthalten persönliche Daten und gehören nicht ins öffentliche Repository. Sie liegen auf dem Server ausserhalb des Webordners, `.htaccess` sperrt zusätzlich `db/`, `scanner/`, `tests/` und `bin/`.

## Learnings

In diesem Projekt habe ich viel gelernt: über Webentwicklung, über die Arbeit mit KI und über meine eigene Stellensuche.

**Über Webentwicklung**
- Ein Prototyp in Claude und eine öffentliche Website sind zwei verschiedene Dinge. Sobald andere Menschen die Seite sehen, braucht es Login, Schutz meiner Daten und Regeln, was Besucher dürfen.
- Kosten gehören zur Architektur. Eine KI-Schnittstelle hinter einem öffentlichen Button kann jeder auslösen, bezahlen müsste ich. Deshalb der Demo-Modus.
- Zugangsdaten gehören nie ins Repository. Dafür gibt es eine Vorlage (`config.sample.php`) und die echte Datei bleibt auf dem Server.
- Mit einem eigenen Branch für den Umbau blieb das Original auf `main` unverändert, bis der Umbau fertig war.
- Ein Hosting braucht mehr als Code: Datenbank, Cronjob, https und Zugang zum Konto. Schon eine Zwei-Faktor-Anmeldung auf einem alten Handy kann das Online-Stellen aufhalten.

- Was für mich selbstverständlich ist, ist es für andere nicht. Ich kenne Figma und weiss, was mein Button auslöst. Im Usertest war genau das unklar.

**Über KI-Werkzeuge**
- Die KI hält sich nur an Regeln, die ich ausdrücklich aufschreibe. Deshalb stand in jeder Anweisung eine feste Liste meiner Fakten.
- Ein Prototyp in einem KI-Tool ist schnell gebaut, macht aber abhängig. Den Schritt zur eigenen Infrastruktur sollte man früh einplanen.
- Ein Claude-Artefakt verhält sich technisch anders als eine Website. Datenbank, Zugriffsschutz, Hintergrundaufgaben und das Lesen fremder Seiten übernimmt Claude. Auf dem Web muss ich all das selbst bauen (siehe «Vom Claude-Artefakt zur Website»).
- Automatisch heisst nicht intelligent. Ein Cronjob startet den Scanner zuverlässig, entscheidet aber nichts. Ein Agent plant seine Schritte selbst. Meine Claude-Version war ein Agent, die Website ist eine Automatisierung.
- Mit KI zu bauen heisst nicht, weniger zu denken. Ich musste genau beschreiben, was ich will, Ergebnisse prüfen und oft sagen, was falsch ist. Je klarer meine Vorgaben waren, desto besser wurde das Ergebnis.
- Jede Annahme prüfen, besonders bei fremden Seiten und Schnittstellen.

**Über Automatisierung**
- Ein Lauf kann scheitern, ohne dass ich es merke. Deshalb meldet jeder Lauf, welche Quellen er nicht durchsucht hat.
- Viele Jobseiten sperren automatisches Abrufen oder laden ihre Stellen per JavaScript. Für jede Quelle braucht es einen eigenen Weg.
- Ein Datenmodell, das Konfiguration enthält (Linkmuster pro Quelle), ist flexibler als Code pro Webseite.
- Automatische Tests haben Fehler gefunden, bevor sie echte Daten verändert hätten. Trotzdem zeigt erst der echte Betrieb, ob fremde Seiten mitspielen.

**Über mich als Nutzerin**
- Ich will klare, strenge Filter und die Kontrolle behalten: Bewerbungen sende ich selbst.
- Meine heutige Stelle ist technischer Support, also genau ein Bereich, den meine strengen Regeln später ausgeschlossen haben. Zu strenge Filter können gute Chancen verstecken.
- Am meisten geholfen hat mir die Passung in Prozent. Statt nach Gefühl zu entscheiden, hatte ich eine Einschätzung von aussen, die jede Stelle nach denselben Regeln bewertet. Ganz objektiv ist sie nicht, denn die Regeln und Fakten stammen von mir.

**Über Stellensuche**
- Ich bin seit April 2026 auf Stellensuche und hatte bis Ende Oktober nur wenige Vorstellungsgespräche. Seit ich den Job Scanner nutze, waren es drei bei drei verschiedenen Firmen. Eine davon hat mir die Stelle gegeben. Ob das am Job Scanner liegt, kann ich nicht sagen.
- Von ca. 7'500 gesehenen Inseraten haben 29 meine Kriterien erfüllt.
- Viele Stellen verlangen ein abgeschlossenes Studium oder Branchenwissen. Die Ausbildung prüfe ich deshalb zuerst.

## Ressourcen

- PHP-Dokumentation: [PDO](https://www.php.net/manual/de/book.pdo.php), [cURL](https://www.php.net/manual/de/book.curl.php), [DOMDocument](https://www.php.net/manual/de/class.domdocument.php)
- [Mermaid](https://mermaid.js.org/) für die Diagramme
- Claude (Anthropic): Prototyp, Code-Entwürfe und Tests, geprüft und angepasst
- Unterlagen und Workshops des Moduls Interaktive Medien V, FHGR

---

Adelina Mezenen · FH Graubünden · Multimedia Production · HS26
