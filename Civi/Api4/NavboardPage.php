<?php
declare(strict_types = 1);

namespace Civi\Api4;

/**
 * NavboardPage entity.
 *
 * Provided by the navboard extension.
 *
 * @package Civi\Api4
 */
class NavboardPage extends Generic\DAOEntity {

  public static function permissions(): array {
    return [
      'meta' => ['access CiviCRM'],
      'get' => ['access CiviCRM'],
      'default' => ['administer CiviCRM'],
    ];
  }

}
