---
title: Handbook
---

# Handbook

Handbook defines a shared convention for publishing user instructions inside CiviCRM. Any extension can adopt it by including Markdown pages in its `docs/handbook/` directory.

On sites with Handbook enabled, readers can browse and search these manuals under **[Support › Handbook](civicrm:civicrm/handbook)**. Authors can also link a page to the screen it explains, so someone configuring an extension can open its setup instructions right there.

![A reader browsing a manual inside CiviCRM, with the contents on the left and links to headings on the right](images/reading.png)

- [Find a page or search across manuals](using.md)
- [Write a manual and link it to a CiviCRM screen](writing-manuals.md)

## Install

The supported CiviCRM, PHP and Smarty versions are listed in the extension's `info.xml`. Download the release archive from the [releases page](https://github.com/civico-de/handbook/releases), unpack it into your CiviCRM extensions directory and enable it:

```bash
cv ext:enable handbook
```

A git checkout has no `vendor/` directory. Run `composer install --no-dev` in it before you enable the extension. Without `vendor/`, System Status reports "Handbook: libraries missing" and the handbook screens only show a notice to install the libraries. The rest of the site keeps working.

Then grant the permission `access handbook` to every role that should read the manuals.

## First steps

Open the menu [Support › Handbook](civicrm:civicrm/handbook). The start page lists every manual on your site, this one included.

To add a manual to your own extension, create `docs/handbook/index.md` in the extension directory. This file is the manual’s landing page. For example:

```markdown
---
title: Getting started
order: 10
---

# Getting started

The greeter sends a greeting to every new contact.
```

Run `cv flush`, and the page appears in the handbook.
