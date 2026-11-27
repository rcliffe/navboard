<?php
declare(strict_types = 1);

use Civi\Api4\NavboardPage;
use CRM_Navboard_ExtensionUtil as E;

/**
 * Administer > Customize Data and Screens > Navigation Boards.
 */
class CRM_Navboard_Page_Admin extends CRM_Core_Page {

  public function run() {
    CRM_Utils_System::setTitle(E::ts('Navigation Boards'));
    CRM_Navboard_Utils::addResources();

    $boards = NavboardPage::get(FALSE)
      ->addSelect('*', 'menu_parent_id:label')
      ->addOrderBy('title')
      ->execute();

    $counts = [];
    $dao = CRM_Core_DAO::executeQuery('
      SELECT s.page_id, COUNT(DISTINCT s.id) AS sections, COUNT(t.id) AS tiles
      FROM civicrm_navboard_section s
      LEFT JOIN civicrm_navboard_tile t ON t.section_id = s.id
      GROUP BY s.page_id
    ');
    while ($dao->fetch()) {
      $counts[$dao->page_id] = ['sections' => (int) $dao->sections, 'tiles' => (int) $dao->tiles];
    }

    $rows = [];
    foreach ($boards as $board) {
      $id = $board['id'];
      $rows[] = $board + [
        'sections' => $counts[$id]['sections'] ?? 0,
        'tiles' => $counts[$id]['tiles'] ?? 0,
        'menu_parent_label' => $board['menu_parent_id:label'] ?? '',
        'view_url' => CRM_Navboard_Utils::boardUrl($board),
        'path' => 'civicrm/navboard/' . $board['name'],
        'layout_url' => CRM_Utils_System::url('civicrm/admin/navboard/layout', ['reset' => 1, 'id' => $id]),
        'edit_url' => CRM_Utils_System::url('civicrm/admin/navboard/edit', ['reset' => 1, 'action' => 'update', 'id' => $id]),
        'copy_url' => CRM_Utils_System::url('civicrm/admin/navboard/edit', ['reset' => 1, 'action' => 'copy', 'id' => $id]),
        'delete_url' => CRM_Utils_System::url('civicrm/admin/navboard/edit', ['reset' => 1, 'action' => 'delete', 'id' => $id]),
      ];
    }
    $this->assign('rows', $rows);
    $this->assign('addUrl', CRM_Utils_System::url('civicrm/admin/navboard/edit', 'reset=1&action=add'));

    parent::run();
  }

}
