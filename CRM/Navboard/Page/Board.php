<?php
declare(strict_types = 1);

use CRM_Navboard_ExtensionUtil as E;

/**
 * Displays a navigation board at civicrm/navboard/{name}.
 */
class CRM_Navboard_Page_Board extends CRM_Core_Page {

  public function run() {
    $board = $this->findBoard();
    if (!$board) {
      CRM_Core_Error::statusBounce(E::ts('Navigation board not found.'), CRM_Utils_System::url('civicrm/dashboard', 'reset=1'));
    }
    if (!CRM_Navboard_Utils::canViewBoard($board)) {
      CRM_Utils_System::permissionDenied();
      return;
    }

    CRM_Utils_System::setTitle($board['title']);
    CRM_Navboard_Utils::addResources();

    $isAdmin = CRM_Core_Permission::check('administer CiviCRM');
    $this->assign('board', $board);
    $this->assign('sections', CRM_Navboard_Utils::getSections((int) $board['id']));
    $this->assign('isAdmin', $isAdmin);
    $this->assign('layoutUrl', $isAdmin ? CRM_Utils_System::url('civicrm/admin/navboard/layout', ['reset' => 1, 'id' => $board['id']]) : NULL);

    parent::run();
  }

  /**
   * Board from the path (civicrm/navboard/{name}) or ?id= / ?name=.
   */
  private function findBoard(): ?array {
    $key = CRM_Utils_Request::retrieveValue('id', 'Positive')
      ?? CRM_Utils_Request::retrieveValue('name', 'String');
    if (!$key) {
      // Set by CRM_Core_Invoke; fall back to the current path.
      $path = array_values(array_filter($this->urlPath ?: explode('/', (string) CRM_Utils_System::currentPath())));
      $key = $path[2] ?? NULL;
    }
    return $key ? CRM_Navboard_Utils::getBoard($key) : NULL;
  }

}
