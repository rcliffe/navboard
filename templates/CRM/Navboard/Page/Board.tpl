<div class="crm-container navboard" id="navboard-{$board.id}">
  {if $isAdmin}
    <div class="navboard-admin-links">
      {if !$board.is_active}
        <span class="navboard-badge">{ts domain="navboard"}Disabled{/ts}</span>
      {/if}
      <a class="button" href="{$layoutUrl}">{icon icon="fa-pencil"}{/icon} {ts domain="navboard"}Edit board{/ts}</a>
    </div>
  {/if}

  {if $board.description}
    <div class="navboard-intro">{$board.description|escape|nl2br}</div>
  {/if}

  {foreach from=$sections item=section}
    <section class="navboard-section" id="navboard-section-{$section.id}">
      <h2 class="navboard-section-title">
        {if $section.icon}{icon icon=$section.icon}{/icon}{/if}
        {$section.title|escape}
      </h2>
      {if $section.description}
        <p class="navboard-section-description">{$section.description|escape|nl2br}</p>
      {/if}
      <div class="navboard-grid">
        {foreach from=$section.tiles item=tile}
          <a class="navboard-tile" href="{$tile.href|escape}"
            {if $tile.color}style="--navboard-tile-color: {$tile.color|escape};"{/if}
            {if $tile.open_in_new_tab}target="_blank" rel="noopener"{/if}>
            <span class="navboard-tile-icon">{icon icon=$tile.icon|default:'fa-arrow-right'}{/icon}</span>
            <span class="navboard-tile-text">
              <span class="navboard-tile-title">{$tile.title|escape}
                {if $tile.open_in_new_tab || $tile.is_external}<i class="crm-i fa-arrow-up-right-from-square navboard-ext" aria-hidden="true"></i>{/if}
              </span>
              {if $tile.description}<span class="navboard-tile-description">{$tile.description|escape}</span>{/if}
            </span>
          </a>
        {/foreach}
      </div>
    </section>
  {foreachelse}
    <div class="messages status no-popup">
      {icon icon="fa-info-circle"}{/icon}
      {ts domain="navboard"}There is nothing on this board yet.{/ts}
      {if $isAdmin}<a href="{$layoutUrl}">{ts domain="navboard"}Add sections and tiles.{/ts}</a>{/if}
    </div>
  {/foreach}
</div>
