---
title: Handbuch
---

# Handbuch

Handbook legt eine gemeinsame Konvention fest, mit der jede CiviCRM-Erweiterung Anleitungen für ihre Nutzerinnen und Nutzer mitliefern kann. Dazu nimmt die Erweiterung Markdown-Seiten in ihr Verzeichnis `docs/handbook/` auf.

Ist Handbook aktiviert, können Sie diese Anleitungen unter **[Support › Handbuch](civicrm:civicrm/handbook)** lesen und durchsuchen. Wer eine Anleitung schreibt, kann sie auch mit der passenden CiviCRM-Seite verknüpfen. So lässt sich zum Beispiel die Einrichtungshilfe direkt auf der Einstellungsseite öffnen.

![Leseansicht in CiviCRM mit Inhaltsverzeichnis links und Sprungmarken zu den Überschriften rechts](images/reading.png)

- [Eine Seite finden oder alle Handbücher durchsuchen](using.md)
- [Eine Anleitung schreiben und mit einer CiviCRM-Seite verknüpfen](writing-manuals.md)

## Installation

Die unterstützten Versionen von CiviCRM, PHP und Smarty stehen in der Datei `info.xml` der Erweiterung. Laden Sie das Release-Archiv von der [Release-Seite](https://github.com/civico-de/handbook/releases) herunter, entpacken Sie es in das Erweiterungsverzeichnis von CiviCRM und aktivieren Sie die Erweiterung:

```bash
cv ext:enable handbook
```

Ein Git-Checkout enthält kein Verzeichnis `vendor/`. Führen Sie darin `composer install --no-dev` aus, bevor Sie die Erweiterung aktivieren. Ohne `vendor/` meldet der Systemstatus „Handbuch: Programmbibliotheken fehlen“, und die Handbuchseiten zeigen nur einen Hinweis, die Bibliotheken zu installieren. Der Rest der Site funktioniert weiter.

Geben Sie danach jeder Rolle, die die Anleitungen lesen soll, die Berechtigung `access handbook`.

## Erste Schritte

Öffnen Sie das Menü [Support › Handbuch](civicrm:civicrm/handbook). Die Startseite listet jede Anleitung auf Ihrer Site, auch diese.

Um Ihrer eigenen Erweiterung eine Anleitung mitzugeben, legen Sie im Verzeichnis Ihrer Erweiterung die Datei `docs/handbook/index.md` an. Sie ist die Startseite der Anleitung. Beispiel:

```markdown
---
title: Getting started
order: 10
---

# Getting started

The greeter sends a greeting to every new contact.
```

Führen Sie `cv flush` aus, dann erscheint die Seite im Handbuch.
