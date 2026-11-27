<div class="crm-container navboard-admin" id="navboard-admin">
  <div class="help">
    {ts domain="navboard"}Navigation boards are pages of tiles that link to other CiviCRM screens, grouped into sections with headings. Boards can be added to the navigation menu.{/ts}
  </div>

  <div class="action-link">
    <a class="button crm-popup" href="{$addUrl}">{icon icon="fa-plus-circle"}{/icon} {ts domain="navboard"}Add board{/ts}</a>
  </div>

  {if $rows}
    <table class="display row-highlight">
      <thead>
        <tr>
          <th>{ts domain="navboard"}Board{/ts}</th>
          <th>{ts domain="navboard"}Address{/ts}</th>
          <th>{ts domain="navboard"}Sections{/ts}</th>
          <th>{ts domain="navboard"}Tiles{/ts}</th>
          <th>{ts domain="navboard"}In menu under{/ts}</th>
          <th>{ts domain="navboard"}Enabled{/ts}</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        {foreach from=$rows item=row}
          <tr class="{cycle values="odd-row,even-row"} {if !$row.is_active}disabled{/if}">
            <td><a href="{$row.view_url}">{$row.title|escape}</a></td>
            <td><code>{$row.path|escape}</code></td>
            <td>{$row.sections}</td>
            <td>{$row.tiles}</td>
            <td>{$row.menu_parent_label|escape}</td>
            <td>{if $row.is_active}{ts domain="navboard"}Yes{/ts}{else}{ts domain="navboard"}No{/ts}{/if}</td>
            <td class="nowrap">
              <a class="action-item crm-hover-button" href="{$row.layout_url}">{ts domain="navboard"}Edit layout{/ts}</a>
              <a class="action-item crm-hover-button crm-popup" href="{$row.edit_url}">{ts domain="navboard"}Settings{/ts}</a>
              <a class="action-item crm-hover-button crm-popup" href="{$row.copy_url}">{ts domain="navboard"}Copy{/ts}</a>
              <a class="action-item crm-hover-button crm-popup small-popup" href="{$row.delete_url}">{ts domain="navboard"}Delete{/ts}</a>
            </td>
          </tr>
        {/foreach}
      </tbody>
    </table>
  {else}
    <div class="messages status no-popup">
      {icon icon="fa-info-circle"}{/icon} {ts domain="navboard"}No navigation boards have been created yet.{/ts}
    </div>
  {/if}
</div>
{literal}
<script type="text/javascript">
  CRM.$(function($) {
    $('#navboard-admin').on('crmPopupFormSuccess', '.crm-popup', function() {
      window.location.reload();
    });
  });
</script>
{/literal}
