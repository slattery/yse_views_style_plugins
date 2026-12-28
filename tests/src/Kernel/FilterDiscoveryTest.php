<?php

declare(strict_types=1);

namespace Drupal\Tests\yse_views_style_plugins\Kernel;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Tests the service that finds the values of a filter.
 */
#[Group('yse_views_style_plugins')]
#[RunTestsInSeparateProcesses]
class FilterDiscoveryTest extends StylePluginsKernelTestBase {

  /**
   * Tests the labels of the chosen values.
   */
  public function testLabels(): void {
    $discovery = $this->container->get('yse_views_style_plugins.filter_discovery');
    $this->createView('yse_slider', [], ['value' => ['article' => 'article', 'page' => 'page']]);
    $view = $this->getView();
    $view->setDisplay('plain');
    $view->build();
    $this->assertSame(
      ['article' => 'Article', 'page' => 'Page'],
      $discovery->getSelectedFilterLabels($view, 'type'),
    );
    $this->assertSame([], $discovery->getSelectedFilterLabels($view, 'field_tags'));
  }

  /**
   * Tests theme suggestions for a view without an initialized style.
   */
  public function testSuggestionsWithoutStyle(): void {
    $this->createView('yse_slider');
    $view = $this->getView();
    $view->setDisplay('plain');
    $suggestions = [];
    yse_views_style_plugins_theme_suggestions_views_view_fields_alter($suggestions, ['view' => $view]);
    $this->assertSame([], $suggestions);
    $view->initStyle();
    yse_views_style_plugins_theme_suggestions_views_view_fields_alter($suggestions, ['view' => $view]);
    $this->assertSame(['views_view_fields__yse_slider'], $suggestions);
  }

}
