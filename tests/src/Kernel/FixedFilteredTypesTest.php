<?php

declare(strict_types=1);

namespace Drupal\Tests\yse_views_style_plugins\Kernel;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Tests the content types that templates get for filters without a form.
 */
#[Group('yse_views_style_plugins')]
#[RunTestsInSeparateProcesses]
class FixedFilteredTypesTest extends FilteredTypesTestBase {

  /**
   * {@inheritdoc}
   */
  public static function filters(): array {
    $article = ['article' => 'article'];
    return [
      'no filter' => [NULL, [], ''],
      'one type' => [['value' => ['article' => 'article']], [], 'article'],
      'two types' => [['value' => ['article' => 'article', 'page' => 'page']], [], 'article,page'],
      'is none of' => [['value' => $article, 'operator' => 'not in'], [], ''],
      'no filter, unrelated address' => [NULL, ['type' => 'page'], ''],
      'one type, unrelated address' => [['value' => $article], ['type' => 'page'], 'article'],
      'one type, unrelated nested address' => [['value' => $article], ['type' => [['page']]], 'article'],
    ];
  }

}
