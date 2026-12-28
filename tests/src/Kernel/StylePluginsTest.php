<?php

declare(strict_types=1);

namespace Drupal\Tests\yse_views_style_plugins\Kernel;

use Drupal\Core\Form\FormState;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Tests the output and the settings of the two styles.
 */
#[Group('yse_views_style_plugins')]
#[RunTestsInSeparateProcesses]
class StylePluginsTest extends StylePluginsKernelTestBase {

  /**
   * The styles: plugin ID, class prefix and layouts.
   */
  public static function styles(): array {
    return [
      'slider' => ['yse_slider', 'yse-slider', ['', 'one-up', 'two-up', 'three-up', 'four-up', 'five-up']],
      'gridx' => ['yse_gridx', 'yse-gridx', ['', 'one-up', 'two-up', 'three-up']],
    ];
  }

  /**
   * Tests the HTML without settings.
   */
  #[DataProvider('styles')]
  public function testDefaults(string $style, string $class): void {
    $this->createView($style);
    $this->renderDisplay('plain');
    $wrappers = $this->cssSelect("div.section--$class");
    $this->assertCount(1, $wrappers);
    $this->assertSame("section--$class", trim((string) $wrappers[0]['class'], ' '));
    $items = $this->cssSelect("div.section--$class > div.$class-item");
    $this->assertCount(2, $items);
    $this->assertStringContainsString('One article', $items[0]->asXML());
    $this->assertStringContainsString('One page', $items[1]->asXML());
    // The title of the view is not part of the style.
    $this->assertCount(0, $this->cssSelect('h3'));
  }

  /**
   * Tests the wrapper class and the layout.
   */
  #[DataProvider('styles')]
  public function testOptions(string $style, string $class): void {
    $this->createView($style, ['wrapper_class' => 'one two', 'layout' => 'three-up']);
    $this->renderDisplay('plain');
    $this->assertCount(1, $this->cssSelect("div.section--$class.one.two.layout-three-up"));
  }

  /**
   * Tests that only the slider has row classes.
   */
  #[DataProvider('styles')]
  public function testRowClass(string $style, string $class): void {
    $this->createView($style, $style === 'yse_slider' ? ['row_class' => 'my-row'] : []);
    $this->renderDisplay('plain');
    $this->assertCount($style === 'yse_slider' ? 2 : 0, $this->cssSelect(".$class-item.my-row"));
  }

  /**
   * Tests the settings form.
   */
  #[DataProvider('styles')]
  public function testForm(string $style, string $class, array $layouts): void {
    $this->createView($style, ['wrapper_class' => 'one', 'layout' => 'two-up']);
    $view = $this->getView();
    $view->setDisplay('plain');
    $view->initStyle();
    $form = [];
    $view->style_plugin->buildOptionsForm($form, new FormState());
    $this->assertSame('one', $form['wrapper_class']['#default_value']);
    $this->assertSame('two-up', $form['layout']['#default_value']);
    $this->assertSame($layouts, array_keys($form['layout']['#options']));
    $this->assertSame($style === 'yse_slider', isset($form['row_class']));
    $this->assertArrayNotHasKey('grouping', $form);
  }

}
