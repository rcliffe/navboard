<?php
use CRM_Navboard_ExtensionUtil as E;

return [
  'name' => 'NavboardPage',
  'table' => 'civicrm_navboard_page',
  'class' => 'CRM_Navboard_DAO_NavboardPage',
  'getInfo' => fn() => [
    'title' => E::ts('Navigation Board'),
    'title_plural' => E::ts('Navigation Boards'),
    'description' => E::ts('A page of tiles linking to other CiviCRM pages.'),
    'log' => TRUE,
    'label_field' => 'title',
    'icon' => 'fa-table-cells-large',
  ],
  'getPaths' => fn() => [
    'browse' => 'civicrm/admin/navboard',
    'add' => 'civicrm/admin/navboard/edit?reset=1&action=add',
    'update' => 'civicrm/admin/navboard/edit?reset=1&action=update&id=[id]',
    'delete' => 'civicrm/admin/navboard/edit?reset=1&action=delete&id=[id]',
    'view' => 'civicrm/navboard/[name]',
  ],
  'getIndices' => fn() => [
    'UI_name' => [
      'fields' => ['name' => TRUE],
      'unique' => TRUE,
    ],
  ],
  'getFields' => fn() => [
    'id' => [
      'title' => E::ts('ID'),
      'sql_type' => 'int unsigned',
      'input_type' => 'Number',
      'required' => TRUE,
      'description' => E::ts('Unique NavboardPage ID'),
      'primary_key' => TRUE,
      'auto_increment' => TRUE,
    ],
    'name' => [
      'title' => E::ts('URL Name'),
      'sql_type' => 'varchar(64)',
      'input_type' => 'Text',
      'required' => TRUE,
      'description' => E::ts('Machine name, used in the page address civicrm/navboard/{name}.'),
    ],
    'title' => [
      'title' => E::ts('Title'),
      'sql_type' => 'varchar(255)',
      'input_type' => 'Text',
      'required' => TRUE,
    ],
    'description' => [
      'title' => E::ts('Introduction'),
      'sql_type' => 'text',
      'input_type' => 'TextArea',
      'description' => E::ts('Optional text shown at the top of the page.'),
    ],
    'permission' => [
      'title' => E::ts('Required Permission'),
      'sql_type' => 'varchar(255)',
      'input_type' => 'Text',
      'description' => E::ts('Permission needed to view the board (in addition to "access CiviCRM").'),
    ],
    'menu_parent_id' => [
      'title' => E::ts('Menu Parent'),
      'sql_type' => 'int unsigned',
      'input_type' => 'Select',
      'description' => E::ts('Navigation menu item to list this board under. Empty = not in the menu.'),
      'pseudoconstant' => [
        'table' => 'civicrm_navigation',
        'key_column' => 'id',
        'label_column' => 'label',
      ],
    ],
    'menu_icon' => [
      'title' => E::ts('Menu Icon'),
      'sql_type' => 'varchar(255)',
      'input_type' => 'Text',
      'default' => NULL,
    ],
    'menu_weight' => [
      'title' => E::ts('Menu Order'),
      'sql_type' => 'int',
      'input_type' => 'Number',
      'required' => TRUE,
      'default' => 0,
    ],
    'is_active' => [
      'title' => E::ts('Enabled'),
      'sql_type' => 'boolean',
      'input_type' => 'CheckBox',
      'required' => TRUE,
      'default' => TRUE,
    ],
  ],
];
