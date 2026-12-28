<?php

declare(strict_types=1);

namespace Drupal\Tests\yse_views_style_plugins\Kernel;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Tests the content types that templates get for grouped exposed filters.
 */
#[Group('yse_views_style_plugins')]
#[RunTestsInSeparateProcesses]
class GroupedFilteredTypesTest extends FilteredTypesTestBase {

  /**
   * {@inheritdoc}
   */
  public static function filters(): array {
    $article = ['article' => 'article'];
    $grouped = [
      'exposed' => TRUE,
      'expose' => ['identifier' => 'type', 'operator' => 'type_op', 'operator_id' => 'type_op'],
      'is_grouped' => TRUE,
      'group_info' => [
        'label' => 'Kind',
        'identifier' => 'kind',
        'optional' => TRUE,
        'widget' => 'select',
        'multiple' => FALSE,
        'default_group' => 'All',
        'group_items' => [
          1 => ['title' => 'Both', 'operator' => 'in', 'value' => $article + ['page' => 'page']],
          2 => ['title' => 'Other', 'operator' => 'not in', 'value' => $article],
        ],
      ],
    ];
    return [
      'grouped, not used' => [$grouped, [], ''],
      'grouped, first group' => [$grouped, ['kind' => '1'], 'article,page'],
      'grouped, second group is none of' => [$grouped, ['kind' => '2'], ''],
      'grouped, Any' => [$grouped, ['kind' => 'All'], 'All'],
    ];
  }

}
