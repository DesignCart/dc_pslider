{**
 * Konfiguracja modułu Design Cart pSlider
 * Zakładki: Slajdy + Design
 *}
<div class="panel">
  <h3><i class="icon-picture-o"></i> Design Cart pSlider</h3>

  <ul class="nav nav-tabs" id="dc_pslider_tabs">
    <li class="active">
      <a href="#dc_pslider_tab_slides" data-toggle="tab">{l s='Slajdy' mod='dc_pslider'}</a>
    </li>
    <li>
      <a href="#dc_pslider_tab_design" data-toggle="tab">{l s='Design' mod='dc_pslider'}</a>
    </li>
  </ul>

  <form method="post" action="{$form_action|escape:'html':'UTF-8'}" id="dc_pslider_form" class="form-horizontal">
    <div class="tab-content">
      {* --- TAB: SLAJDY --- *}
      <div class="tab-pane active" id="dc_pslider_tab_slides">
        <p class="help-block">
          {l s='Dodaj slajdy z osobnymi obrazami dla desktop, tablet i mobile. Wiersze możesz dowolnie sortować.' mod='dc_pslider'}
        </p>

        <div id="dc_pslider_slides_container"
             class="dc-pslider-slides"
             data-dc-filemanager-api="{$dc_filemanager_api_url|escape:'html':'UTF-8'}"
             data-dc-filemanager-base="{$dc_filemanager_base_url|escape:'html':'UTF-8'}">
          {* wiersze są wstrzykiwane przez JS na podstawie JSON *}
        </div>

        <div class="clearfix">
          <button type="button" class="btn btn-default" id="dc_pslider_add_slide">
            <i class="icon-plus"></i>
            {l s='Dodaj slajd' mod='dc_pslider'}
          </button>
        </div>

        <input type="hidden" name="DC_PSLIDER_SLIDES" id="dc_pslider_slides_json" value="{$slides_json|escape:'html':'UTF-8'}" />
      </div>

      {* --- TAB: DESIGN --- *}
      <div class="tab-pane" id="dc_pslider_tab_design">
        <p class="help-block">
          {l s='Ustaw wygląd nawigacji (strzałek) i prędkość działania slidera.' mod='dc_pslider'}
        </p>

        <div class="form-group">
          <label class="control-label col-lg-3">
            {l s='Tło przycisków (prev/next)' mod='dc_pslider'}
          </label>
          <div class="col-lg-3">
            <input type="color" name="DC_PSLIDER_NAV_BG"
                   value="{$nav_bg|escape:'html':'UTF-8'}" class="form-control" />
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-lg-3">
            {l s='Kolor ikony (prev/next)' mod='dc_pslider'}
          </label>
          <div class="col-lg-3">
            <input type="color" name="DC_PSLIDER_NAV_COLOR"
                   value="{$nav_color|escape:'html':'UTF-8'}" class="form-control" />
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-lg-3">
            {l s='Tło przycisków (hover)' mod='dc_pslider'}
          </label>
          <div class="col-lg-3">
            <input type="color" name="DC_PSLIDER_NAV_BG_HOVER"
                   value="{$nav_bg_hover|escape:'html':'UTF-8'}" class="form-control" />
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-lg-3">
            {l s='Kolor ikony (hover)' mod='dc_pslider'}
          </label>
          <div class="col-lg-3">
            <input type="color" name="DC_PSLIDER_NAV_COLOR_HOVER"
                   value="{$nav_color_hover|escape:'html':'UTF-8'}" class="form-control" />
          </div>
        </div>

        <div class="form-group">
          <label class="control-label col-lg-3">
            {l s='Prędkość slajdu (ms)' mod='dc_pslider'}
          </label>
          <div class="col-lg-3">
            <input type="number" name="DC_PSLIDER_SPEED"
                   value="{$speed|intval}" min="1000" step="500" class="form-control" />
            <p class="help-block">
              {l s='Czas wyświetlania jednego slajdu w milisekundach (auto play + loop).' mod='dc_pslider'}
            </p>
          </div>
        </div>
      </div>
    </div>

    <div class="panel-footer">
      <button type="submit" value="1" id="submitDcPslider" name="submitDcPslider" class="btn btn-default pull-right">
        <i class="process-icon-save"></i>
        {l s='Zapisz' mod='dc_pslider'}
      </button>
    </div>
  </form>
</div>

<script>
  window.DC_PSLIDER = window.DC_PSLIDER || {};
  window.DC_PSLIDER.slides = {$slides_json nofilter};
</script>

