<?php
declare(strict_types = 1);

use Civi\Api4\NavboardSection;
use CRM_Navboard_ExtensionUtil as E;

/**
 * Add / edit / delete a tile.
 */
class CRM_Navboard_Form_Tile extends CRM_Navboard_Form_Base {

  protected int $sectionId;

  protected function getEntityName(): string {
    return 'NavboardTile';
  }

  protected function getEntityLabel(): string {
    return E::ts('tile');
  }

  public function preProcess(): void {
    parent::preProcess();
    Civi::resources()->addScriptFile('civicrm', 'js/jquery/jquery.crmIconPicker.js');
    $this->sectionId = (int) ($this->record['section_id'] ?? CRM_Utils_Request::retrieve('section_id', 'Positive', $this, TRUE));
  }

  protected function buildEntityFields(): void {
    $this->add('text', 'title', E::ts('Title'), ['class' => 'huge', 'maxlength' => 255], TRUE);
    $this->add('text', 'url', E::ts('Link'), ['class' => 'huge', 'maxlength' => 1024, 'placeholder' => 'civicrm/contact/search?reset=1'], TRUE);
    $this->descriptions['url'] = E::ts('A CiviCRM path (e.g. <code>civicrm/contact/add?reset=1&amp;ct=Individual</code> or <code>civicrm/admin/search#/list</code>), or a full https:// address. You can paste a full address copied from this site and it will be stored as a path.');
    $this->add('textarea', 'description', E::ts('Description'), ['rows' => 2, 'cols' => 60]);
    $this->add('text', 'icon', E::ts('Icon'), ['class' => 'crm-icon-picker', 'title' => E::ts('Choose Icon'), 'allowClear' => TRUE]);
    $this->add('color', 'color', E::ts('Colour'));
    $this->descriptions['color'] = E::ts('Accent colour for the tile. Leave unchanged to use the theme colour.');
    $this->add('select2', 'permission', E::ts('Required permission'), CRM_Navboard_Utils::permissionOptions(), FALSE,
      ['placeholder' => E::ts('None'), 'class' => 'huge']);
    $this->descriptions['permission'] = E::ts('Tiles linking to CiviCRM pages are already hidden from users who cannot open that page.');
    $this->add('select', 'section_id', E::ts('Section'), $this->getSectionOptions(), TRUE, ['class' => 'crm-select2']);
    $this->add('advcheckbox', 'open_in_new_tab', E::ts('Open in new tab'));
    $this->add('advcheckbox', 'is_active', E::ts('Enabled'));
    $this->addFormRule([__CLASS__, 'formRule']);
  }

  public static function formRule(array $values): array|bool {
    $url = CRM_Navboard_Utils::normaliseUrl((string) ($values['url'] ?? ''));
    if (!CRM_Navboard_Utils::isSafeUrl($url)) {
      return ['url' => E::ts('Use a CiviCRM path or an http(s):// address.')];
    }
    return TRUE;
  }

  public function setDefaultValues(): array {
    $defaults = parent::setDefaultValues();
    $defaults['section_id'] = $this->sectionId;
    $defaults += ['is_active' => 1, 'open_in_new_tab' => 0];
    if (empty($defaults['color'])) {
      // <input type=color> cannot be blank; track "unset" by comparing on save.
      $defaults['color'] = self::DEFAULT_COLOR;
    }
    return $defaults;
  }

  /**
   * Sentinel shown in the colour picker when no colour is set.
   */
  private const DEFAULT_COLOR = '#2c5f8a';

  /**
   * Sections on the same board, so a tile can be moved between them.
   */
  private function getSectionOptions(): array {
    $pageId = NavboardSection::get(FALSE)->addSelect('page_id')->addWhere('id', '=', $this->sectionId)->execute()->first()['page_id'] ?? 0;
    return NavboardSection::get(FALSE)
      ->addWhere('page_id', '=', $pageId)
      ->addOrderBy('weight')
      ->execute()->column('title', 'id');
  }

  protected function getSaveValues(): array {
    $values = $this->getSubmittedValues();
    $color = $values['color'] ?? '';
    if (strcasecmp($color, self::DEFAULT_COLOR) === 0 && empty($this->record['color'])) {
      $color = NULL;
    }
    $sectionId = (int) $values['section_id'];
    $save = [
      'title' => $values['title'],
      'url' => CRM_Navboard_Utils::normaliseUrl($values['url']),
      'description' => ($values['description'] ?? NULL) ?: NULL,
      'icon' => ($values['icon'] ?? NULL) ?: NULL,
      'color' => $color ?: NULL,
      'permission' => ($values['permission'] ?? NULL) ?: NULL,
      'section_id' => $sectionId,
      'open_in_new_tab' => !empty($values['open_in_new_tab']),
      'is_active' => !empty($values['is_active']),
    ];
    if (($this->_action & CRM_Core_Action::ADD) || $sectionId !== (int) ($this->record['section_id'] ?? 0)) {
      $save['weight'] = self::nextWeight('NavboardTile', 'section_id', $sectionId);
    }
    return $save;
  }

}
