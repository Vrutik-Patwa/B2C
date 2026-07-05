jQuery(function ($) {
  $('#aevana-add-alert').on('click', function () {
    var i = $('#aevana-alerts-repeater .aevana-repeater-row').length;
    $('#aevana-alerts-repeater').append(
      '<div class="aevana-repeater-row">' +
      '<input type="text" name="aevana_settings[alert_messages][' + i + '][message]" placeholder="Alert message" class="regular-text" />' +
      '<input type="color" name="aevana_settings[alert_messages][' + i + '][bg]" value="#f6f4f0" />' +
      '<input type="color" name="aevana_settings[alert_messages][' + i + '][color]" value="#1c1c1c" />' +
      '</div>'
    );
  });
});
