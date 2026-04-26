(function () {
  'use strict';

  function createSlideRow(data, index) {
    data = data || {};
    function esc(s) {
      return String(s || '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
    }
    var html =
      '<div class="panel dc-pslider-slide-row" data-index="' + index + '">' +
      '  <div class="panel-heading clearfix">' +
      '    <span class="dc-pslider-handle"><i class="icon-arrows"></i></span>' +
      '    <span class="dc-pslider-title">Slajd <span class="dc-pslider-num"></span></span>' +
      '    <button type="button" class="btn btn-danger btn-xs pull-right dc-pslider-remove">' +
      '      <i class="icon-trash"></i>' +
      '    </button>' +
      '  </div>' +
      '  <div class="panel-body">' +
      '    <div class="form-group">' +
      '      <label class="control-label col-lg-2">Desktop</label>' +
      '      <div class="col-lg-10">' +
      '        <div class="input-group dc-filemanager" data-dc-filemanager-api="" data-dc-filemanager-base="">' +
      '          <input type="text" class="form-control dc-pslider-img-desktop" value="' + esc(data.desktop) + '">' +
      '          <span class="input-group-btn">' +
      '            <button class="btn btn-default dc-fm-trigger" type="button"><i class="icon-folder-open"></i></button>' +
      '          </span>' +
      '          <img class="dc-fm-thumb-preview" src="' + esc(data.desktop) + '" alt="" ' + (data.desktop ? '' : 'style="display:none"') + ' />' +
      '        </div>' +
      '      </div>' +
      '    </div>' +
      '    <div class="form-group">' +
      '      <label class="control-label col-lg-2">Tablet</label>' +
      '      <div class="col-lg-10">' +
      '        <div class="input-group dc-filemanager" data-dc-filemanager-api="" data-dc-filemanager-base="">' +
      '          <input type="text" class="form-control dc-pslider-img-tablet" value="' + esc(data.tablet) + '">' +
      '          <span class="input-group-btn">' +
      '            <button class="btn btn-default dc-fm-trigger" type="button"><i class="icon-folder-open"></i></button>' +
      '          </span>' +
      '          <img class="dc-fm-thumb-preview" src="' + esc(data.tablet) + '" alt="" ' + (data.tablet ? '' : 'style="display:none"') + ' />' +
      '        </div>' +
      '      </div>' +
      '    </div>' +
      '    <div class="form-group">' +
      '      <label class="control-label col-lg-2">Mobile</label>' +
      '      <div class="col-lg-10">' +
      '        <div class="input-group dc-filemanager" data-dc-filemanager-api="" data-dc-filemanager-base="">' +
      '          <input type="text" class="form-control dc-pslider-img-mobile" value="' + esc(data.mobile) + '">' +
      '          <span class="input-group-btn">' +
      '            <button class="btn btn-default dc-fm-trigger" type="button"><i class="icon-folder-open"></i></button>' +
      '          </span>' +
      '          <img class="dc-fm-thumb-preview" src="' + esc(data.mobile) + '" alt="" ' + (data.mobile ? '' : 'style="display:none"') + ' />' +
      '        </div>' +
      '      </div>' +
      '    </div>' +
      '    <div class="form-group">' +
      '      <label class="control-label col-lg-2">Alt</label>' +
      '      <div class="col-lg-4">' +
      '        <input type="text" class="form-control dc-pslider-alt" value="' + esc(data.alt) + '">' +
      '      </div>' +
      '      <label class="control-label col-lg-2">Link</label>' +
      '      <div class="col-lg-4">' +
      '        <input type="text" class="form-control dc-pslider-link" value="' + esc(data.link) + '">' +
      '      </div>' +
      '    </div>' +
      '  </div>' +
      '</div>';
    var temp = document.createElement('div');
    temp.innerHTML = html;
    return temp.firstChild;
  }

  function serializeSlides(container) {
    var rows = container.querySelectorAll('.dc-pslider-slide-row');
    var slides = [];
    rows.forEach(function (row) {
      slides.push({
        desktop: row.querySelector('.dc-pslider-img-desktop').value.trim(),
        tablet: row.querySelector('.dc-pslider-img-tablet').value.trim(),
        mobile: row.querySelector('.dc-pslider-img-mobile').value.trim(),
        alt: row.querySelector('.dc-pslider-alt').value.trim(),
        link: row.querySelector('.dc-pslider-link').value.trim()
      });
    });
    return slides;
  }

  function renumberSlides(container) {
    var rows = container.querySelectorAll('.dc-pslider-slide-row');
    rows.forEach(function (row, idx) {
      var numEl = row.querySelector('.dc-pslider-num');
      if (numEl) numEl.textContent = (idx + 1).toString();
    });
  }

  function initSlides() {
    var container = document.getElementById('dc_pslider_slides_container');
    var hidden = document.getElementById('dc_pslider_slides_json');
    var btnAdd = document.getElementById('dc_pslider_add_slide');
    if (!container || !hidden || !btnAdd) return;

    var api = container.getAttribute('data-dc-filemanager-api') || '';
    var base = container.getAttribute('data-dc-filemanager-base') || '';

    function applyFilemanagerConfig(row) {
      row.querySelectorAll('.dc-filemanager').forEach(function (fm) {
        fm.setAttribute('data-dc-filemanager-api', api);
        fm.setAttribute('data-dc-filemanager-base', base);
      });
    }

    var initial = [];
    try {
      if (window.DC_PSLIDER && Array.isArray(window.DC_PSLIDER.slides)) {
        initial = window.DC_PSLIDER.slides;
      } else if (hidden.value) {
        initial = JSON.parse(hidden.value);
      }
    } catch (e) {
      initial = [];
    }

    if (!initial.length) {
      initial.push({});
    }

    initial.forEach(function (s, idx) {
      var row = createSlideRow(s, idx);
      applyFilemanagerConfig(row);
      container.appendChild(row);
    });
    renumberSlides(container);

    btnAdd.addEventListener('click', function () {
      var row = createSlideRow({}, container.querySelectorAll('.dc-pslider-slide-row').length);
      applyFilemanagerConfig(row);
      row.setAttribute('draggable', 'true');
      container.appendChild(row);
      renumberSlides(container);
    });

    container.addEventListener('click', function (e) {
      var btnRemove = e.target.closest('.dc-pslider-remove');
      if (btnRemove) {
        e.preventDefault();
        var row = btnRemove.closest('.dc-pslider-slide-row');
        if (row && confirm('Usunąć ten slajd?')) {
          row.parentNode.removeChild(row);
          renumberSlides(container);
        }
      }
    });

    // Proste sortowanie drag & drop
    var dragged = null;
    container.addEventListener('dragstart', function (e) {
      var handle = e.target.closest('.dc-pslider-slide-row');
      if (!handle) return;
      dragged = handle;
      e.dataTransfer.effectAllowed = 'move';
    });
    container.addEventListener('dragover', function (e) {
      if (!dragged) return;
      e.preventDefault();
      var target = e.target.closest('.dc-pslider-slide-row');
      if (!target || target === dragged) return;
      var rect = target.getBoundingClientRect();
      var next = (e.clientY - rect.top) / (rect.bottom - rect.top) > 0.5;
      container.insertBefore(dragged, next ? target.nextSibling : target);
    });
    container.addEventListener('dragend', function () {
      dragged = null;
      renumberSlides(container);
    });

    container.querySelectorAll('.dc-pslider-slide-row').forEach(function (row) {
      row.setAttribute('draggable', 'true');
    });

    var form = document.getElementById('dc_pslider_form');
    if (form) {
      form.addEventListener('submit', function () {
        var slides = serializeSlides(container);
        hidden.value = JSON.stringify(slides);
      });
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initSlides);
  } else {
    initSlides();
  }
})();

