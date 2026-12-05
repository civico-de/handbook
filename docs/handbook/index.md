---
title: Handbook
---

# Handbook

Looking for instructions while working in CiviCRM? Open **Support › Handbook** to search the manuals on your site. If an extension links a manual page to the screen you’re using, you can open that page directly from the screen.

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

Open the menu Support › Handbook. The start page lists every manual on your site, this one included.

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
