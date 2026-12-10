/* Envio AJAX del formulario de contacto si existe #contactForm */
(function ($) {
  "use strict";
  $(function () {
    var $form = $('#contactForm');
    if (!$form.length) return;
    if ($.fn.validator) { $form.validator(); }
    $form.on('submit', function (e) {
      if (e.isDefaultPrevented()) return; // la validacion fallo
      e.preventDefault();
      $.ajax({
        type: 'POST',
        url: $form.attr('action'),
        data: $form.serialize()
      }).done(function () {
        $('#msgSubmit').removeClass('hidden text-danger').addClass('text-success').text('Mensaje enviado');
        $form[0].reset();
      }).fail(function () {
        $('#msgSubmit').removeClass('hidden text-success').addClass('text-danger').text('No se pudo enviar el mensaje');
      });
    });
  });
})(jQuery);
