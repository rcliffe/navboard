<?php
declare(strict_types = 1);

use CRM_Navboard_ExtensionUtil as E;

/**
 * Add / edit / delete a section (heading) on a board.
 */
class CRM_Navboard_Form_Section extends CRM_Navboard_Form_Base {

  protected int $pageId;

  protected function getEntityName(): string {
    return 'NavboardSection';
  }

  protected function getEntityLabel(): string {
    return E::ts('section');
  }

  protected function getDeleteMessage(): string {
    return E::ts('Delete this section and all of its tiles? This cannot be undone.');
  }

  public function preProcess(): void {
    parent::preProcess();
    Civi::resources()->addScriptFile('civicrm', 'js/jquery/jquery.crmIconPicker.js');
    $this->pageId = (int) ($this->record['page_id'] ?? CRM_Utils_Request::retrieve('page_id', 'Positive', $this, TRUE));
  }

  protected function buildEntityFields(): void {
    $this->add('text', 'title', E::ts('Heading'), ['class' => 'huge', 'maxlength' => 255], TRUE);
    $this->add('textarea', 'description', E::ts('Description'), ['rows' => 2, 'cols' => 60]);
    $this->descriptions['description'] = E::ts('Optional text shown under the heading.');
    $this->add('text', 'icon', E::ts('Icon'), ['class' => 'crm-icon-picker', 'title' => E::ts('Choose Icon'), 'allowClear' => TRUE]);
    $this->add('advcheckbox', 'is_active', E::ts('Enabled'));
  }

  public function setDefaultValues(): array {
    return parent::setDefaultValues() + ['is_active' => 1];
  }

  protected function getSaveValues(): array {
    $values = $this->getSubmittedValues();
    $save = [
      'title' => $values['title'],
      'description' => ($values['description'] ?? NULL) ?: NULL,
      'icon' => ($values['icon'] ?? NULL) ?: NULL,
      'is_active' => !empty($values['is_active']),
    ];
    if ($this->_action & CRM_Core_Action::ADD) {
      $save['page_id'] = $this->pageId;
      $save['weight'] = self::nextWeight('NavboardSection', 'page_id', $this->pageId);
    }
    return $save;
  }

}
