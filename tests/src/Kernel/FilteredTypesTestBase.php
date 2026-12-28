<?php

declare(strict_types=1);

namespace Drupal\Tests\yse_views_style_plugins\Kernel;

use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Base class for tests of the content types that templates get.
 *
 * There is a class for each kind of filter, so that they can run in parallel.
 */
abstract class FilteredTypesTestBase extends StylePluginsKernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();
    $this->useTestTheme();
  }

  /**
   * Provides a filter, the query string and the types that templates get.
   */
  abstract public static function filters(): array;

  /**
   * Returns what the test theme's templates printed for "filtered_types".
   *
   * @return string[]
   *   The value in the template of the view and in that of the style.
   */
  protected function getFilteredTypes(string $display, array $query = []): array {
    $html = $this->renderDisplay($display, $query);
    $types = [];
    foreach (['view', 'style'] as $template) {
      $this->assertSame(1, preg_match("/\[$template types=(.*?)\]/", $html, $match));
      $types[] = $match[1];
    }
    return $types;
  }

  /**
   * Tests the content types that the templates get.
   */
  #[DataProvider('filters')]
  public function testFilteredTypes(?array $filter, array $query, string $expected): void {
    foreach (['yse_slider', 'yse_gridx', 'default'] as $style) {
      $this->createView($style, [], $filter);
      foreach (['top_exclusive_rows', 'rest_remainder_rows'] as $display) {
        $this->assertSame([$expected, $expected], $this->getFilteredTypes($display, $query), "$style, $display");
      }
      // Other displays don't get them.
      $this->assertSame(['', ''], $this->getFilteredTypes('plain', $query));
      $this->container->get('entity_type.manager')->getStorage('view')->load('articles')->delete();
    }
  }

}
