<div class="crm-block crm-form-block crm-navboard-form-block">
  {if $isDelete}
    <div class="messages status no-popup">
      {icon icon="fa-info-circle"}{/icon} {$deleteMessage}
    </div>
  {else}
    <table class="form-layout-compressed">
      {foreach from=$fieldNames item=fieldName}
        {assign var=field value=$form.$fieldName}
        <tr class="crm-navboard-form-block-{$fieldName}">
          <td class="label">{$field.label}</td>
          <td>
            {$field.html}
            {if !empty($fieldDescriptions.$fieldName)}
              <div class="description">{$fieldDescriptions.$fieldName}</div>
            {/if}
          </td>
        </tr>
      {/foreach}
    </table>
  {/if}
  <div class="crm-submit-buttons">{include file="CRM/common/formButtons.tpl" location="bottom"}</div>
</div>
