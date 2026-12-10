/* Comportamientos generales: loader, boton "volver arriba", popups, carrusel, isotope */
(function ($) {
  "use strict";
  $(window).on('load', function () {
    $('.preloader, #preloader').fadeOut(500);
  });
  $(function () {
    var $back = $('#back-to-top');
    if ($back.length) {
      $(window).on('scroll', function () {
        $(this).scrollTop() > 300 ? $back.fadeIn() : $back.fadeOut();
      });
      $back.on('click', function (e) {
        e.preventDefault();
        $('html, body').animate({ scrollTop: 0 }, 600);
      });
    }
    if ($.fn.magnificPopup && $('.popup-image').length) {
      $('.popup-image').magnificPopup({ type: 'image', gallery: { enabled: true } });
    }
    if ($.fn.owlCarousel && $('.owl-carousel').length) {
      $('.owl-carousel').owlCarousel({ loop: true, margin: 15, nav: true, autoplay: true,
        responsive: { 0: { items: 1 }, 600: { items: 2 }, 1000: { items: 3 } } });
    }
    if ($.fn.isotope && $('.gallery-list').length) {
      var $grid = $('.gallery-list');
      var init = function () { $grid.isotope({ itemSelector: '.gallery-grid' }); };
      $.fn.imagesLoaded ? $grid.imagesLoaded(init) : init();
      $('.gallery-filter').on('click', 'button, a', function (e) {
        e.preventDefault();
        $grid.isotope({ filter: $(this).attr('data-filter') });
      });
    }
  });
})(jQuery);
