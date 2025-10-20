# YSE Views Style Plugins - Development Guide

## Architecture

### Plugin System

This module leverages Drupal's plugin discovery system to register Views style plugins. Each plugin extends `StylePluginBase` and is decorated with a `@ViewsStyle` annotation.

#### Plugin Structure

```php
@ViewsStyle(
  id = "yse_slider",
  title = @Translation("YSE Slider"),
  help = @Translation("Renders rows for a custom slider."),
  theme = "views_view_yse_slider",
  display_types = {"normal"}
)
```

- `id`: Machine name for the plugin (used in Views configuration)
- `title`: Human-readable name shown in Views UI
- `help`: Description shown in Views format selector
- `theme`: Theme hook name (converted to template filename with hyphens)
- `display_types`: Supported display types (normal, block, page, etc.)

### Plugin Configuration

Each plugin can define custom configuration options via:

1. **`defineOptions()`** - Set default values for configuration
2. **`buildOptionsForm()`** - Add form elements to Views UI

```php
protected function defineOptions() {
  $options = parent::defineOptions();
  $options['wrapper_class'] = ['default' => ''];
  return $options;
}

public function buildOptionsForm(&$form, FormStateInterface $form_state) {
  parent::buildOptionsForm($form, $form_state);
  $form['wrapper_class'] = [
    '#title' => $this->t('Wrapper class'),
    '#type' => 'textfield',
    '#default_value' => $this->options['wrapper_class'],
  ];
}
```

### Plugin Properties

Key properties that affect behavior:

- **`$usesGrouping`** (bool) - Whether style supports row grouping (typically FALSE)
- **`$usesRowClass`** (bool) - Whether custom CSS classes can be added to rows (TRUE)
- **`$usesRowPlugin`** (bool) - Whether row formatting plugins should be used (TRUE)

## Template Processing

### Template Hooks

Drupal converts plugin theme hooks to template filenames:

- Hook: `views_view_yse_slider`
- Template: `views-view-yse-slider.html.twig`

### Preprocessing Flow

1. Plugin class renders rows using row formatters
2. `template_preprocess_views_view_yse_slider()` hook in `.module` file is called
3. Preprocessing function prepares variables for template
4. Template renders with prepared variables

### Standard Preprocessing

```php
function template_preprocess_views_view_yse_slider(&$variables) {
  // Call parent preprocessing for standard row handling
  template_preprocess_views_view_unformatted($variables);

  // Add custom variables
  $view = $variables['view'];
  $variables['options'] = $view->style_plugin->options;
}
```

The `template_preprocess_views_view_unformatted()` call handles:
- Row rendering
- Attribute preparation
- CSS class application
- View title and header/footer

## Adding a New Style Plugin

### Step 1: Create Plugin Class

File: `src/Plugin/views/style/YseCarousel.php`

```php
namespace Drupal\yse_views_style_plugins\Plugin\views\style;

use Drupal\Core\Form\FormStateInterface;
use Drupal\views\Plugin\views\style\StylePluginBase;

/**
 * @ViewsStyle(
 *   id = "yse_carousel",
 *   title = @Translation("YSE Carousel"),
 *   help = @Translation("Renders rows in a carousel format."),
 *   theme = "views_view_yse_carousel",
 *   display_types = {"normal"}
 * )
 */
class YseCarousel extends StylePluginBase {

  protected $usesGrouping = FALSE;
  protected $usesRowClass = TRUE;
  protected $usesRowPlugin = TRUE;

  protected function defineOptions() {
    $options = parent::defineOptions();
    $options['items_per_view'] = ['default' => 3];
    $options['autoplay'] = ['default' => FALSE];
    return $options;
  }

  public function buildOptionsForm(&$form, FormStateInterface $form_state) {
    parent::buildOptionsForm($form, $form_state);

    $form['items_per_view'] = [
      '#title' => $this->t('Items per view'),
      '#type' => 'number',
      '#default_value' => $this->options['items_per_view'],
      '#min' => 1,
    ];

    $form['autoplay'] = [
      '#title' => $this->t('Autoplay'),
      '#type' => 'checkbox',
      '#default_value' => $this->options['autoplay'],
    ];
  }
}
```

### Step 2: Create Template

File: `templates/views-view-yse-carousel.html.twig`

```twig
{#
/**
 * @file
 * Theme override for YSE Carousel style.
 */
#}
{% if title %}
  <h3>{{ title }}</h3>
{% endif %}

<div class="yse-carousel-wrapper" data-autoplay="{{ options.autoplay ? 'true' : 'false' }}" data-items="{{ options.items_per_view }}">
  {% for row in rows %}
    <div{{ row.attributes.addClass('yse-carousel-item') }}>
      {{ row.content }}
    </div>
  {% endfor %}
</div>
```

### Step 3: Add Preprocessing

File: `yse_views_style_plugins.module`

```php
function template_preprocess_views_view_yse_carousel(&$variables) {
  template_preprocess_views_view_unformatted($variables);
  $view = $variables['view'];
  $variables['options'] = $view->style_plugin->options;
}
```

### Step 4: Clear Cache

```bash
drush cr
```

## Libraries

The shared library `yse-views-style-plugins` is defined in `yse_views_style_plugins.libraries.yml`:

```yaml
yse-views-style-plugins:
  version: 1.x
  css:
    theme:
      css/yse-views-style-plugins.css: {}
  js:
    js/yse-views-style-plugins.js: {}
```

### Attaching to Views Templates

To use the library in preprocessing:

```php
function template_preprocess_views_view_yse_slider(&$variables) {
  template_preprocess_views_view_unformatted($variables);
  $variables['#attached']['library'][] = 'yse_views_style_plugins/yse-views-style-plugins';
}
```

## Testing

### Manual Testing

1. Create a View with multiple items
2. Configure the format to use a YSE style plugin
3. Preview the view to verify output
4. Check browser console for JavaScript errors
5. Verify CSS classes are applied correctly

### Checking Plugin Discovery

Verify the plugin is discoverable:

```bash
drush ev "print_r(\Drupal::service('plugin.manager.views.style')->getDefinitions());"
```

### Debugging

Check Drupal logs:

```bash
drush watchdog:show --count=20
```

Enable debug mode in `settings.php`:

```php
$settings['twig_debug'] = TRUE;
$settings['container_yamls'][] = DRUPAL_ROOT . '/sites/development.services.yml';
```

## Code Style

This module follows Drupal coding standards:

- **PHP Version**: 8.3+
- **Indentation**: 2 spaces
- **Line Length**: 120 characters
- **Namespaces**: PSR-4 (`Drupal\yse_views_style_plugins`)
- **PHPDoc**: Required for classes and public methods

Run PHPCS:

```bash
phpcs src/ --standard=Drupal
```

## Common Issues

### Plugin Not Appearing in Views

**Cause**: Plugin not discovered or cache not cleared

**Solution**:
- Verify namespace matches module name
- Verify class name matches filename
- Clear cache: `drush cr`
- Check plugin discovery: `drush ev "print_r(...getDefinitions())"`

### Template Not Found

**Cause**: Template filename doesn't match theme hook

**Solution**:
- Verify template filename (underscores → hyphens)
- Template must be in `templates/` directory at module root
- Clear cache

### Variables Not Available in Template

**Cause**: Preprocessing function name incorrect or not in `.module` file

**Solution**:
- Function name must be `template_preprocess_{theme_hook}()`
- Function must be in `{module_name}.module` file
- Clear cache

### Rows Not Rendering

**Cause**: Row plugin not enabled or row formatter not configured

**Solution**:
- Set `$usesRowPlugin = TRUE` in plugin class
- Configure row formatter in Views UI
- Verify row template exists and is correct

## Performance Considerations

- **Row Count**: Each row is rendered before style plugin receives it. For large datasets (1000+ rows), consider pagination
- **CSS/JS**: Shared library loads for all style plugin views. Consider moving style-specific CSS/JS to separate libraries
- **Template Complexity**: Minimize template logic; use preprocessing for complex operations

## Resources

- [Drupal Views Plugin API](https://www.drupal.org/docs/drupal-apis/plugin-api)
- [Views Style Plugin Interfaces](https://api.drupal.org/api/drupal/core!modules!views!src!Plugin!views!style!StylePluginBase.php)
- [Twig Templating](https://www.drupal.org/docs/drupal-apis/render-api/twig-templating-engine)
