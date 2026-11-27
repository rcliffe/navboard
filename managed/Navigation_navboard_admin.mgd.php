<?php
declare(strict_types = 1);

use CRM_Navboard_ExtensionUtil as E;

return [
  [
    'name' => 'Navigation_navboard_admin',
    'entity' => 'Navigation',
    'cleanup' => 'always',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'label' => E::ts('Navigation Boards'),
        'name' => 'navboard_admin',
        'url' => 'civicrm/admin/navboard?reset=1',
        'icon' => 'crm-i fa-table-cells-large',
        'permission' => ['administer CiviCRM'],
        'permission_operator' => '',
        'parent_id.name' => 'Customize Data and Screens',
        'is_active' => TRUE,
        'domain_id' => 'current_domain',
      ],
      'match' => ['domain_id', 'name'],
    ],
  ],
];
