# Adding a format

This example adds a format called YSE Carousel.

## 1. Create the plugin

Create `src/Plugin/views/style/YseCarousel.php`:

```php
namespace Drupal\yse_views_style_plugins\Plugin\views\style;

use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\views\Attribute\ViewsStyle;
use Drupal\views\Plugin\views\style\StylePluginBase;

/**
 * Style plugin to render rows in a carousel.
 */
#[ViewsStyle(
  id: 'yse_carousel',
  title: new TranslatableMarkup('YSE Carousel'),
  help: new TranslatableMarkup('Renders rows in a carousel.'),
  theme: 'views_view_yse_carousel',
  display_types: ['normal'],
)]
class YseCarousel extends StylePluginBase {

  /**
   * {@inheritdoc}
   */
  protected $usesRowPlugin = TRUE;

  /**
   * {@inheritdoc}
   */
  protected $usesGrouping = FALSE;

  /**
   * {@inheritdoc}
   */
  protected function defineOptions() {
    $options = parent::defineOptions();
    $options['autoplay'] = ['default' => FALSE];
    return $options;
  }

  /**
   * {@inheritdoc}
   */
  public function buildOptionsForm(&$form, FormStateInterface $form_state) {
    parent::buildOptionsForm($form, $form_state);
    $form['autoplay'] = [
      '#title' => $this->t('Autoplay'),
      '#type' => 'checkbox',
      '#default_value' => $this->options['autoplay'],
    ];
  }

}
```

## 2. Describe the settings

Add the settings to `config/schema/yse_views_style_plugins.schema.yml`:

```yaml
views.style.yse_carousel:
  type: views_style
  label: 'YSE Carousel'
  mapping:
    autoplay:
      type: boolean
      label: 'Autoplay'
```

## 3. Create the template

Create `templates/views-view-yse-carousel.html.twig`. Views finds it by the
`theme` of the plugin, with hyphens in place of underscores.

```twig
<div class="section--yse-carousel"{{ options.autoplay ? ' data-autoplay' }}>
  {% for row in rows %}
    <div{{ row.attributes.addClass('yse-carousel-item') }}>
      {{ row.content }}
    </div>
  {% endfor %}
</div>
```

## 4. Prepare the variables

Add a method to `src/Hook/YseViewsStylePluginsThemeHooks.php`. Views finds it by
name: `preprocess`, then the `theme` of the plugin in camel case.

```php
public function preprocessViewsViewYseCarousel(array &$variables): void {
  $this->viewsThemeHooks->preprocessViewsViewUnformatted($variables);
  yse_views_style_plugins_preprocess_views_view_unformatted($variables);
}
```

The first line prepares the rows. The second adds `options` and
`filtered_types`.

For a separate template for the fields in a row, add the plugin ID to the list
in `yse_views_style_plugins_theme_suggestions_views_view_fields_alter()`.

## 5. Clear the caches and add tests

Run `drush cache:rebuild`, and add the format to the tests in
`tests/src/Kernel/StylePluginsTest.php`.
