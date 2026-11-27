<?php
use CRM_Navboard_ExtensionUtil as E;

return [
  'name' => 'NavboardTile',
  'table' => 'civicrm_navboard_tile',
  'class' => 'CRM_Navboard_DAO_NavboardTile',
  'getInfo' => fn() => [
    'title' => E::ts('Navigation Board Tile'),
    'title_plural' => E::ts('Navigation Board Tiles'),
    'description' => E::ts('A link tile within a navigation board section.'),
    'log' => TRUE,
    'label_field' => 'title',
  ],
  'getPaths' => fn() => [
    'add' => 'civicrm/admin/navboard/tile?reset=1&action=add&section_id=[section_id]',
    'update' => 'civicrm/admin/navboard/tile?reset=1&action=update&id=[id]',
    'delete' => 'civicrm/admin/navboard/tile?reset=1&action=delete&id=[id]',
  ],
  'getIndices' => fn() => [],
  'getFields' => fn() => [
    'id' => [
      'title' => E::ts('ID'),
      'sql_type' => 'int unsigned',
      'input_type' => 'Number',
      'required' => TRUE,
      'description' => E::ts('Unique NavboardTile ID'),
      'primary_key' => TRUE,
      'auto_increment' => TRUE,
    ],
    'section_id' => [
      'title' => E::ts('Section'),
      'sql_type' => 'int unsigned',
      'input_type' => 'EntityRef',
      'required' => TRUE,
      'entity_reference' => [
        'entity' => 'NavboardSection',
        'key' => 'id',
        'on_delete' => 'CASCADE',
      ],
    ],
    'title' => [
      'title' => E::ts('Title'),
      'sql_type' => 'varchar(255)',
      'input_type' => 'Text',
      'required' => TRUE,
    ],
    'description' => [
      'title' => E::ts('Description'),
      'sql_type' => 'text',
      'input_type' => 'TextArea',
    ],
    'url' => [
      'title' => E::ts('Link'),
      'sql_type' => 'varchar(1024)',
      'input_type' => 'Text',
      'required' => TRUE,
      'description' => E::ts('CiviCRM path such as civicrm/contact/add?reset=1&ct=Individual, or a full https:// address.'),
    ],
    'icon' => [
      'title' => E::ts('Icon'),
      'sql_type' => 'varchar(255)',
      'input_type' => 'Text',
      'default' => NULL,
    ],
    'color' => [
      'title' => E::ts('Colour'),
      'sql_type' => 'varchar(32)',
      'input_type' => 'Color',
      'default' => NULL,
    ],
    'permission' => [
      'title' => E::ts('Required Permission'),
      'sql_type' => 'varchar(255)',
      'input_type' => 'Text',
      'description' => E::ts('Hide the tile from users without this permission.'),
    ],
    'open_in_new_tab' => [
      'title' => E::ts('Open in New Tab'),
      'sql_type' => 'boolean',
      'input_type' => 'CheckBox',
      'required' => TRUE,
      'default' => FALSE,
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
