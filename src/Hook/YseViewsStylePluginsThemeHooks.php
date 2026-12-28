<?php

declare(strict_types=1);

namespace Drupal\yse_views_style_plugins\Hook;

use Drupal\Core\DependencyInjection\AutowireTrait;
use Drupal\Core\DependencyInjection\ContainerInjectionInterface;
use Drupal\views\Hook\ViewsThemeHooks;

/**
 * Prepares the variables for the templates of the two styles.
 *
 * Views finds this class and its methods by name. Don't rename them.
 *
 * @see \Drupal\views\Hook\ViewsThemeHooks::theme()
 */
class YseViewsStylePluginsThemeHooks implements ContainerInjectionInterface {

  use AutowireTrait;

  public function __construct(
    protected readonly ViewsThemeHooks $viewsThemeHooks,
  ) {}

  /**
   * Prepares variables for views-view-yse-slider.html.twig.
   *
   * @param array $variables
   *   An associative array containing:
   *   - view: The view object.
   *   - rows: An array of row items.
   */
  public function preprocessViewsViewYseSlider(array &$variables): void {
    $this->viewsThemeHooks->preprocessViewsViewUnformatted($variables);
    yse_views_style_plugins_preprocess_views_view_unformatted($variables);
  }

  /**
   * Prepares variables for views-view-yse-gridx.html.twig.
   *
   * @param array $variables
   *   An associative array containing:
   *   - view: The view object.
   *   - rows: An array of row items.
   */
  public function preprocessViewsViewYseGridx(array &$variables): void {
    $this->viewsThemeHooks->preprocessViewsViewUnformatted($variables);
    yse_views_style_plugins_preprocess_views_view_unformatted($variables);
  }

}
