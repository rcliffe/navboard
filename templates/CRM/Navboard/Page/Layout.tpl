<div class="crm-container navboard navboard-editor" id="navboard-editor" data-board-id="{$board.id}">
  <div class="navboard-admin-links">
    <span class="navboard-saving" style="display:none">{icon icon="fa-spinner fa-spin"}{/icon} {ts domain="navboard"}Saving…{/ts}</span>
    <a class="button" href="{$browseUrl}">{icon icon="fa-list"}{/icon} {ts domain="navboard"}All boards{/ts}</a>
    <a class="button crm-popup" href="{$settingsUrl}">{icon icon="fa-gear"}{/icon} {ts domain="navboard"}Board settings{/ts}</a>
    <a class="button" href="{$viewUrl}">{icon icon="fa-eye"}{/icon} {ts domain="navboard"}View board{/ts}</a>
  </div>

  <div class="help">
    {ts domain="navboard"}Drag sections and tiles to reorder them; tiles can be dragged between sections. Faded items are disabled and hidden from users.{/ts}
  </div>

  {if !$board.is_active}
    <div class="messages warning no-popup">{icon icon="fa-exclamation-triangle"}{/icon} {ts domain="navboard"}This board is disabled. Only administrators can see it.{/ts}</div>
  {/if}

  {if $board.description}
    <div class="navboard-intro">{$board.description|escape|nl2br}</div>
  {/if}

  <div class="navboard-sections">
    {foreach from=$sections item=section}
      <section class="navboard-section {if !$section.is_active}is-disabled{/if}" data-id="{$section.id}">
        <h2 class="navboard-section-title">
          <span class="navboard-section-heading">
            <i class="crm-i fa-grip-vertical navboard-handle navboard-section-handle" title="{ts domain='navboard'}Drag to reorder{/ts}" aria-hidden="true"></i>
            {if $section.icon}{icon icon=$section.icon}{/icon}{/if}
            {$section.title|escape}
          </span>
          <span class="navboard-tools">
            <a class="crm-popup" href="{crmURL p='civicrm/admin/navboard/section' q="reset=1&action=update&id=`$section.id`"}" title="{ts domain='navboard'}Edit section{/ts}">{icon icon="fa-pencil"}{/icon} {ts domain="navboard"}Edit{/ts}</a>
            <a class="crm-popup" href="{crmURL p='civicrm/admin/navboard/section' q="reset=1&action=delete&id=`$section.id`"}" title="{ts domain='navboard'}Delete section{/ts}">{icon icon="fa-trash"}{/icon} {ts domain="navboard"}Delete{/ts}</a>
          </span>
        </h2>
        {if $section.description}
          <p class="navboard-section-description">{$section.description|escape|nl2br}</p>
        {/if}
        <div class="navboard-grid navboard-tiles" data-section-id="{$section.id}">
          {foreach from=$section.tiles item=tile}
            <div class="navboard-tile {if !$tile.is_active}is-disabled{/if}" data-id="{$tile.id}"
              {if $tile.color}style="--navboard-tile-color: {$tile.color|escape};"{/if}
              title="{$tile.url|escape}">
              <span class="navboard-tile-icon">{icon icon=$tile.icon|default:'fa-arrow-right'}{/icon}</span>
              <span class="navboard-tile-text">
                <span class="navboard-tile-title">{$tile.title|escape}</span>
                {if $tile.description}<span class="navboard-tile-description">{$tile.description|escape}</span>{/if}
              </span>
              <span class="navboard-tools">
                <a class="crm-popup" href="{crmURL p='civicrm/admin/navboard/tile' q="reset=1&action=update&id=`$tile.id`"}" title="{ts domain='navboard'}Edit tile{/ts}">{icon icon="fa-pencil"}{/icon}</a>
                <a class="crm-popup" href="{crmURL p='civicrm/admin/navboard/tile' q="reset=1&action=delete&id=`$tile.id`"}" title="{ts domain='navboard'}Delete tile{/ts}">{icon icon="fa-trash"}{/icon}</a>
              </span>
            </div>
          {/foreach}
          <a class="navboard-add-tile crm-popup" href="{crmURL p='civicrm/admin/navboard/tile' q="reset=1&action=add&section_id=`$section.id`"}">
            {icon icon="fa-plus"}{/icon} {ts domain="navboard"}Add tile{/ts}
          </a>
        </div>
      </section>
    {/foreach}
  </div>

  <a class="button crm-popup" href="{$addSectionUrl}">{icon icon="fa-plus"}{/icon} {ts domain="navboard"}Add section{/ts}</a>
</div>
