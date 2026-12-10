/* Animaciones generales de la plantilla (requiere TweenMax) */
(function ($) {
  "use strict";
  $(function () {
    if (typeof TweenMax === 'undefined') return;
    var $items = $('.animate-in');
    if ($items.length) {
      TweenMax.staggerFrom($items.toArray(), 0.8, { opacity: 0, y: 30 }, 0.15);
    }
  });
})(jQuery);
