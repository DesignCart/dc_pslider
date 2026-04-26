(function () {
  'use strict';

  function init() {
    if (typeof jQuery === 'undefined' || typeof jQuery.fn.owlCarousel !== 'function') {
      return;
    }

    var $ = jQuery;
    var $carousel = $('.dc-pslider-carousel');
    if (!$carousel.length) {
      return;
    }

    var speed = parseInt($carousel.data('dc-pslider-speed'), 10);
    if (isNaN(speed) || speed <= 0) {
      speed = 5000;
    }

    $carousel.owlCarousel({
      items: 1,
      loop: true,
      nav: true,
      dots: true,
      autoplay: true,
      autoplayTimeout: speed,
      autoplayHoverPause: true,
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();

