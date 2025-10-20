# YSE Views Style Plugins

A collection of custom Views style plugins for rendering views in various formats.

## Overview

This module provides custom Views style plugins that extend Drupal's default view formatting options. Currently includes:

- **YSE Slider** - Renders view rows in a horizontal scrollable slider format

## Installation

1. Install with composer
2. Enable the module:
   ```bash
   drush en yse_views_style_plugins
   ```
3. Clear the Drupal cache:
   ```bash
   drush cr
   ```

## Usage

### YSE Slider

The YSE Slider style plugin renders view rows in a horizontal scrollable container.

#### Configuration

1. Create or edit a View
2. Under **Format**, select **YSE Slider**
3. Configure the following options:
   - **Wrapper class**: Add custom CSS classes to the wrapper element (optional)

#### Template Variables

The `views-view-yse-slider.html.twig` template receives:

- `view` - The view object
- `rows` - Array of rendered row items
- `title` - The view's title
- `options` - Plugin configuration options
  - `wrapper_class` - Custom CSS classes from settings

#### HTML Output

```html
<h3>View Title</h3>
<div class="yse-slider-wrapper custom-class">
  <div class="yse-slider-item">
    <!-- Row content -->
  </div>
  <div class="yse-slider-item">
    <!-- Row content -->
  </div>
</div>
```

## CSS Classes

### Base Classes

- `.yse-slider-wrapper` - Main container for slider
- `.yse-slider-item` - Individual slide item

### Styling

Default CSS provides:
- Flexbox layout for horizontal scrolling
- 1rem gap between items
- 300px minimum width per item

Customize by editing `css/yse-views-style-plugins.css`

## JavaScript

The module includes a base JavaScript behavior file at `js/yse-views-style-plugins.js`. Add slider-specific JavaScript initialization and event handling here.

The library `yse-views-style-plugins` is available for attachment to other modules or themes.

## File Structure

```
yse_views_style_plugins/
├── src/Plugin/views/style/
│   └── YseSlider.php              # Slider style plugin
├── templates/
│   └── views-view-yse-slider.html.twig  # Slider template
├── css/
│   └── yse-views-style-plugins.css       # Base styling
├── js/
│   └── yse-views-style-plugins.js        # Base JavaScript
├── yse_views_style_plugins.info.yml      # Module metadata
├── yse_views_style_plugins.module        # Hook implementations
├── yse_views_style_plugins.libraries.yml # Library definitions
└── README.md                             # This file
```

## Adding New Style Plugins

To add additional style plugins (e.g., Carousel, Masonry):

1. Create a new plugin class in `src/Plugin/views/style/YseCarousel.php`
2. Create corresponding template at `templates/views-view-yse-carousel.html.twig`
3. Add preprocessing function to `.module` file if needed:
   ```php
   function template_preprocess_views_view_yse_carousel(&$variables) {
     template_preprocess_views_view_unformatted($variables);
     // Custom preprocessing
   }
   ```
4. Clear cache: `drush cr`

## Development

### Cache Clearing

After modifying plugin files or templates, clear the cache:

```bash
drush cr
```

### Debugging

View cache debug information:

```bash
drush config:get views.settings
```

Check for PHP errors:

```bash
drush watchdog:show --count=20
```

## Requirements

- Drupal 10+
- Views module (core)

## Compatibility

- PHP 8.3+
- Drupal 10+

## License

Follows Drupal project licensing

## Support

For issues or questions, refer to the drupal-views-plan.md for implementation details.
