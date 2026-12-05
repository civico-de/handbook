<?php

declare(strict_types = 1);

namespace Civi\Handbook;

use Civi\Handbook\Vendor\Symfony\Component\Yaml\Exception\ParseException;
use Civi\Handbook\Vendor\Symfony\Component\Yaml\Yaml;
use CRM_Handbook_ExtensionUtil as E;

/**
 * YAML frontmatter between two `---` lines at the top of a Markdown file.
 */
final class Frontmatter {

  private const PATTERN = '/\A---\R(?:(.*?)\R)?---(?:\R|\z)/s';

  /**
   * @return array{0: string|null, 1: string}
   *   Frontmatter YAML (or NULL) and the body after it.
   */
  public static function split(string $content): array {
    if (str_starts_with($content, "\u{FEFF}")) {
      $content = substr($content, 3);
    }
    $m = [];
    if (preg_match(self::PATTERN, $content, $m) === 1) {
      $yaml = $m[1] ?? '';
      return [$yaml === '' ? NULL : $yaml, substr($content, strlen($m[0]))];
    }
    return [NULL, $content];
  }

  /**
   * @return array<string, mixed>
   */
  public static function parse(string $name, ?string $yaml): array {
    try {
      $meta = $yaml === NULL ? [] : Yaml::parse($yaml);
    }
    catch (ParseException $e) {
      throw HandbookException::badRequest(E::ts('%1: frontmatter is not valid YAML (%2).', [
        1 => $name,
        2 => $e->getMessage(),
      ]));
    }
    if ($meta !== NULL && !self::isMap($meta)) {
      throw HandbookException::badRequest(E::ts('%1: frontmatter is not a map of keys to values.', [
        1 => $name,
      ]));
    }
    return $meta ?? [];
  }

  /**
   * @phpstan-assert-if-true array<string, mixed> $value
   */
  private static function isMap(mixed $value): bool {
    return is_array($value) && array_filter(array_keys($value), 'is_int') === [];
  }

}
