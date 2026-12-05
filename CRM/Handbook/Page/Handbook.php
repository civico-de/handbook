<?php

declare(strict_types = 1);

use Civi\Handbook\Dependencies;
use Civi\Handbook\Diagrams;
use Civi\Handbook\HandbookException;
use Civi\Handbook\Library;
use Civi\Handbook\PageNav;
use Civi\Handbook\PageSections;
use Civi\Handbook\RenderCache;
use Civi\Handbook\View;
use CRM_Handbook_ExtensionUtil as E;

/**
 * civicrm/handbook: the index, or one page with ?p=<source>/<slug>.
 */
// @mago-expect analysis:civikitchen/legacy-ui-base -- Smarty preserves URL fragments for handbook heading links.
class CRM_Handbook_Page_Handbook extends CRM_Core_Page {

  public function run(): void {
    if (!Dependencies::available()) {
      $this->assign('handbookFatal', Dependencies::message());
      CRM_Utils_System::setTitle(E::ts('Handbook'));
      parent::run();
      return;
    }
    $id = View::param('p');
    $library = Library::fromSystem();
    $page = NULL;
    $rendered = NULL;
    try {
      $page = $id === '' ? NULL : $library->find($id);
      $rendered = $page === NULL ? NULL : RenderCache::fromSystem()->page($page, $library);
    }
    catch (HandbookException $e) {
      $page = NULL;
      CRM_Core_Session::setStatus(E::ts('This handbook page does not exist.'), '', 'error');
    }
    (new View($library))->assignChrome($this, '', $page?->id, $page === NULL);
    CRM_Utils_System::setTitle($page->title ?? E::ts('Handbook'));
    $this->assign('handbookPage', $page === NULL ? NULL : ['id' => $page->id, 'title' => $page->title]);
    if ($page !== NULL && $rendered !== NULL) {
      $nav = new PageNav($library);
      $this->assign('handbookHtml', $rendered['html']);
      if (Diagrams::present($rendered['html'])) {
        Diagrams::load();
      }
      $this->assign('handbookBreadcrumb', $nav->breadcrumb($page));
      $this->assign('handbookPager', $nav->pager($page));
      $this->assign('handbookSections', PageSections::of($page, $rendered['headings']));
    }
    parent::run();
  }

  public function getTemplateFileName(): string {
    return Dependencies::available() ? parent::getTemplateFileName() : 'CRM/Handbook/Missing.tpl';
  }

}
