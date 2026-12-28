<?php

declare(strict_types=1);

namespace Drupal\Tests\yse_views_style_plugins\Kernel;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Tests the content types that templates get for exposed filters.
 */
#[Group('yse_views_style_plugins')]
#[RunTestsInSeparateProcesses]
class ExposedFilteredTypesTest extends FilteredTypesTestBase {

  /**
   * {@inheritdoc}
   */
  public static function filters(): array {
    $exposed = fn(string $identifier, array $value = []) => [
      'value' => $value,
      'exposed' => TRUE,
      'expose' => ['identifier' => $identifier, 'operator_id' => '', 'multiple' => TRUE],
    ];
    $single = $exposed('type');
    $single['expose']['multiple'] = FALSE;
    return [
      'exposed, not used' => [$exposed('type'), [], ''],
      'exposed, chosen' => [$exposed('type'), ['type' => ['page' => 'page']], 'page'],
      'exposed, replaces the default' => [
        $exposed('type', ['article' => 'article']),
        ['type' => ['page' => 'page']],
        'page',
      ],
      'exposed, other name in the address' => [$exposed('kind'), ['kind' => ['page' => 'page']], 'page'],
      'exposed, Any' => [$single, ['type' => 'All'], 'All'],
      'exposed, unrelated address' => [$exposed('kind'), ['type' => 'page'], ''],
      'exposed, is none of' => [
        ['operator' => 'not in'] + $exposed('type'),
        ['type' => ['page' => 'page']],
        '',
      ],
    ];
  }

}
