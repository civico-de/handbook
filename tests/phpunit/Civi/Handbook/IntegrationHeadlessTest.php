<?php

declare(strict_types = 1);

namespace Civi\Handbook;

use Civi\Api4\Navigation;
use CRM_Handbook_ExtensionUtil as E;

/**
 * Permission, routes, screens and context links through the CiviCRM layers.
 *
 * @group headless
 * @covers \Civi\Handbook\ContextHelp
 * @covers \Civi\Handbook\View
 * @covers \CRM_Handbook_Page_Handbook
 * @covers \CRM_Handbook_Page_Search
 * @covers \Civi\Handbook\AssetRoute
 * @covers \Civi\Handbook\RenderCache
 * @covers \Civi\Handbook\Diagrams
 */
final class IntegrationHeadlessTest extends HandbookTestCase {

  protected function tearDown(): void {
    unset($_GET['p'], $_GET['term'], $_GET['q']);
    \CRM_Core_Config::singleton()->userPermissionClass->permissions = NULL;
    parent::tearDown();
  }

  /**
   * @param list<string> $permissions
   */
  private function grant(array $permissions): void {
    \CRM_Core_Config::singleton()->userPermissionClass->permissions = $permissions;
  }

  public function testRenderCacheKeysByTheInstalledVersion(): void {
    $info = simplexml_load_file(dirname(__DIR__, 4) . '/info.xml');
    $this->assertNotFalse($info);
    $this->assertSame((string) $info->version, RenderCache::installedVersion());
  }

  public function testPermissionIsDeclared(): void {
    $permissions = \CRM_Core_Permission::basicPermissions(TRUE, TRUE);
    $this->assertArrayHasKey(ContextHelp::PERMISSION, $permissions);
  }

  public function testEveryRouteRequiresThePermission(): void {
    foreach (['civicrm/handbook', 'civicrm/handbook/search', 'civicrm/handbook/asset'] as $path) {
      $item = \CRM_Core_Menu::get($path);
      $this->assertIsArray($item, $path);
      $this->grant(['access CiviCRM']);
      $this->assertFalse(\CRM_Core_Permission::checkMenuItem($item), $path);
      $this->grant(['access CiviCRM', ContextHelp::PERMISSION]);
      $this->assertTrue(\CRM_Core_Permission::checkMenuItem($item), $path);
    }
  }

  public function testSettingsRouteRequiresAdministerCivicrm(): void {
    $item = \CRM_Core_Menu::get('civicrm/admin/setting/handbook');
    $this->assertIsArray($item);
    $this->grant(['access CiviCRM', ContextHelp::PERMISSION]);
    $this->assertFalse(\CRM_Core_Permission::checkMenuItem($item));
    $this->grant(['access CiviCRM', 'administer CiviCRM']);
    $this->assertTrue(\CRM_Core_Permission::checkMenuItem($item));
  }

  public function testNavigationEntryUnderSupport(): void {
    $item = Navigation::get(FALSE)
      ->addSelect('parent_id.name', 'url', 'permission')
      ->addWhere('name', '=', 'handbook_manual')
      ->execute()
      ->single();
    $this->assertSame('Support', $item['parent_id.name']);
    $this->assertSame('civicrm/handbook', $item['url']);
    $this->assertSame([ContextHelp::PERMISSION], $item['permission']);
  }

  public function testNavigationEntryWithoutASupportMenu(): void {
    Navigation::delete(FALSE)->addWhere('name', '=', 'handbook_manual')->execute();
    Navigation::update(FALSE)->addWhere('name', '=', 'Support')->addValue('name', 'renamed')->execute();
    \Civi\Api4\Managed::delete(FALSE)
      ->addWhere('module', '=', E::LONG_NAME)
      ->addWhere('name', '=', 'Navigation_Handbook')
      ->execute();

    \CRM_Core_ManagedEntities::singleton(TRUE)->reconcile([E::LONG_NAME]);

    $item = Navigation::get(FALSE)
      ->addSelect('parent_id', 'url')
      ->addWhere('name', '=', 'handbook_manual')
      ->execute()
      ->single();
    $this->assertNull($item['parent_id']);
    $this->assertSame('civicrm/handbook', $item['url']);
  }

  public function testContextLinkIsAddedOnceOnMatchingRoute(): void {
    $this->grant([ContextHelp::PERMISSION]);
    $_GET['q'] = 'civicrm/dashboard';
    $event = new \Civi\Core\Event\GenericHookEvent();
    ContextHelp::onPageRun($event);
    ContextHelp::onPageRun($event);
    $markup = $this->regionMarkup();
    $this->assertSame(1, substr_count($markup, 'class="handbook-context"'));
    $this->assertStringContainsString('Handbook: Alpha aus der Überschrift', $markup);
    $this->assertStringContainsString('p=extra%2Falpha', $markup);
  }

  public function testContextLinkOnQuickFormScreensOncePerRequest(): void {
    $this->grant([ContextHelp::PERMISSION]);
    $_GET['q'] = 'civicrm/event/add';
    $event = \Civi\Core\Event\GenericHookEvent::create(['formName' => 'CRM_Event_Form_ManageEvent_EventInfo']);
    ContextHelp::onBuildForm($event);
    ContextHelp::onBuildForm($event);
    ContextHelp::onPageRun($event);
    $markup = $this->regionMarkup();
    $this->assertSame(1, substr_count($markup, 'class="handbook-context"'));
    $this->assertStringContainsString('Handbook: Alpha aus der Überschrift', $markup);
  }

  public function testNoContextLinkWithoutPermissionOrMatch(): void {
    $this->grant(['access CiviCRM']);
    $_GET['q'] = 'civicrm/dashboard';
    ContextHelp::onPageRun(new \Civi\Core\Event\GenericHookEvent());
    $this->grant([ContextHelp::PERMISSION]);
    $_GET['q'] = 'civicrm/event/manage';
    ContextHelp::onPageRun(new \Civi\Core\Event\GenericHookEvent());
    $this->assertStringNotContainsString('handbook-context', $this->regionMarkup());
  }

  public function testPageRendersContentTocAndSections(): void {
    $html = $this->runPage(new \CRM_Handbook_Page_Handbook(), ['p' => 'extra/alpha']);
    $this->assertStringContainsString('<h2 id="erster-abschnitt">', $html);
    $this->assertStringContainsString('aria-current="page"', $html);
    $this->assertStringContainsString('href="#zweiter-abschnitt"', $html);
    $this->assertStringContainsString('role="search"', $html);
  }

  public function testOnlyAPageWithADiagramLoadsMermaid(): void {
    $scripts = static fn (): array => array_values(array_filter(
      ['handbook:dist/vendor/mermaid/dist/mermaid.min.js', 'handbook:js/diagrams.js'],
      static fn (string $name): bool => \CRM_Core_Region::instance('page-footer')->get($name) !== NULL,
    ));
    unset(\Civi::$statics['CRM_Core_Region']);
    $this->runPage(new \CRM_Handbook_Page_Handbook(), ['p' => 'extra/alpha']);
    $this->assertSame([], $scripts());
    $this->runPage(new \CRM_Handbook_Page_Handbook(), ['p' => 'handbook/writing-manuals']);
    $this->assertSame(['handbook:dist/vendor/mermaid/dist/mermaid.min.js', 'handbook:js/diagrams.js'], $scripts());
  }

  public function testUnknownPageShowsIndexWithError(): void {
    $html = $this->runPage(new \CRM_Handbook_Page_Handbook(), ['p' => 'extra/missing']);
    $this->assertStringContainsString('Using the handbook', $html);
    $this->assertStringNotContainsString('aria-current', $html);
    $this->assertStringContainsString('This handbook page does not exist.', $html);
  }

  public function testIndexListsSourcesAndErrors(): void {
    $html = $this->runPage(new \CRM_Handbook_Page_Handbook(), []);
    $this->assertStringContainsString('More manuals', $html);
    $this->assertStringContainsString('Using the handbook', $html);
    $this->assertStringContainsString('extra/kaputt.md', $html);
  }

  public function testSearchScreenGroupsHitsByPageAndLinksAnchors(): void {
    $html = $this->runPage(new \CRM_Handbook_Page_Search(), ['term' => 'Fixturewort']);
    $this->assertStringContainsString('<p role="status">2 sections on 2 pages for “Fixturewort”</p>', $html);
    $this->assertMatchesRegularExpression(
      '#<h3><a href="[^"]*extra%2Falpha">Alpha aus der Überschrift</a></h3>#',
      $html,
    );
    $this->assertStringContainsString('<p class="handbook-result-place">More manuals</p>', $html);
    $this->assertMatchesRegularExpression(
      '#<a href="[^"]*extra%2Falpha\#erster-abschnitt">Erster Abschnitt</a>#',
      $html,
    );
  }

  public function testPageHasBreadcrumbSectionsPagerAndCollapsibleToc(): void {
    $html = $this->runPage(new \CRM_Handbook_Page_Handbook(), ['p' => 'handbook/writing-manuals']);
    $this->assertMatchesRegularExpression(
      '#<nav class="handbook-breadcrumb" aria-label="Location in the handbook">\s*<ol>\s*<li><a href="[^"]*civicrm/handbook">Handbook</a></li>#',
      $html,
    );
    $groupedPage = $this->runPage(new \CRM_Handbook_Page_Handbook(), ['p' => 'extra/kaputtes-diagramm']);
    $this->assertStringContainsString('<li>Diagramme</li>', $groupedPage);
    $this->assertStringNotContainsString('<li>Writing</li>', $html);
    $this->assertStringContainsString('<h2 id="handbook-sections-heading">On this page</h2>', $html);
    $this->assertMatchesRegularExpression(
      '#rel="prev" href="[^"]*handbook%2Fusing"><span class="handbook-pager-dir">Previous page</span> Using the handbook</a>#',
      $html,
    );
    $this->assertMatchesRegularExpression(
      '#rel="next" href="[^"]*handbook%2Fchanges"><span class="handbook-pager-dir">Next page</span> Changes</a>#',
      $html,
    );
    $this->assertSame(
      1,
      substr_count($html, '<details class="handbook-group" open>'),
      'only the current source is open',
    );
    $this->assertStringContainsString('<h3 class="handbook-section-name">Diagramme</h3>', $html);
    $this->assertStringContainsString(
      '<summary><h2 class="handbook-group-label">More manuals</h2></summary>',
      $html,
    );
  }

  public function testZeroIsAVisibleSectionName(): void {
    $dir = sys_get_temp_dir() . '/handbook-zero-' . bin2hex(random_bytes(5));
    mkdir($dir);
    try {
      file_put_contents($dir . '/zero.md', "---\nsection: '0'\n---\n# Zero\n");
      $this->useExtraDir($dir);
      $html = $this->runPage(new \CRM_Handbook_Page_Handbook(), []);
      $this->assertStringContainsString('<h3 class="handbook-section-name">0</h3>', $html);
      $this->assertStringNotContainsString('<h3 class="handbook-section-name"></h3>', $html);
    }
    finally {
      unlink($dir . '/zero.md');
      rmdir($dir);
    }
  }

  public function testIndexShowsOneCardPerSourceWithSections(): void {
    $html = $this->runPage(new \CRM_Handbook_Page_Handbook(), []);
    $this->assertSame(2, substr_count($html, '<section class="handbook-card"'));
    $this->assertStringContainsString('<h2 id="handbook-card-extra">More manuals</h2>', $html);
    $this->assertStringContainsString('<h3 class="handbook-section-name">Diagramme</h3>', $html);
    $this->assertDoesNotMatchRegularExpression(
      '#<ul class="handbook-toc-list">\s*</ul>#',
      $html,
      'no empty list for a source without landing page',
    );
    $this->assertStringNotContainsString('<details', $html);
  }

  public function testGermanSiteShowsTheGermanInterfaceAndManual(): void {
    $this->useLocale('de_DE');
    $html = $this->runPage(new \CRM_Handbook_Page_Handbook(), ['p' => 'handbook/writing-manuals']);
    $this->assertMatchesRegularExpression(
      '#<nav class="handbook-breadcrumb" aria-label="Pfad im Handbuch">\s*<ol>\s*<li><a href="[^"]*civicrm/handbook">Handbuch</a></li>#',
      $html,
    );
    $this->assertStringContainsString('<label for="handbook-term">Handbuch durchsuchen</label>', $html);
    $groupedPage = $this->runPage(new \CRM_Handbook_Page_Handbook(), ['p' => 'extra/kaputtes-diagramm']);
    $this->assertStringContainsString('<li>Diagramme</li>', $groupedPage);
    $this->assertStringNotContainsString('<li>Schreiben</li>', $html);
    $this->assertStringContainsString('<h2 id="handbook-sections-heading">Auf dieser Seite</h2>', $html);
    $this->assertStringContainsString('<h2 id="seiten-verknüpfen">Seiten verknüpfen</h2>', $html);
    $this->assertMatchesRegularExpression(
      '#rel="prev" href="[^"]*handbook%2Fusing"><span class="handbook-pager-dir">Vorherige Seite</span> Das Handbuch benutzen</a>#',
      $html,
    );
    $this->assertStringContainsString(
      '<summary><h2 class="handbook-group-label">Weitere Anleitungen</h2></summary>',
      $html,
    );

    $_GET = [];
    $html = $this->runPage(new \CRM_Handbook_Page_Search(), ['term' => 'Fixturewort']);
    $this->assertStringContainsString('<p role="status">2 Abschnitte auf 2 Seiten für „Fixturewort“</p>', $html);

    $_GET = [];
    $html = $this->runPage(new \CRM_Handbook_Page_Handbook(), ['p' => 'extra/missing']);
    $this->assertStringContainsString('Diese Handbuchseite gibt es nicht.', $html);
    $this->assertStringContainsString('<h3 class="handbook-section-name">Diagramme</h3>', $html);

    $this->grant([ContextHelp::PERMISSION]);
    $_GET = ['q' => 'civicrm/dashboard'];
    ContextHelp::onPageRun(new \Civi\Core\Event\GenericHookEvent());
    $this->assertStringContainsString('Handbuch: Alpha aus der Überschrift', $this->regionMarkup());
  }

  /**
   * @return array<string, array{string, int, string}>
   */
  public static function assets(): array {
    return [
      'image' => ['extra/bild.png', 200, 'image/png'],
      'svg' => ['extra/logo.svg', 200, 'image/svg+xml'],
      'traversal' => ['extra/../outside.png', 400, ''],
      'missing' => ['extra/missing.png', 404, ''],
    ];
  }

  /**
   * @dataProvider assets
   */
  public function testAssetRouteAnswersWithStatus(string $p, int $status, string $type): void {
    $request = (new \GuzzleHttp\Psr7\ServerRequest('GET', '/civicrm/handbook/asset'))->withQueryParams(['p' => $p]);
    $response = \Civi\Handbook\AssetRoute::handle($request);
    $this->assertSame($status, $response->getStatusCode());
    if ($status === 200) {
      $this->assertSame($type, $response->getHeaderLine('Content-Type'));
      $this->assertSame('nosniff', $response->getHeaderLine('X-Content-Type-Options'));
      $this->assertStringContainsString('sandbox', $response->getHeaderLine('Content-Security-Policy'));
      $this->assertStringContainsString("default-src 'none'", $response->getHeaderLine('Content-Security-Policy'));
    }
  }

  /**
   * @param array<string, string> $params
   */
  private function runPage(\CRM_Core_Page $page, array $params): string {
    foreach ($params as $key => $value) {
      $_GET[$key] = $value;
    }
    ob_start();
    try {
      $page->run();
    }
    finally {
      $html = (string) ob_get_clean();
    }
    return $html;
  }

  private function regionMarkup(): string {
    $markup = '';
    foreach (\CRM_Core_Region::instance('page-body')->getAll() as $snippet) {
      $markup .= is_string($snippet['markup'] ?? NULL) ? $snippet['markup'] : '';
    }
    return $markup;
  }

}
