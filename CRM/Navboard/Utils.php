<?php
declare(strict_types = 1);

use Civi\Api4\NavboardPage;
use Civi\Api4\NavboardSection;
use Civi\Api4\NavboardTile;
use CRM_Navboard_ExtensionUtil as E;

/**
 * Shared helpers for loading and rendering navigation boards.
 */
class CRM_Navboard_Utils {

  /**
   * Load a board by id or name.
   */
  public static function getBoard(int|string $idOrName): ?array {
    $get = NavboardPage::get(FALSE);
    if (is_int($idOrName) || ctype_digit((string) $idOrName)) {
      $get->addWhere('id', '=', (int) $idOrName);
    }
    else {
      $get->addWhere('name', '=', $idOrName);
    }
    return $get->execute()->first();
  }

  /**
   * Sections of a board, each with a 'tiles' array.
   *
   * @param int $pageId
   * @param bool $forDisplay
   *   TRUE: only enabled items, tiles filtered by the current user's access,
   *   and empty sections dropped. FALSE: everything (for the layout editor).
   */
  public static function getSections(int $pageId, bool $forDisplay = TRUE): array {
    $getSections = NavboardSection::get(FALSE)
      ->addWhere('page_id', '=', $pageId)
      ->addOrderBy('weight')
      ->addOrderBy('id');
    $getTiles = NavboardTile::get(FALSE)
      ->addWhere('section_id.page_id', '=', $pageId)
      ->addOrderBy('weight')
      ->addOrderBy('id');
    if ($forDisplay) {
      $getSections->addWhere('is_active', '=', TRUE);
      $getTiles->addWhere('is_active', '=', TRUE);
    }
    $sections = (array) $getSections->execute()->indexBy('id');
    foreach ($sections as &$section) {
      $section['tiles'] = [];
    }
    unset($section);

    foreach ($getTiles->execute() as $tile) {
      if (!isset($sections[$tile['section_id']])) {
        continue;
      }
      if ($forDisplay && !self::canAccessTile($tile)) {
        continue;
      }
      $tile['href'] = self::tileHref($tile['url']);
      $tile['is_external'] = self::isExternal($tile['url']);
      $sections[$tile['section_id']]['tiles'][] = $tile;
    }

    if ($forDisplay) {
      $sections = array_filter($sections, fn($s) => !empty($s['tiles']));
    }
    return array_values($sections);
  }

  public static function canViewBoard(array $board): bool {
    if (empty($board['is_active']) && !CRM_Core_Permission::check('administer CiviCRM')) {
      return FALSE;
    }
    return empty($board['permission']) || CRM_Core_Permission::check($board['permission']);
  }

  /**
   * A tile is shown if the user has its permission (if any) and, for internal
   * links, may access the target CiviCRM page.
   */
  public static function canAccessTile(array $tile): bool {
    if (!empty($tile['permission']) && !CRM_Core_Permission::check($tile['permission'])) {
      return FALSE;
    }
    if (self::isExternal($tile['url'])) {
      return TRUE;
    }
    [$path] = self::splitUrl($tile['url']);
    if (!str_starts_with($path, 'civicrm')) {
      return TRUE;
    }
    $item = CRM_Core_Menu::get($path);
    if (!$item || !array_key_exists('access_callback', $item) || ($item['page_type'] ?? NULL) == 3) {
      return TRUE;
    }
    try {
      return (bool) CRM_Core_Permission::checkMenuItem($item);
    }
    catch (Throwable $e) {
      return TRUE;
    }
  }

  public static function isExternal(string $url): bool {
    return (bool) preg_match('#^(https?:)?//|^mailto:|^tel:#i', trim($url));
  }

  /**
   * A link is safe if it is http(s)/mailto/tel or a relative path (no other
   * scheme such as javascript: or data:).
   */
  public static function isSafeUrl(string $url): bool {
    $url = trim($url);
    if (self::isExternal($url)) {
      return TRUE;
    }
    // Any "scheme:" before the first / ? or # is not a path.
    return !preg_match('#^[^/?\#]*:#', $url);
  }

  /**
   * Turn a stored link into an href.
   */
  public static function tileHref(string $url): string {
    $url = trim($url);
    if (self::isExternal($url)) {
      return $url;
    }
    if (!self::isSafeUrl($url)) {
      return '#';
    }
    [$path, $query, $fragment] = self::splitUrl($url);
    return CRM_Utils_System::url($path, $query, FALSE, $fragment, FALSE);
  }

  /**
   * @return array [path, query, fragment]
   */
  public static function splitUrl(string $url): array {
    $fragment = NULL;
    if (str_contains($url, '#')) {
      [$url, $fragment] = explode('#', $url, 2);
    }
    $query = NULL;
    if (str_contains($url, '?')) {
      [$url, $query] = explode('?', $url, 2);
    }
    return [trim($url, '/'), $query ?: NULL, $fragment ?: NULL];
  }

  /**
   * Normalise a link entered by an admin: a full URL pointing at this site
   * becomes an internal path so it survives a change of domain.
   */
  public static function normaliseUrl(string $url): string {
    $url = trim($url);
    $base = rtrim(CRM_Utils_System::baseCMSURL(), '/');
    foreach ([$base, preg_replace('#^https?:#', '', $base)] as $prefix) {
      if ($prefix && stripos($url, $prefix . '/') === 0) {
        $url = substr($url, strlen($prefix) + 1);
        break;
      }
    }
    if (!self::isExternal($url)) {
      $url = ltrim($url, '/');
      // Drop a leading "index.php?q=" or similar front-controller prefix.
      $url = preg_replace('#^index\.php\?q=#', '', $url);
    }
    return $url;
  }

  /**
   * Convert a title into a URL name.
   */
  public static function slugify(string $text): string {
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $text), '-'));
    return substr($slug ?: 'board', 0, 64);
  }

  /**
   * Options for permission selectors, in select2 format.
   */
  public static function permissionOptions(): array {
    $perms = \Civi\Api4\Permission::get(FALSE)
      ->addWhere('group', 'IN', ['civicrm', 'cms', 'const'])
      ->addWhere('is_active', '=', TRUE)
      ->setOrderBy(['title' => 'ASC'])
      ->execute();
    $options = [];
    foreach ($perms as $perm) {
      $options[] = ['id' => $perm['name'], 'text' => $perm['title'], 'description' => $perm['description'] ?? ''];
    }
    return $options;
  }

  /**
   * Navigation menu items, indented to show nesting, for "Menu parent".
   */
  public static function menuParentOptions(): array {
    $items = \Civi\Api4\Navigation::get(FALSE)
      ->addSelect('id', 'label', 'parent_id')
      ->addWhere('domain_id', '=', 'current_domain')
      ->addWhere('is_active', '=', TRUE)
      ->addWhere('name', '!=', 'Home')
      ->addOrderBy('weight')
      ->execute();
    $children = [];
    foreach ($items as $item) {
      $children[$item['parent_id'] ?? 0][] = $item;
    }
    $options = [];
    $walk = function (int $parentId, int $depth) use (&$walk, &$options, $children) {
      foreach ($children[$parentId] ?? [] as $item) {
        $options[$item['id']] = str_repeat('– ', $depth) . $item['label'];
        $walk((int) $item['id'], $depth + 1);
      }
    };
    $walk(0, 0);
    return $options;
  }

  public static function boardUrl(array $board, bool $absolute = FALSE): string {
    return CRM_Utils_System::url('civicrm/navboard/' . $board['name'], 'reset=1', $absolute);
  }

  /**
   * Shared CSS for the board and layout editor.
   */
  public static function addResources(): void {
    Civi::resources()->addStyleFile(E::LONG_NAME, 'css/navboard.css');
  }

}
