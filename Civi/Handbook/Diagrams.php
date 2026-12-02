<?php

declare(strict_types = 1);

namespace Civi\Handbook;

use CRM_Handbook_ExtensionUtil as E;

/**
 * Mermaid for a page with code blocks in the language `mermaid`. Without the script the block
 * stays what Markdown made of it: its source text.
 */
final class Diagrams {

  /**
   * How CommonMark renders a code block in the language `mermaid`; text cannot produce it, since
   * raw HTML is stripped.
   */
  private const MARKER = '<code class="language-mermaid">';

  public static function present(string $html): bool {
    return str_contains($html, self::MARKER);
  }

  public static function load(): void {
    \Civi::resources()
      // Staged by `bun run build` (.civikitchen/vendor-assets.ts); 3.5 MB with no strings to translate.
      ->addScriptFile(E::LONG_NAME, 'dist/vendor/mermaid/dist/mermaid.min.js', ['weight' => 10, 'translate' => FALSE])
      ->addScriptFile(E::LONG_NAME, 'js/diagrams.js', ['weight' => 11]);
  }

}
