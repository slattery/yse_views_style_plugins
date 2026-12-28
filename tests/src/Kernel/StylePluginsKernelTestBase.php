<?php

declare(strict_types=1);

namespace Drupal\Tests\yse_views_style_plugins\Kernel;

use Drupal\KernelTests\KernelTestBase;
use Drupal\Tests\user\Traits\UserCreationTrait;
use Drupal\node\Entity\Node;
use Drupal\node\Entity\NodeType;
use Drupal\views\Entity\View;
use Drupal\views\ViewExecutable;
use Drupal\views\Views;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;

/**
 * Base class for tests with a view of content.
 */
abstract class StylePluginsKernelTestBase extends KernelTestBase {

  use UserCreationTrait;

  /**
   * {@inheritdoc}
   */
  protected static $modules = [
    'system',
    'user',
    'node',
    'field',
    'text',
    'filter',
    'views',
    'yse_views_style_plugins',
  ];

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();
    $this->installEntitySchema('user');
    $this->installEntitySchema('node');
    $this->installSchema('node', ['node_access']);
    $this->installConfig(['system', 'user', 'filter', 'node']);
    foreach (['article', 'page'] as $type) {
      NodeType::create(['type' => $type, 'name' => ucfirst($type)])->save();
      Node::create(['type' => $type, 'title' => "One $type", 'uid' => 2])->save();
    }
    $this->setUpCurrentUser(['uid' => 2], ['access content']);
  }

  /**
   * Creates a view of titles with several embed displays.
   *
   * @param string $style
   *   The ID of the style plugin.
   * @param array $style_options
   *   Its options.
   * @param array|null $type_filter
   *   Options for a filter on content type, or NULL for no filter.
   */
  protected function createView(string $style, array $style_options = [], ?array $type_filter = NULL): void {
    $display = fn(string $id, string $plugin, array $options = []) => [
      'id' => $id,
      'display_title' => $id,
      'display_plugin' => $plugin,
      'position' => 0,
      'display_options' => $options,
    ];
    $handler = fn(string $field, string $plugin) => [
      'id' => $field,
      'table' => 'node_field_data',
      'field' => $field,
      'relationship' => 'none',
      'entity_type' => 'node',
      'entity_field' => $field,
      'plugin_id' => $plugin,
    ];
    $filters = $type_filter === NULL ? [] : ['type' => $type_filter + $handler('type', 'bundle')];
    View::create([
      'id' => 'articles',
      'label' => 'Articles',
      'base_table' => 'node_field_data',
      'base_field' => 'nid',
      'display' => [
        'default' => $display('default', 'default', [
          'title' => 'All articles',
          'access' => ['type' => 'none', 'options' => []],
          'cache' => ['type' => 'none', 'options' => []],
          'pager' => ['type' => 'none', 'options' => []],
          'style' => ['type' => $style, 'options' => $style_options],
          'row' => ['type' => 'fields', 'options' => []],
          'fields' => ['title' => $handler('title', 'field')],
          'sorts' => ['nid' => $handler('nid', 'standard')],
          'filters' => $filters,
        ]),
        'plain' => $display('plain', 'embed'),
        'special' => $display('special', 'embed'),
        'top_exclusive_rows' => $display('top_exclusive_rows', 'embed'),
        'rest_remainder_rows' => $display('rest_remainder_rows', 'embed'),
      ],
    ])->save();
  }

  /**
   * Loads the view for a request with a query string.
   */
  protected function getView(array $query = []): ViewExecutable {
    $request = Request::create('/', 'GET', $query);
    $request->setSession(new Session(new MockArraySessionStorage()));
    $view = Views::getView('articles');
    $view->setRequest($request);
    return $view;
  }

  /**
   * Renders a display and sets the result as the raw content of the test.
   */
  protected function renderDisplay(string $display, array $query = []): string {
    $build = $this->getView($query)->preview($display);
    $html = (string) $this->container->get('renderer')->renderInIsolation($build);
    $this->setRawContent($html);
    return $html;
  }

  /**
   * Turns on the test theme, whose templates print their variables.
   */
  protected function useTestTheme(): void {
    $this->container->get('theme_installer')->install(['yse_views_style_plugins_theme']);
    $this->config('system.theme')->set('default', 'yse_views_style_plugins_theme')->save();
  }

}
