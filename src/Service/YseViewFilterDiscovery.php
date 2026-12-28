<?php

namespace Drupal\yse_views_style_plugins\Service;

use Drupal\views\ViewExecutable;
use Drupal\Core\Entity\EntityTypeManagerInterface;

/**
 * Helper service to discover active filter values and labels from a View.
 */
class YseViewFilterDiscovery {

  /**
   * Entity type manager.
   *
   * @var \Drupal\Core\Entity\EntityTypeManagerInterface
   */
  protected $entityTypeManager;

  /**
   * Constructs the discovery helper.
   */
  public function __construct(EntityTypeManagerInterface $entityTypeManager) {
    $this->entityTypeManager = $entityTypeManager;
  }

  /**
   * Get selected filter values for a given filter ID in a View.
   *
   * Works with both configured and exposed filters. Build the view first.
   *
   * @param \Drupal\views\ViewExecutable $view
   *   The View executable object.
   * @param string $filter_id
   *   The Views filter ID, e.g. 'type', 'field_tags', 'uid'.
   *
   * @return string[]
   *   An array of raw filter values (machine names, IDs, etc.). It is empty if
   *   the view has no such filter, or if the filter excludes its values. It has
   *   the value 'All' if a visitor chose "- Any -".
   */
  public function getSelectedFilterValues(ViewExecutable $view, string $filter_id): array {
    $filter = $view->filter[$filter_id] ?? NULL;
    // The values of filters such as "Is none of" are those not shown.
    if (!$filter || in_array($filter->operator, ['not in', 'not', '!='], TRUE)) {
      return [];
    }

    // 1. Use the choice of the visitor, if the filter is exposed.
    $values = [];
    if ($filter->isExposed()) {
      $grouped = $filter->isAGroup();
      $identifier = $filter->options[$grouped ? 'group_info' : 'expose']['identifier'];
      $input = $view->getExposedInput()[$identifier] ?? NULL;
      // For grouped filters, the input is the number of the group, and Views
      // has set the values of that group on the filter.
      if (!empty($input) && (!$grouped || $input === 'All')) {
        $values = (array) $input;
      }
    }

    // 2. Fallback to configured filter values.
    if (empty($values)) {
      $values = (array) $filter->value;
    }

    // 3. Normalize (remove empties, duplicates).
    return array_filter(array_unique(array_filter($values, 'is_scalar')));
  }

  /**
   * Get labeled filter values for a given filter (if entity-based).
   *
   * @param \Drupal\views\ViewExecutable $view
   *   The View executable.
   * @param string $filter_id
   *   The Views filter ID (e.g., 'type', 'field_tags').
   * @param string|null $entity_type_id
   *   Optional entity type to load (e.g. 'taxonomy_term', 'node_type', 'user').
   *   If not provided, a best-guess heuristic is used.
   *
   * @return array
   *   An array of key/value pairs: [id_or_machine_name => label].
   */
  public function getSelectedFilterLabels(ViewExecutable $view, string $filter_id, ?string $entity_type_id = NULL): array {
    $values = $this->getSelectedFilterValues($view, $filter_id);
    if (empty($values)) {
      return [];
    }

    // Guess entity type if not supplied.
    if (!$entity_type_id) {
      if ($filter_id === 'type') {
        $entity_type_id = 'node_type';
      }
      elseif ($filter_id === 'uid' || $filter_id === 'author') {
        $entity_type_id = 'user';
      }
      elseif (str_starts_with($filter_id, 'field_')) {
        $entity_type_id = 'taxonomy_term';
      }
    }

    // If we can’t determine, return raw values.
    if (!$entity_type_id) {
      return array_combine($values, $values);
    }

    // Load entities and collect labels.
    $storage = $this->entityTypeManager->getStorage($entity_type_id);
    $entities = $storage->loadMultiple($values);
    $labels = [];
    foreach ($entities as $id => $entity) {
      $labels[$id] = $entity->label();
    }

    // Fallback to raw if nothing loaded.
    return $labels ?: array_combine($values, $values);
  }

}
