<?php

namespace Drupal\yse_views_style_plugins\Plugin\views\style;

use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\views\Attribute\ViewsStyle;
use Drupal\views\Plugin\views\style\StylePluginBase;

/**
 * Style plugin to render rows for a custom slider.
 */
#[ViewsStyle(
  id: 'yse_slider',
  title: new TranslatableMarkup('YSE Slider'),
  help: new TranslatableMarkup('Renders rows for a custom slider.'),
  theme: 'views_view_yse_slider',
  display_types: ['normal'],
)]
class YseSlider extends StylePluginBase {

  /**
   * Does the style plugin support grouping of rows.
   *
   * @var bool
   */
  protected $usesGrouping = FALSE;

  /**
   * Does the style plugin support custom css class for the rows.
   *
   * @var bool
   */
  protected $usesRowClass = TRUE;

  /**
   * Does the style plugin support row plugins.
   *
   * @var bool
   */
  protected $usesRowPlugin = TRUE;

  /**
   * {@inheritdoc}
   */
  protected function defineOptions() {
    $options = parent::defineOptions();
    $options['wrapper_class'] = ['default' => ''];
    $options['layout'] = ['default' => ''];
    return $options;
  }

  /**
   * {@inheritdoc}
   */
  public function buildOptionsForm(&$form, FormStateInterface $form_state) {
    parent::buildOptionsForm($form, $form_state);

    $form['wrapper_class'] = [
      '#title' => $this->t('Wrapper class'),
      '#description' => $this->t('CSS class to add to the wrapper element.'),
      '#type' => 'textfield',
      '#default_value' => $this->options['wrapper_class'],
    ];

    $form['layout'] = [
      '#title' => $this->t('Layout'),
      '#description' => $this->t('Select a layout option. Leave blank to allow downstream configurations to set defaults.'),
      '#type' => 'select',
      '#default_value' => $this->options['layout'],
      '#options' => [
        '' => $this->t('- None (allow downstream defaults) -'),
        'one-up' => $this->t('One Up'),
        'two-up' => $this->t('Two Up'),
        'three-up' => $this->t('Three Up'),
        'four-up' => $this->t('Four Up'),
        'five-up' => $this->t('Five Up'),
      ],
    ];
  }

}
