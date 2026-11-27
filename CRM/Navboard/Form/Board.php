<?php
declare(strict_types = 1);

use Civi\Api4\NavboardPage;
use Civi\Api4\NavboardSection;
use Civi\Api4\NavboardTile;
use CRM_Navboard_ExtensionUtil as E;

/**
 * Add / edit / copy / delete a navigation board.
 */
class CRM_Navboard_Form_Board extends CRM_Navboard_Form_Base {

  protected function getEntityName(): string {
    return 'NavboardPage';
  }

  protected function getEntityLabel(): string {
    return E::ts('board');
  }

  protected function getDeleteMessage(): string {
    return E::ts('Delete this board and all of its sections and tiles? This cannot be undone.');
  }

  public function preProcess(): void {
    parent::preProcess();
    Civi::resources()->addScriptFile('civicrm', 'js/jquery/jquery.crmIconPicker.js');
    if ($this->_action & CRM_Core_Action::COPY) {
      $this->record['title'] = E::ts('Copy of %1', [1 => $this->record['title']]);
      $this->record['name'] = '';
    }
  }

  protected function buildEntityFields(): void {
    $this->add('text', 'title', E::ts('Title'), ['class' => 'huge', 'maxlength' => 255], TRUE);
    $this->add('text', 'name', E::ts('URL name'), ['class' => 'big', 'maxlength' => 64, 'placeholder' => E::ts('Generated from title')]);
    $this->descriptions['name'] = E::ts('The board will be at civicrm/navboard/<em>name</em>. Lower-case letters, numbers, hyphens and underscores.');
    $this->add('textarea', 'description', E::ts('Introduction'), ['rows' => 3, 'cols' => 60]);
    $this->descriptions['description'] = E::ts('Optional text shown at the top of the board.');
    $this->add('select2', 'permission', E::ts('Required permission'), CRM_Navboard_Utils::permissionOptions(), FALSE,
      ['placeholder' => E::ts('Anyone with "access CiviCRM"'), 'class' => 'huge']);
    $this->add('select', 'menu_parent_id', E::ts('Show in menu under'), ['' => E::ts('- not in menu -')] + CRM_Navboard_Utils::menuParentOptions(), FALSE,
      ['class' => 'crm-select2 huge']);
    $this->add('text', 'menu_icon', E::ts('Menu icon'), ['class' => 'crm-icon-picker', 'title' => E::ts('Choose Icon'), 'allowClear' => TRUE]);
    $this->add('number', 'menu_weight', E::ts('Menu order'), ['class' => 'four', 'step' => 1]);
    $this->descriptions['menu_weight'] = E::ts('Position among the other items under the chosen menu (lower is higher up).');
    $this->add('advcheckbox', 'is_active', E::ts('Enabled'));
    $this->addFormRule([$this, 'formRule']);
  }

  public function setDefaultValues(): array {
    $defaults = parent::setDefaultValues();
    if (!$this->record) {
      $defaults += ['is_active' => 1, 'menu_weight' => 0];
    }
    return $defaults;
  }

  public function formRule(array $values): array|bool {
    $errors = [];
    $name = $this->resolveName($values);
    if (!preg_match('/^[a-z0-9][a-z0-9_-]*$/', $name)) {
      $errors['name'] = E::ts('Use only lower-case letters, numbers, hyphens and underscores.');
    }
    else {
      $check = NavboardPage::get(FALSE)->addWhere('name', '=', $name)->selectRowCount();
      if ($this->_action & CRM_Core_Action::UPDATE) {
        $check->addWhere('id', '!=', $this->_id);
      }
      if ($check->execute()->countMatched()) {
        $errors['name'] = E::ts('Another board already uses the name "%1".', [1 => $name]);
      }
    }
    return $errors ?: TRUE;
  }

  private function resolveName(array $values): string {
    $name = trim((string) ($values['name'] ?? ''));
    return $name !== '' ? $name : CRM_Navboard_Utils::slugify((string) ($values['title'] ?? ''));
  }

  protected function getSaveValues(): array {
    $values = $this->getSubmittedValues();
    return [
      'title' => $values['title'],
      'name' => $this->resolveName($values),
      'description' => ($values['description'] ?? NULL) ?: NULL,
      'permission' => ($values['permission'] ?? NULL) ?: NULL,
      'menu_parent_id' => ($values['menu_parent_id'] ?? NULL) ?: NULL,
      'menu_icon' => ($values['menu_icon'] ?? NULL) ?: NULL,
      'menu_weight' => (int) ($values['menu_weight'] ?? 0),
      'is_active' => !empty($values['is_active']),
    ];
  }

  protected function afterSave(array $saved): void {
    if ($this->_action & CRM_Core_Action::COPY) {
      $this->copyContents((int) $this->_id, (int) $saved['id']);
    }
    if ($this->_action & (CRM_Core_Action::ADD | CRM_Core_Action::COPY)) {
      CRM_Core_Session::singleton()->replaceUserContext(
        CRM_Utils_System::url('civicrm/admin/navboard/layout', ['reset' => 1, 'id' => $saved['id']])
      );
    }
  }

  /**
   * Duplicate all sections and tiles from one board to another.
   */
  private function copyContents(int $fromId, int $toId): void {
    $sections = NavboardSection::get(FALSE)->addWhere('page_id', '=', $fromId)->execute();
    foreach ($sections as $section) {
      $oldSectionId = $section['id'];
      unset($section['id']);
      $section['page_id'] = $toId;
      $newSectionId = NavboardSection::create(FALSE)->setValues($section)->execute()->first()['id'];
      $tiles = NavboardTile::get(FALSE)->addWhere('section_id', '=', $oldSectionId)->execute();
      $records = [];
      foreach ($tiles as $tile) {
        unset($tile['id']);
        $tile['section_id'] = $newSectionId;
        $records[] = $tile;
      }
      if ($records) {
        NavboardTile::save(FALSE)->setRecords($records)->execute();
      }
    }
  }

}
