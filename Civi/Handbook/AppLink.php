<?php

declare(strict_types = 1);

namespace Civi\Handbook;

/**
 * Links a manual page writes without knowing the site: `civicrm:` names a CiviCRM
 * route, `handbook:` a page of any manual.
 */
final class AppLink {

  /**
   * @param string $href
   *   The link target as written on the page.
   * @param \Closure(string, array<string, string>, string|null): string $url
   *   Builds a Civi URL from path, query and fragment.
   *
   * @return string|null
   *   The URL on this site, or NULL when $href is no such link.
   */
  public static function url(string $href, \Closure $url): ?string {
    [$scheme, $target] = array_pad(explode(':', $href, 2), 2, '');
    return match ($scheme) {
      'civicrm' => self::civicrm($target, $url),
      'handbook' => self::handbook($target, $url),
      default => NULL,
    };
  }

  /**
   * `civicrm:civicrm/admin/job?reset=1#x`: a CiviCRM route, built for the CMS the site runs on.
   *
   * @param \Closure(string, array<string, string>, string|null): string $url
   */
  private static function civicrm(string $target, \Closure $url): string {
    [$rest, $fragment] = array_pad(explode('#', $target, 2), 2, NULL);
    [$path, $query] = array_pad(explode('?', (string) $rest, 2), 2, '');
    parse_str((string) $query, $parsed);
    $params = [];
    foreach ($parsed as $key => $value) {
      if (!is_string($value)) {
        continue;
      }
      $params[(string) $key] = $value;
    }
    return $url(trim((string) $path, '/'), $params, $fragment);
  }

  /**
   * `handbook:<source>/<page>#x`: a page of any manual, named as in `?p=`.
   *
   * @param \Closure(string, array<string, string>, string|null): string $url
   */
  private static function handbook(string $target, \Closure $url): string {
    [$path, $fragment] = array_pad(explode('#', $target, 2), 2, NULL);
    [$source, $page] = array_pad(explode('/', trim((string) $path, '/'), 2), 2, '');
    $page = str_ends_with($page, '.md') ? dirname($page) . '/' . PageName::slug(basename($page)) : $page;
    return $url('civicrm/handbook', ['p' => PagePath::resolve($source, $page)], $fragment);
  }

}
