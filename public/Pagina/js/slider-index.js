/* Inicializa el slider principal (Pogo Slider) si existe #js-main-slider */
(function ($) {
  "use strict";
  $(function () {
    var $slider = $('#js-main-slider');
    if ($slider.length && $.fn.pogoSlider) {
      $slider.pogoSlider({
        autoplay: true,
        autoplayTimeout: 5000,
        displayProgess: true,
        preserveTargetSize: true,
        targetWidth: 1000,
        targetHeight: 300,
        responsive: true
      }).data('plugin_pogoSlider');
    }
  });
})(jQuery);
