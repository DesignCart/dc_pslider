<div class="dc-pslider-wrapper">
  <div class="container">
    <div class="owl-carousel dc-pslider-carousel" data-dc-pslider-speed="{$dc_pslider_speed|intval}">
      {if isset($dc_pslider_slides) && $dc_pslider_slides|@count > 0}
        {foreach from=$dc_pslider_slides item=slide}
          {assign var=desktop value=$slide.desktop|default:''}
          {assign var=tablet value=$slide.tablet|default:$desktop}
          {assign var=mobile value=$slide.mobile|default:$tablet}
          {assign var=alt value=$slide.alt|default:''}
          {assign var=link value=$slide.link|default:''}

          <div class="item dc-pslider-item">
            {if $link}
              <a href="{$link|escape:'html':'UTF-8'}">
            {/if}
            <picture>
              <source media="(max-width: 767px)" srcset="{$mobile|escape:'html':'UTF-8'}">
              <source media="(max-width: 1024px)" srcset="{$tablet|escape:'html':'UTF-8'}">
              <img src="{$desktop|escape:'html':'UTF-8'}" alt="{$alt|escape:'html':'UTF-8'}" class="img-responsive" loading="lazy" />
            </picture>
            {if $link}
              </a>
            {/if}
          </div>
        {/foreach}
      {else}
        <div class="dc-pslider-empty">
          {l s='Moduł Design Cart pSlider działa, ale nie ma jeszcze żadnych slajdów.' mod='dc_pslider'}
        </div>
      {/if}
    </div>
  </div>
</div>

<script>

  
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
  
</script>

<style>
  .dc-pslider-wrapper .owl-nav button.owl-prev,
  .dc-pslider-wrapper .owl-nav button.owl-next {
    background: {$dc_pslider_nav_bg|escape:'html':'UTF-8'};
    color: {$dc_pslider_nav_color|escape:'html':'UTF-8'};
  }
  .dc-pslider-wrapper .owl-nav button.owl-prev:hover,
  .dc-pslider-wrapper .owl-nav button.owl-next:hover {
    background: {$dc_pslider_nav_bg_hover|escape:'html':'UTF-8'};
    color: {$dc_pslider_nav_color_hover|escape:'html':'UTF-8'};
  }
</style>

