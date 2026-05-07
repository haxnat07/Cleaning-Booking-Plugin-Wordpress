(function ($) {
  'use strict';

  var totalSteps     = 5;
  var selectedType   = '';
  var windowResCount = 0;
  var windowComCount = 0;

  var dotIcons = ['&#127968;', '&#128203;', '&#128196;', '&#9881;', '&#128100;'];

  // ---- type switching ----

  function applyType(type) {
    selectedType = type;
    if (type === 'Commercial') {
      $('.cb-res-only').hide().find('input[type="checkbox"], input[type="radio"]').prop('disabled', true);
      $('.cb-com-only').show().find('input[type="checkbox"], input[type="radio"]').prop('disabled', false);
    } else {
      $('.cb-res-only').show().find('input[type="checkbox"], input[type="radio"]').prop('disabled', false);
      $('.cb-com-only').hide().find('input[type="checkbox"], input[type="radio"]').prop('disabled', true);
    }
    // clear any previously selected service when switching type
    $('[name="service_type"]').prop('checked', false);
    $('.cb-service-card').removeClass('selected');
  }

  // ---- step navigation ----

  function showStep(n) {
    $('.cb-panel').addClass('cb-panel--hidden');
    $('#cb-step-' + n).removeClass('cb-panel--hidden');
    updateProgress(n);
    $('html, body').animate({ scrollTop: $('#cb-booking-form').offset().top - 40 }, 300);

    if (n >= 4) {
      calculateEstimate();
    }
  }

  function updateProgress(step) {
    var pct = Math.round(((step - 1) / (totalSteps - 1)) * 100);
    if (pct > 100) pct = 100;
    $('#cb-progress-fill').css('width', pct + '%');

    $('.cb-dot').each(function () {
      var s = parseInt($(this).data('step'), 10);
      $(this).removeClass('active done');
      if (s === step) {
        $(this).addClass('active');
      } else if (s < step) {
        $(this).addClass('done').find('.cb-dot-icon').html('&#10003;');
      } else {
        $(this).find('.cb-dot-icon').html(dotIcons[s - 1] || '');
      }
    });
  }

  // ---- validation ----

  function validateStep1() {
    var type = $('[name="client_type"]:checked').val();
    if (!type) { $('#cb-err-1').show(); return false; }
    $('#cb-err-1').hide();
    applyType(type);
    return true;
  }

  function validateStep2() {
    if (!$('[name="service_type"]:checked').val()) { $('#cb-err-2').show(); return false; }
    $('#cb-err-2').hide();
    return true;
  }

  function validateStep5() {
    var name   = $('[name="client_name"]').val().trim();
    var email  = $('[name="client_email"]').val().trim();
    var phone  = $('[name="client_phone"]').val().trim();
    var method = $('[name="contact_method"]:checked').val();
    var $err   = $('#cb-err-5');

    if (!name || !email || !phone) { $err.text((CB.i18n && CB.i18n.err_required) || 'Please fill in your name, email and phone number.').show(); return false; }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) { $err.text((CB.i18n && CB.i18n.err_email) || 'Please enter a valid email address.').show(); return false; }
    if (!method) { $err.text((CB.i18n && CB.i18n.err_contact) || 'Please choose a preferred contact method.').show(); return false; }
    $err.hide();
    return true;
  }

  // ---- estimate calculation ----

  function calculateEstimate() {
    if (!window.CB || !CB.pricing) return;

    var p      = CB.pricing;
    var svcKey = $('[name="service_type"]:checked').val();
    if (!svcKey) return;

    var isRes  = (selectedType !== 'Commercial');
    var svcMap = isRes ? p.res : p.com;
    var svc    = svcMap[svcKey];
    if (!svc) return;

    var total = parseFloat(svc.base) || 0;

    if (isRes) {
      var beds  = parseInt($('#range-res-bedrooms').val(), 10)  || 1;
      var baths = parseInt($('#range-res-bathrooms').val(), 10) || 1;
      var kits  = parseInt($('#range-res-kitchens').val(), 10)  || 1;
      var extra = parseInt($('#range-res-extra').val(), 10)     || 0;
      total += Math.max(0, beds  - 1) * (parseFloat(p.room_rates['bedroom'])   || 0);
      total += Math.max(0, baths - 1) * (parseFloat(p.room_rates['bathroom'])  || 0);
      total += Math.max(0, kits  - 1) * (parseFloat(p.room_rates['kitchen'])   || 0);
      total += extra                  * (parseFloat(p.room_rates['extra_room'])|| 0);
      total += windowResCount * (parseFloat(p.specials['Windows']) || 10);
    } else {
      var offices = parseInt($('#range-com-offices').val(), 10)  || 1;
      var comBaths= parseInt($('#range-com-bathrooms').val(), 10)|| 1;
      var floors  = parseInt($('#range-com-floors').val(), 10)   || 1;
      total += Math.max(0, offices  - 1) * (parseFloat(p.com_rates['office'])  || 0);
      total += Math.max(0, comBaths - 1) * (parseFloat(p.com_rates['bathroom'])|| 0);
      total += Math.max(0, floors   - 1) * (parseFloat(p.com_rates['floor'])   || 0);
      total += windowComCount * (parseFloat(p.specials['Windows']) || 10);
    }

    // special add-on prices
    var allSpecials = $.extend({}, p.specials, p.com_specials);
    $('[name="addons[]"]:checked').each(function () {
      var val = $(this).val().toLowerCase();
      $.each(allSpecials, function (name, price) {
        if (name !== 'Windows' && val.indexOf(name.toLowerCase()) !== -1) {
          total += parseFloat(price) || 0;
          return false;
        }
      });
    });

    total = Math.round(total * 100) / 100;
    var display = '$' + total.toFixed(2);
    $('#cb-estimate-value').text(display);
    $('#cb-estimate-value-contact').text(display);
  }

  // ---- type card ----

  $(document).on('click', '.cb-type-card', function () {
    $('.cb-type-card').removeClass('selected');
    $(this).addClass('selected').find('input[type="radio"]').prop('checked', true);
    applyType($(this).data('value'));
  });

  // ---- service card ----

  $(document).on('click', '.cb-service-card', function () {
    var grid = $(this).closest('.cb-service-grid');
    grid.find('.cb-service-card').removeClass('selected');
    $(this).addClass('selected').find('input[type="radio"]').prop('checked', true);
    calculateEstimate();
  });

  // ---- contact card ----

  $(document).on('click', '.cb-contact-card', function () {
    $(this).closest('.cb-contact-grid').find('.cb-contact-card').removeClass('selected');
    $(this).addClass('selected').find('input[type="radio"]').prop('checked', true);
  });

  // ---- addon card toggle ----
  // e.preventDefault() stops the browser's default label toggle so our manual toggle is the only one that fires.

  $(document).on('click', '.cb-addon-card', function (e) {
    e.preventDefault();
    $(this).toggleClass('selected');
    var cb = $(this).find('input[type="checkbox"]');
    cb.prop('checked', !cb.prop('checked'));
    calculateEstimate();
  });

  // ---- range sliders ----

  $(document).on('input', '.cb-range', function () {
    var displayId = $(this).data('display');
    if (displayId) $('#' + displayId).text($(this).val());
    calculateEstimate();
  });

  $('#cb-sq-unknown-res').on('change', function () {
    var off = $(this).is(':checked');
    $('#range-res-sqft').prop('disabled', off);
    $('#val-range-res-sqft').text(off ? '?' : $('#range-res-sqft').val());
  });

  $('#cb-sq-unknown-com').on('change', function () {
    var off = $(this).is(':checked');
    $('#range-com-sqft').prop('disabled', off);
    $('#val-range-com-sqft').text(off ? '?' : $('#range-com-sqft').val());
  });

  // ---- task groups ----

  $(document).on('click', '.cb-task-group-header', function () {
    var group = $(this).closest('.cb-task-group');
    var open  = group.hasClass('cb-task-group--open');
    group.toggleClass('cb-task-group--open', !open);
    group.find('.cb-task-list').slideToggle(200);
    $(this).attr('aria-expanded', !open);
  });

  function updateTaskCount(groupKey) {
    var total    = $('[data-group="' + groupKey + '"]').length;
    var selected = $('[data-group="' + groupKey + '"]:checked').length;
    $('#count-' + groupKey).text(selected + '/' + total + ' ' + ((CB.i18n && CB.i18n.tasks_selected) || 'tasks selected'));
  }

  $(document).on('change', '.cb-task-item input[type="checkbox"]', function () {
    updateTaskCount($(this).data('group'));
  });

  (function initTaskCounts() {
    var seen = {};
    $('[data-group]').each(function () {
      var g = $(this).data('group');
      if (!seen[g]) { seen[g] = true; updateTaskCount(g); }
    });
  })();

  // ---- counters ----

  $('#cb-booking-form').on('click', '.cb-counter-inc', function () {
    var target = $(this).closest('.cb-counter').data('target');
    if (target === 'windows-res') {
      windowResCount = Math.min(windowResCount + 1, 50);
      $('#windows-res-val').text(windowResCount);
      $('#windows-res-input').val(windowResCount);
    } else {
      windowComCount = Math.min(windowComCount + 1, 200);
      $('#windows-com-val').text(windowComCount);
      $('#windows-com-input').val(windowComCount);
    }
    calculateEstimate();
  });

  $('#cb-booking-form').on('click', '.cb-counter-dec', function () {
    var target = $(this).closest('.cb-counter').data('target');
    if (target === 'windows-res') {
      windowResCount = Math.max(windowResCount - 1, 0);
      $('#windows-res-val').text(windowResCount);
      $('#windows-res-input').val(windowResCount);
    } else {
      windowComCount = Math.max(windowComCount - 1, 0);
      $('#windows-com-val').text(windowComCount);
      $('#windows-com-input').val(windowComCount);
    }
    calculateEstimate();
  });

  // ---- navigation ----

  $(document).on('click', '.cb-next', function () {
    var step = parseInt($(this).data('step'), 10);
    if (step === 1 && !validateStep1()) return;
    if (step === 2 && !validateStep2()) return;
    showStep(step + 1);
  });

  $(document).on('click', '.cb-back', function () {
    showStep(parseInt($(this).data('step'), 10) - 1);
  });

  // ---- submit ----

  $('#cb-submit').on('click', function (e) {
    e.preventDefault();
    if (!validateStep5()) return;

    var $btn  = $(this);
    var isRes = (selectedType !== 'Commercial');
    var data  = { action: 'cb_submit', nonce: CB.nonce };

    data.client_type  = selectedType || 'Residential';
    data.service_type = $('[name="service_type"]:checked').val() || '';

    if (isRes) {
      data.bedrooms       = $('#range-res-bedrooms').val()  || 1;
      data.bathrooms      = $('#range-res-bathrooms').val() || 1;
      data.kitchens       = $('#range-res-kitchens').val()  || 1;
      data.extra_rooms    = $('#range-res-extra').val()     || 0;
      data.square_footage = $('#range-res-sqft').val()      || 0;
      data.offices        = 0;
      data.floors         = 1;
      data.space_type     = '';
      if ($('#cb-sq-unknown-res').is(':checked')) data.sq_unknown = '1';
      data.windows        = windowResCount;
      data.bed_preference = $('[name="bed_preference"]:checked').val() || '';
    } else {
      data.bedrooms       = 0;
      data.kitchens       = 0;
      data.extra_rooms    = 0;
      data.offices        = $('#range-com-offices').val()   || 1;
      data.bathrooms      = $('#range-com-bathrooms').val() || 1;
      data.floors         = $('#range-com-floors').val()    || 1;
      data.square_footage = $('#range-com-sqft').val()      || 0;
      data.space_type     = $('[name="space_type"]:checked').val() || '';
      if ($('#cb-sq-unknown-com').is(':checked')) data.sq_unknown = '1';
      data.windows        = windowComCount;
      data.bed_preference = '';
    }

    data['tasks[]']  = [];
    $('[name="tasks[]"]:checked:not(:disabled)').each(function () { data['tasks[]'].push($(this).val()); });

    data['addons[]'] = [];
    $('[name="addons[]"]:checked:not(:disabled)').each(function () { data['addons[]'].push($(this).val()); });

    data.client_name    = $('[name="client_name"]').val().trim();
    data.client_email   = $('[name="client_email"]').val().trim();
    data.client_phone   = $('[name="client_phone"]').val().trim();
    data.neighborhood   = $('[name="neighborhood"]').val().trim();
    data.contact_method = $('[name="contact_method"]:checked').val() || '';
    data.language       = (CB.lang) || 'English';
    data.notes          = $('[name="notes"]').val().trim();
    data.discount_code  = $('[name="discount_code"]').val().trim();

    $btn.prop('disabled', true);
    $('#cb-submit-text').hide();
    $('#cb-submit-spinner').show();

    $.post(CB.ajaxurl, data)
      .done(function (res) {
        if (res.success) {
          showStep(6);
          $('#cb-progress-fill').css('width', '100%');
          $('.cb-dot').addClass('done').find('.cb-dot-icon').html('&#10003;');
        } else {
          $('#cb-err-5').text((res.data && res.data.message) || (CB.i18n && CB.i18n.err_ajax) || 'An error occurred. Please try again.').show();
          $btn.prop('disabled', false);
          $('#cb-submit-text').show();
          $('#cb-submit-spinner').hide();
        }
      })
      .fail(function () {
        $('#cb-err-5').text((CB.i18n && CB.i18n.err_network) || 'Network error. Please check your connection and try again.').show();
        $btn.prop('disabled', false);
        $('#cb-submit-text').show();
        $('#cb-submit-spinner').hide();
      });
  });

  // ---- init ----
  // Commercial sections are hidden by default; disable their inputs so they are
  // never submitted when Residential is selected (CSS display:none is not enough).
  $('.cb-com-only').find('input[type="checkbox"], input[type="radio"]').prop('disabled', true);
  showStep(1);

})(jQuery);
