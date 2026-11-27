<?php
declare(strict_types = 1);

use Civi\Api4\NavboardPage;
use Civi\Api4\NavboardSection;
use Civi\Api4\NavboardTile;
use CRM_Navboard_ExtensionUtil as E;

/**
 * Collection of upgrade steps.
 *
 * Tables are created/dropped automatically from schema/*.entityType.php.
 */
final class CRM_Navboard_Upgrader extends \CRM_Extension_Upgrader_Base {

  /**
   * Create an example board so there is something to look at.
   */
  public function postInstall(): void {
    if (NavboardPage::get(FALSE)->selectRowCount()->execute()->countMatched()) {
      return;
    }
    $pageId = NavboardPage::create(FALSE)
      ->setValues([
        'name' => 'quick-links',
        'title' => E::ts('Quick Links'),
        'description' => E::ts('An example navigation board. Edit or delete it under Administer > Customize Data and Screens > Navigation Boards.'),
        'is_active' => TRUE,
      ])
      ->execute()->first()['id'];

    $layout = [
      [
        'title' => E::ts('Contacts'),
        'icon' => 'fa-address-book',
        'tiles' => [
          ['title' => E::ts('New Individual'), 'url' => 'civicrm/contact/add?reset=1&ct=Individual', 'icon' => 'fa-user-plus', 'description' => E::ts('Add a person')],
          ['title' => E::ts('New Organisation'), 'url' => 'civicrm/contact/add?reset=1&ct=Organization', 'icon' => 'fa-building', 'description' => E::ts('Add an organisation')],
          ['title' => E::ts('Find Contacts'), 'url' => 'civicrm/contact/search?reset=1', 'icon' => 'fa-search', 'description' => E::ts('Quick search by name, email and more')],
          ['title' => E::ts('Manage Groups'), 'url' => 'civicrm/group?reset=1', 'icon' => 'fa-users'],
        ],
      ],
      [
        'title' => E::ts('Administration'),
        'icon' => 'fa-gears',
        'tiles' => [
          ['title' => E::ts('Custom Fields'), 'url' => 'civicrm/admin/custom/group?reset=1', 'icon' => 'fa-table-list', 'color' => '#6b4c9a'],
          ['title' => E::ts('Search Kit'), 'url' => 'civicrm/admin/search', 'icon' => 'fa-magnifying-glass-chart', 'color' => '#6b4c9a'],
          ['title' => E::ts('Form Builder'), 'url' => 'civicrm/admin/afform', 'icon' => 'fa-list-check', 'color' => '#6b4c9a'],
          ['title' => E::ts('Navigation Boards'), 'url' => 'civicrm/admin/navboard?reset=1', 'icon' => 'fa-table-cells-large', 'color' => '#6b4c9a'],
        ],
      ],
    ];

    foreach ($layout as $s => $section) {
      $sectionId = NavboardSection::create(FALSE)
        ->setValues([
          'page_id' => $pageId,
          'title' => $section['title'],
          'icon' => $section['icon'],
          'weight' => $s + 1,
        ])
        ->execute()->first()['id'];
      $records = [];
      foreach ($section['tiles'] as $t => $tile) {
        $records[] = $tile + ['section_id' => $sectionId, 'weight' => $t + 1];
      }
      NavboardTile::save(FALSE)->setRecords($records)->execute();
    }
  }

}
