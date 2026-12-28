<?php

declare(strict_types=1);

namespace Drupal\Tests\yse_views_style_plugins\Kernel;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Tests the variables and template names that themes can use.
 */
#[Group('yse_views_style_plugins')]
#[RunTestsInSeparateProcesses]
class ThemeTest extends StylePluginsKernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();
    $this->container->get('theme_installer')->install(['yse_views_style_plugins_theme']);
    $this->config('system.theme')->set('default', 'yse_views_style_plugins_theme')->save();
  }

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
   * Tests that each style has its own template for rows with fields.
   */
  public function testFieldsTemplate(): void {
    $this->createView('yse_slider');
    $this->assertStringContainsString('[fields yse_slider]', $this->renderDisplay('plain'));
  }

  /**
   * Tests that other styles keep their template for rows with fields.
   */
  public function testOtherStyle(): void {
    $this->createView('default', ['row_class' => 'my-row']);
    $html = $this->renderDisplay('plain');
    $this->assertStringNotContainsString('[fields', $html);
    // Unformatted lists get the options too.
    $this->assertStringContainsString('[style row_class=my-row]', $html);
  }

  /**
   * Tests that a template for one display gets the same variables.
   */
  public function testDisplayTemplate(): void {
    $this->createView('yse_gridx', ['layout' => 'two-up']);
    $html = $this->renderDisplay('special');
    $this->assertStringContainsString('[special row_class= layout=two-up]', $html);
    $this->assertStringContainsString('One article', $html);
  }

  /**
   * Provides filters on content type and the types that templates get.
   */
  public static function filters(): array {
    $exposed = fn(string $identifier, array $value = []) => [
      'value' => $value,
      'exposed' => TRUE,
      'expose' => ['identifier' => $identifier, 'operator_id' => '', 'multiple' => TRUE],
    ];
    return [
      'no filter' => [NULL, [], ''],
      'one type' => [['value' => ['article' => 'article']], [], 'article'],
      'two types' => [['value' => ['article' => 'article', 'page' => 'page']], [], 'article,page'],
      'exposed, not used' => [$exposed('type'), [], ''],
      'exposed, chosen' => [$exposed('type'), ['type' => ['page' => 'page']], 'page'],
      'exposed, replaces the default' => [
        $exposed('type', ['article' => 'article']),
        ['type' => ['page' => 'page']],
        'page',
      ],
    ];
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
