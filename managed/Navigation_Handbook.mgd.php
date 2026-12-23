<?php

declare(strict_types = 1);

use Civi\Api4\Navigation;
use CRM_Handbook_ExtensionUtil as E;

// Migrated or customised menus can lack core's Support menu; the entry is then top-level.
$hasSupportMenu = Navigation::get(FALSE)
  ->selectRowCount()
  ->addWhere('domain_id', '=', 'current_domain')
  ->addWhere('name', '=', 'Support')
  ->execute()
  ->count() === 1;

return [
  [
    'name' => 'Navigation_Handbook',
    'entity' => 'Navigation',
    'cleanup' => 'always',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'domain_id' => 'current_domain',
        'name' => 'handbook_manual',
        'label' => E::ts('Handbook'),
        'url' => 'civicrm/handbook',
        'permission' => ['access handbook'],
        ...($hasSupportMenu ? ['parent_id.name' => 'Support'] : ['parent_id' => NULL]),
        'is_active' => TRUE,
        'weight' => 0,
      ],
      'match' => ['domain_id', 'name'],
    ],
  ],
];
