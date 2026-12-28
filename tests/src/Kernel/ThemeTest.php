<?php

declare(strict_types=1);

namespace Drupal\Tests\yse_views_style_plugins\Kernel;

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
    $this->useTestTheme();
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

}
