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
   * Works with both configured and exposed filters.
   *
   * @param \Drupal\views\ViewExecutable $view
   *   The View executable object.
   * @param string $filter_id
   *   The Views filter ID, e.g. 'type', 'field_tags', 'uid'.
   *
   * @return string[]
   *   An array of raw filter values (machine names, IDs, etc.).
   */
  public function getSelectedFilterValues(ViewExecutable $view, string $filter_id): array {
    $values = [];

    // 1. Gather exposed user input (from the exposed filter form).
    $exposed_input = $view->getExposedInput();
    if (isset($exposed_input[$filter_id]) && !empty($exposed_input[$filter_id])) {
      $values = (array) $exposed_input[$filter_id];
    }

    // 2. Fallback to configured filter values.
    if (empty($values) && isset($view->filter[$filter_id])) {
      $values = (array) $view->filter[$filter_id]->value;
    }

    // 3. Normalize (remove empties, duplicates).
    return array_filter(array_unique($values));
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