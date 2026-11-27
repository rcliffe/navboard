<?php
declare(strict_types = 1);

use CRM_Navboard_ExtensionUtil as E;

/**
 * Shared add / edit / delete handling for board, section and tile forms.
 */
abstract class CRM_Navboard_Form_Base extends CRM_Core_Form {

  /**
   * Existing record (update/delete/copy), or [] when adding.
   */
  protected array $record = [];

  /**
   * @var int|null
   */
  protected $_id;

  /**
   * Help text shown under fields, keyed by field name.
   */
  protected array $descriptions = [];

  /**
   * APIv4 entity name.
   */
  abstract protected function getEntityName(): string;

  /**
   * Human label for messages, e.g. "section".
   */
  abstract protected function getEntityLabel(): string;

  /**
   * Add fields for add/update.
   */
  abstract protected function buildEntityFields(): void;

  /**
   * Values to save, from the submitted form.
   */
  abstract protected function getSaveValues(): array;

  public function preProcess(): void {
    // Request::retrieve() already converts 'action' strings to CRM_Core_Action ints.
    $action = CRM_Utils_Request::retrieve('action', 'String', $this, FALSE, 'add');
    $this->_action = is_numeric($action) ? (int) $action : CRM_Core_Action::resolve($action);
    $this->_id = CRM_Utils_Request::retrieve('id', 'Positive', $this);
    if ($this->_action & (CRM_Core_Action::UPDATE | CRM_Core_Action::DELETE | CRM_Core_Action::COPY)) {
      $entity = '\\Civi\\Api4\\' . $this->getEntityName();
      $this->record = $entity::get(FALSE)->addWhere('id', '=', $this->_id)->execute()->first() ?? [];
      if (!$this->record) {
        CRM_Core_Error::statusBounce(E::ts('The %1 could not be found.', [1 => $this->getEntityLabel()]));
      }
    }
    if ($this->_action & CRM_Core_Action::DELETE) {
      $this->setTitle(E::ts('Delete %1: %2', [1 => $this->getEntityLabel(), 2 => $this->record['title']]));
    }
    elseif ($this->_action & CRM_Core_Action::UPDATE) {
      $this->setTitle(E::ts('Edit %1: %2', [1 => $this->getEntityLabel(), 2 => $this->record['title']]));
    }
    elseif ($this->_action & CRM_Core_Action::COPY) {
      $this->setTitle(E::ts('Copy %1: %2', [1 => $this->getEntityLabel(), 2 => $this->record['title']]));
    }
    else {
      $this->setTitle(E::ts('Add %1', [1 => $this->getEntityLabel()]));
    }
    $this->assign('isDelete', (bool) ($this->_action & CRM_Core_Action::DELETE));
    $this->assign('deleteMessage', $this->getDeleteMessage());
  }

  public function buildQuickForm(): void {
    if ($this->_action & CRM_Core_Action::DELETE) {
      $this->addButtons([
        ['type' => 'submit', 'name' => E::ts('Delete'), 'icon' => 'fa-trash', 'isDefault' => TRUE],
        ['type' => 'cancel', 'name' => E::ts('Cancel')],
      ]);
      return;
    }
    $this->applyFilter('__ALL__', 'trim');
    $this->buildEntityFields();
    $this->assign('fieldNames', $this->getRenderableFields());
    $this->assign('fieldDescriptions', $this->descriptions);
    $this->addButtons([
      ['type' => 'upload', 'name' => E::ts('Save'), 'isDefault' => TRUE],
      ['type' => 'cancel', 'name' => E::ts('Cancel')],
    ]);
  }

  public function setDefaultValues(): array {
    return $this->record;
  }

  public function postProcess(): void {
    $entity = '\\Civi\\Api4\\' . $this->getEntityName();
    if ($this->_action & CRM_Core_Action::DELETE) {
      $entity::delete(FALSE)->addWhere('id', '=', $this->_id)->execute();
      CRM_Core_Session::setStatus(E::ts('Deleted %1 "%2".', [1 => $this->getEntityLabel(), 2 => $this->record['title']]), '', 'success');
      return;
    }
    $values = $this->getSaveValues();
    if ($this->_action & CRM_Core_Action::UPDATE) {
      $values['id'] = $this->_id;
    }
    $saved = $entity::save(FALSE)->addRecord($values)->execute()->first();
    $this->afterSave($saved);
    CRM_Core_Session::setStatus(E::ts('Saved %1 "%2".', [1 => $this->getEntityLabel(), 2 => $values['title'] ?? $saved['title'] ?? '']), '', 'success');
  }

  /**
   * Hook for subclasses.
   */
  protected function afterSave(array $saved): void {
  }

  protected function getDeleteMessage(): string {
    return E::ts('Are you sure you want to delete this %1?', [1 => $this->getEntityLabel()]);
  }

  /**
   * Names of elements to render (in order), excluding buttons and hidden.
   */
  protected function getRenderableFields(): array {
    $names = [];
    foreach ($this->_elements as $element) {
      $name = $element->getName();
      if ($element->getType() === 'hidden' || str_starts_with($name, '_qf_') || $name === 'qfKey' || $name === 'buttons' || $name === 'entryURL') {
        continue;
      }
      $names[] = $name;
    }
    return $names;
  }

  /**
   * Next weight for a new child record.
   */
  protected static function nextWeight(string $entity, string $parentField, int $parentId): int {
    $max = ('\\Civi\\Api4\\' . $entity)::get(FALSE)
      ->addSelect('MAX(weight) AS max_weight')
      ->addWhere($parentField, '=', $parentId)
      ->execute()->first()['max_weight'] ?? 0;
    return (int) $max + 1;
  }

  /**
   * Shared template for all three forms.
   */
  public function getTemplateFileName() {
    return 'CRM/Navboard/Form/Entity.tpl';
  }

}
