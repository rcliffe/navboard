(function($, _, ts) {
  'use strict';

  $(function() {
    var $editor = $('#navboard-editor');
    if (!$editor.length) {
      return;
    }
    var $saving = $editor.find('.navboard-saving');

    function save(calls) {
      $saving.show();
      return CRM.api4(calls)
        .then(function() {
          $saving.hide();
        }, function(error) {
          $saving.hide();
          CRM.alert(error.error_message || ts('Could not save the new order.'), ts('Error'), 'error');
        });
    }

    // Sections: vertical sort by the grip handle.
    $editor.find('.navboard-sections').sortable({
      items: '> .navboard-section',
      handle: '.navboard-section-handle',
      placeholder: 'navboard-placeholder navboard-section-placeholder',
      tolerance: 'pointer',
      update: function() {
        var records = $editor.find('.navboard-sections > .navboard-section').map(function(i) {
          return {id: $(this).data('id'), weight: i + 1};
        }).get();
        save([['NavboardSection', 'save', {records: records}]]);
      }
    });

    // Tiles: sortable within and between sections.
    $editor.find('.navboard-tiles').sortable({
      items: '> .navboard-tile',
      connectWith: '.navboard-tiles',
      cancel: '.navboard-tools a',
      placeholder: 'navboard-placeholder',
      tolerance: 'pointer',
      forcePlaceholderSize: true,
      // Keep the "Add tile" button last.
      over: function() {
        var $add = $(this).children('.navboard-add-tile');
        $(this).append($add);
      },
      stop: function() {
        var records = [];
        $editor.find('.navboard-tiles').each(function() {
          var sectionId = $(this).data('section-id');
          $(this).append($(this).children('.navboard-add-tile'));
          $(this).children('.navboard-tile').each(function(i) {
            records.push({id: $(this).data('id'), section_id: sectionId, weight: i + 1});
          });
        });
        save([['NavboardTile', 'save', {records: records}]]);
      }
    });

    // Reload after any popup form (add/edit/delete) is saved.
    $editor.on('crmPopupFormSuccess', '.crm-popup', function() {
      window.location.reload();
    });
  });

})(CRM.$, CRM._, CRM.ts('navboard'));
