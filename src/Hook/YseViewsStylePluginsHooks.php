<?php

declare(strict_types=1);

namespace Drupal\yse_views_style_plugins\Hook;

use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Routing\RouteMatchInterface;
use Drupal\Core\StringTranslation\StringTranslationTrait;
use Drupal\Core\Url;

/**
 * Hook implementations for yse_views_style_plugins.
 */
class YseViewsStylePluginsHooks {

  use StringTranslationTrait;

  /**
   * Implements hook_help().
   */
  #[Hook('help')]
  public function help(string $route_name, RouteMatchInterface $route_match): ?string {
    if ($route_name !== 'help.page.yse_views_style_plugins') {
      return NULL;
    }
    $topic = Url::fromRoute('help.help_topic', ['id' => 'yse_views_style_plugins.formats']);
    return '<h2>' . $this->t('About') . '</h2>'
      . '<p>' . $this->t('The YSE Views Style Plugins module adds two formats to Views, YSE Slider and YSE GridX. They add CSS classes for a layout, and the theme provides the styling. See <a href=":topic">Showing a view as a slider or grid</a> for details.', [':topic' => $topic->toString()]) . '</p>';
  }

}
