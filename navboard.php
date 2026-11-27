<?php
declare(strict_types = 1);

// phpcs:disable PSR1.Files.SideEffects
require_once 'navboard.civix.php';
// phpcs:enable

use CRM_Navboard_ExtensionUtil as E;

/**
 * Implements hook_civicrm_config().
 *
 * @link https://docs.civicrm.org/dev/en/latest/hooks/hook_civicrm_config/
 */
function navboard_civicrm_config(\CRM_Core_Config $config): void {
  _navboard_civix_civicrm_config($config);
}

/**
 * Implements hook_civicrm_install().
 *
 * @link https://docs.civicrm.org/dev/en/latest/hooks/hook_civicrm_install
 */
function navboard_civicrm_install(): void {
  _navboard_civix_civicrm_install();
}

/**
 * Implements hook_civicrm_enable().
 *
 * @link https://docs.civicrm.org/dev/en/latest/hooks/hook_civicrm_enable
 */
function navboard_civicrm_enable(): void {
  _navboard_civix_civicrm_enable();
}

/**
 * Implements hook_civicrm_navigationMenu().
 *
 * Adds enabled boards that have a "menu parent" under that menu item.
 */
function navboard_civicrm_navigationMenu(&$menu): void {
  try {
    $boards = \Civi\Api4\NavboardPage::get(FALSE)
      ->addWhere('is_active', '=', TRUE)
      ->addWhere('menu_parent_id', 'IS NOT NULL')
      ->execute();
  }
  catch (\Throwable $e) {
    // Tables may not exist yet during install/upgrade.
    return;
  }
  foreach ($boards as $board) {
    $item = [
      'attributes' => [
        'label' => $board['title'],
        'name' => 'navboard_' . $board['name'],
        'url' => 'civicrm/navboard/' . $board['name'] . '?reset=1',
        'icon' => $board['menu_icon'] ? 'crm-i ' . $board['menu_icon'] : NULL,
        'permission' => $board['permission'] ?: 'access CiviCRM',
        'operator' => 'AND',
        'separator' => 0,
        'active' => 1,
      ],
    ];
    if (!empty($board['menu_weight'])) {
      $item['attributes']['weight'] = (int) $board['menu_weight'];
    }
    _navboard_insert_under_nav_id($menu, (int) $board['menu_parent_id'], $item);
  }
}

/**
 * Recursively find a menu item by navID and append a child to it.
 */
function _navboard_insert_under_nav_id(array &$menu, int $parentId, array $item): bool {
  foreach ($menu as &$entry) {
    if ((int) ($entry['attributes']['navID'] ?? 0) === $parentId) {
      $entry['child'][] = $item;
      return TRUE;
    }
    if (!empty($entry['child']) && _navboard_insert_under_nav_id($entry['child'], $parentId, $item)) {
      return TRUE;
    }
  }
  return FALSE;
}

/**
 * Implements hook_civicrm_post().
 *
 * Rebuild the navigation menu when a board changes.
 */
function navboard_civicrm_post(string $op, string $objectName, $objectId, &$objectRef): void {
  if ($objectName === 'NavboardPage') {
    CRM_Core_BAO_Navigation::resetNavigation();
  }
}
