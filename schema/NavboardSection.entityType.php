<?php
use CRM_Navboard_ExtensionUtil as E;

return [
  'name' => 'NavboardSection',
  'table' => 'civicrm_navboard_section',
  'class' => 'CRM_Navboard_DAO_NavboardSection',
  'getInfo' => fn() => [
    'title' => E::ts('Navigation Board Section'),
    'title_plural' => E::ts('Navigation Board Sections'),
    'description' => E::ts('A headed group of tiles on a navigation board.'),
    'log' => TRUE,
    'label_field' => 'title',
  ],
  'getPaths' => fn() => [
    'add' => 'civicrm/admin/navboard/section?reset=1&action=add&page_id=[page_id]',
    'update' => 'civicrm/admin/navboard/section?reset=1&action=update&id=[id]',
    'delete' => 'civicrm/admin/navboard/section?reset=1&action=delete&id=[id]',
  ],
  'getIndices' => fn() => [],
  'getFields' => fn() => [
    'id' => [
      'title' => E::ts('ID'),
      'sql_type' => 'int unsigned',
      'input_type' => 'Number',
      'required' => TRUE,
      'description' => E::ts('Unique NavboardSection ID'),
      'primary_key' => TRUE,
      'auto_increment' => TRUE,
    ],
    'page_id' => [
      'title' => E::ts('Board'),
      'sql_type' => 'int unsigned',
      'input_type' => 'EntityRef',
      'required' => TRUE,
      'entity_reference' => [
        'entity' => 'NavboardPage',
        'key' => 'id',
        'on_delete' => 'CASCADE',
      ],
    ],
    'title' => [
      'title' => E::ts('Heading'),
      'sql_type' => 'varchar(255)',
      'input_type' => 'Text',
      'required' => TRUE,
    ],
    'description' => [
      'title' => E::ts('Description'),
      'sql_type' => 'text',
      'input_type' => 'TextArea',
      'description' => E::ts('Optional text shown under the heading.'),
    ],
    'icon' => [
      'title' => E::ts('Icon'),
      'sql_type' => 'varchar(255)',
      'input_type' => 'Text',
      'default' => NULL,
    ],
    'weight' => [
      'title' => E::ts('Order'),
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
