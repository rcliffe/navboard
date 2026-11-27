<?php
declare(strict_types = 1);

use CRM_Navboard_ExtensionUtil as E;

/**
 * Layout editor: add/edit/delete/reorder sections and tiles of a board.
 */
class CRM_Navboard_Page_Layout extends CRM_Core_Page {

  public function run() {
    $id = (int) CRM_Utils_Request::retrieveValue('id', 'Positive', NULL, TRUE);
    $board = CRM_Navboard_Utils::getBoard($id);
    if (!$board) {
      CRM_Core_Error::statusBounce(E::ts('Navigation board not found.'), CRM_Utils_System::url('civicrm/admin/navboard', 'reset=1'));
    }

    CRM_Utils_System::setTitle(E::ts('Edit board: %1', [1 => $board['title']]));
    CRM_Navboard_Utils::addResources();
    Civi::resources()->addScriptFile(E::LONG_NAME, 'js/layout.js');

    $this->assign('board', $board);
    $this->assign('sections', CRM_Navboard_Utils::getSections($id, FALSE));
    $this->assign('viewUrl', CRM_Navboard_Utils::boardUrl($board));
    $this->assign('settingsUrl', CRM_Utils_System::url('civicrm/admin/navboard/edit', ['reset' => 1, 'action' => 'update', 'id' => $id]));
    $this->assign('addSectionUrl', CRM_Utils_System::url('civicrm/admin/navboard/section', ['reset' => 1, 'action' => 'add', 'page_id' => $id]));
    $this->assign('browseUrl', CRM_Utils_System::url('civicrm/admin/navboard', 'reset=1'));

    parent::run();
  }

}
