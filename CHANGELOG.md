# Changelog

## [Unreleased]

## [1.1.2] - 2026-12-30

### Fixed

- Relative images with spaces, non-ASCII characters, query strings or fragments load correctly.
- Unreadable pages are excluded from the contents. A missing changelog no longer interrupts the release overview or system checks.
- The table of contents displays sections named “0”.

## [1.1.1] - 2026-12-23

### Fixed

- On a site without the Support menu, Handbook appears as a top-level menu entry instead of not at all.

## [1.1.0] - 2026-12-14

### Added

- Pages link CiviCRM screens with `civicrm:civicrm/admin/job`, built for the CMS the site runs on, and pages of other manuals with `handbook:<manual>/<page>`.

## [1.0.0] - 2026-12-05

### Changed

- The English and German introductions explain how any CiviCRM extension can ship user instructions with Handbook.
- Readers can open the overview, reading guide and authoring guide directly from the menu.

## [0.8.3] - 2026-12-05

### Changed

- Handbook is marked stable in CiviCRM.
- The English and German guides show the reading view and search results, with direct links for readers and manual authors.

## [0.8.2] - 2026-12-04

### Fixed

- Manuals in an extension's original `handbook/` directory still show when it
  has no explicit directory tag and no `docs/handbook/` directory.

## [0.8.1] - 2026-12-02

### Security

- Mermaid 12.4.1, which bundles KaTeX 0.18.10 (GHSA-238p-pmpm-9mq7). Diagrams keep their layout and
  look; the script a page with a diagram loads grows from 3.6 to 5.8 MB.

## [0.8.0] - 2026-12-02

### Added

- A code block in the language `mermaid` is drawn as a diagram, with its source below it under
  "Diagram as text". Mermaid runs in strict mode and loads only on pages with a diagram; a diagram
  with an error stays text with the error above it.

## [0.7.0] - 2026-11-20

### Added

- "What's new" (`civicrm/handbook/whats-new`), linked from the start page, shows the newest release
  of every extension with a changelog, newest first.
- After an extension update, the system status names the updated extensions for two weeks and
  links to "What's new". The first check after installing records the versions without a note.

## [0.6.0] - 2026-11-19

### Added

- An extension's `CHANGELOG.md` shows as the last page of its manual, "Changes". An empty Unreleased
  section is left out, and "On this page" lists only the ten newest versions.

## [0.5.0] - 2026-11-18

### Changed

- **Breaking:** an extension's manual is read from `docs/handbook/` instead of `handbook/`. Move
  the directory (`git mv handbook docs/handbook`) or name it with the `info.xml` tag
  `handbook:dir=handbook`.

### Added

- A manual can have subdirectories. A subdirectory with pages is a section, named after the title
  of its `index.md` or after the directory; that page comes first and its `order` places the
  section. Page ids carry the path, and links resolve relative to the linking page.

## [0.4.0] - 2026-11-15

### Added

- An extension can keep its manual in another directory than `handbook/`, named by the `info.xml`
  tag `handbook:dir=<directory>`.
- Manuals can show SVG images. Every image is served with a sandbox policy, so an SVG's scripts
  never run.
- A poster image linked to an https video file (`.mp4`, `.webm`) plays in place.

## [0.3.0] - 2026-11-14

### Changed

- Requires CiviCRM 6.16 or newer.

## [0.2.0] - 2026-10-30

### Added

- Localized interface with English as source language and a German translation.
- Language variants of manual pages (for example `greetings.de.md` or `greetings.de_DE.md`), picked
  by the reader's CiviCRM locale.
- The handbook's own user manual is published as a documentation site.

### Changed

- Licensed under AGPL-3.0-or-later.
- The bundled Markdown and YAML libraries are prefixed into the extension's own namespace, so
  another extension shipping a different version of them can no longer conflict with Handbook.
- The PHP `ctype` extension is required.

## [0.1.1] - 2026-09-28

### Added

- A new `section` frontmatter key groups a source's pages into sections.
- Sources are shown as collapsible groups, with index cards, a breadcrumb, a pager between pages
  and search hits grouped by page.

### Changed

- Search shows one hit per section with its first matching line, as plain text without Markdown
  syntax.
- A source is named after the title of its landing page; a source without a landing page skips
  the overview list.
- Rendered pages are cached by content and extension version and invalidated when either changes.
- Wide tables scroll in a focusable box instead of breaking words.
- Links use the Riverlea theme's link colours.
- PHP 8.2 is supported; the minimum PHP version drops from 8.3 to 8.2.

### Fixed

- List markers in rendered pages are restored against the theme's list reset.
- Table headers in the classic theme and focus rings in the scrolling sidebars meet contrast and
  visibility requirements.

## [0.1.0] - 2026-09-22

### Added

- Renders Markdown manuals shipped in an extension's `handbook/` directory inside CiviCRM, with one
  table of contents, full-text search, an image route and context links from the CiviCRM screens a
  page describes, including QuickForm screens.
- Frontmatter for page metadata and `handbook/index.md` for landing pages and source ordering.
- Setting for an extra, absolute handbook directory outside the extensions.
- `access handbook` permission and a Support › Handbook menu entry.
- Without its Composer `vendor/` tree the extension reports a System Status error and shows a
  notice on the handbook screens instead of failing.

[Unreleased]: https://github.com/civico-de/handbook/compare/v1.1.2...HEAD
[1.1.2]: https://github.com/civico-de/handbook/compare/v1.1.1...v1.1.2
[1.1.1]: https://github.com/civico-de/handbook/compare/v1.1.0...v1.1.1
[1.1.0]: https://github.com/civico-de/handbook/compare/v1.0.0...v1.1.0
[1.0.0]: https://github.com/civico-de/handbook/compare/v0.8.3...v1.0.0
[0.8.3]: https://github.com/civico-de/handbook/compare/v0.8.2...v0.8.3
[0.8.2]: https://github.com/civico-de/handbook/compare/v0.8.1...v0.8.2
[0.8.1]: https://github.com/civico-de/handbook/compare/v0.8.0...v0.8.1
[0.8.0]: https://github.com/civico-de/handbook/compare/v0.7.0...v0.8.0
[0.7.0]: https://github.com/civico-de/handbook/compare/v0.6.0...v0.7.0
[0.6.0]: https://github.com/civico-de/handbook/compare/v0.5.0...v0.6.0
[0.5.0]: https://github.com/civico-de/handbook/compare/v0.4.0...v0.5.0
[0.4.0]: https://github.com/civico-de/handbook/compare/v0.3.0...v0.4.0
[0.3.0]: https://github.com/civico-de/handbook/compare/v0.2.0...v0.3.0
[0.2.0]: https://github.com/civico-de/handbook/compare/v0.1.1...v0.2.0
[0.1.1]: https://github.com/civico-de/handbook/compare/v0.1.0...v0.1.1
[0.1.0]: https://github.com/civico-de/handbook/releases/tag/v0.1.0
