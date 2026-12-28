# YSE Views Style Plugins

## Introduction

This module adds two formats to Views:

- **YSE Slider**, for rows next to each other that scroll sideways
- **YSE GridX**, for rows in a grid

The formats only add HTML and CSS classes for a layout. The theme provides the
styling: see [Styling](#styling).

## Requirements

- Drupal 11.5 or later, with the Views module
- PHP 8.3 or later

Sites on Drupal 10 should stay on version 1.

## Installation

Install as you would any custom Drupal module. If this repository is listed in
your project's `composer.json`:

```bash
composer require slattery/yse_views_style_plugins:^3.0
drush pm:install yse_views_style_plugins
```

## Updating from version 1

Clear the caches. There are no database updates. The HTML of the two formats has
not changed.

The template variable `filtered_types` (see [Templates](#templates)) can change:

- **"Is none of" filters no longer set it.** Before, it had the content types
  that the view does *not* show. Check the theme if it uses the variable.
- It no longer takes a value from the address, such as `?type=page`, if the
  filter is not exposed.
- Exposed filters with another name in the address than `type`, and grouped
  filters, now work.

The functions `template_preprocess_views_view_yse_slider()` and
`template_preprocess_views_view_yse_gridx()` are gone. Drupal 11.3 deprecates
such functions. Preprocess functions in themes and other modules still work.

## Configuration

1. Create or edit a view. Under *Format*, choose *YSE Slider* or *YSE GridX*.
2. In the settings of the format, set:
   - **Wrapper class**: one or more CSS classes for the element around the rows.
   - **Layout**: how many items to show next to each other. Leave it blank to
     use the default of the theme. YSE GridX has one to three, YSE Slider one
     to five.
   - **Row class** (YSE Slider only): CSS classes for each row. *Add views row
     classes* has no effect.
3. Save the view.

## Styling

This is the HTML of a slider with the wrapper class `news` and the layout *Three
Up*. A grid has `gridx` in place of `slider`.

```html
<div class="section--yse-slider news layout-three-up">
  <div class="yse-slider-item">...</div>
  <div class="yse-slider-item">...</div>
</div>
```

The layout classes are `layout-one-up`, `layout-two-up`, `layout-three-up`,
`layout-four-up` and `layout-five-up`.

The module has basic CSS for the slider, not for the grid. **It is not loaded by
default.** To use it, attach the library in a copy of the template in the theme:

```twig
{{ attach_library('yse_views_style_plugins/yse-views-style-plugins') }}
```

### Templates

Copy these templates to the theme to change the HTML:

| Template | Used for |
|---|---|
| `views-view-yse-slider.html.twig` | The rows of a slider |
| `views-view-yse-gridx.html.twig` | The rows of a grid |
| `views-view-fields--yse-slider.html.twig` | The fields in a row of a slider |
| `views-view-fields--yse-gridx.html.twig` | The fields in a row of a grid |

The module does not have the last two. Without them, the normal template for
fields is used.

The module also adds variables:

- `options`: the settings of the format, in the first two templates and in
  `views-view-unformatted.html.twig`.
- `filtered_types`: the content types that the view is filtered on, in the same
  templates and in `views-view.html.twig`. It is only set if the machine name of
  the display contains `exclusive_rows` or `remainder_rows`, the names that
  [YSE Views Stratify](https://github.com/slattery/yse_views_stratify) uses.

`filtered_types` comes from the filter with the ID `type`. It is not set for "Is
none of" filters. If a visitor chooses *- Any -* in an exposed filter, it has
the value `All`.

## Development

See [DEVELOPMENT.md](DEVELOPMENT.md) for how to add a format.

## Tests

From the root of a Drupal site with `drupal/core-dev`:

```bash
vendor/bin/phpunit -c web/core web/modules/custom/yse_views_style_plugins
```

## Maintainers

- [slattery](https://github.com/slattery)
