/**
 * Lingo House DACH Frontend Interactions (Zero Dependencies, 100% Local)
 */
(function () {
  'use strict';

  var cfg = window.lingoHouseConfig || {};
  var i18n = cfg.i18n || {};
  var calcCfg = cfg.calc || {};

  /* ------------------------------------------------------------------------
     1. Mobile Navigation Drawer
     ------------------------------------------------------------------------ */
  var menuToggle = document.querySelector('.mobile-menu-toggle');
  var mobileDrawer = document.getElementById('lh-mobile-drawer');

  if (menuToggle && mobileDrawer) {
    var openIcon = menuToggle.querySelector('.toggle-icon-open');
    var closeIcon = menuToggle.querySelector('.toggle-icon-close');

    function setDrawerOpen(open) {
      menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      mobileDrawer.hidden = !open;
      if (openIcon) openIcon.hidden = open;
      if (closeIcon) closeIcon.hidden = !open;
    }

    menuToggle.addEventListener('click', function () {
      var expanded = menuToggle.getAttribute('aria-expanded') === 'true';
      setDrawerOpen(!expanded);
    });

    mobileDrawer.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        setDrawerOpen(false);
      });
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && menuToggle.getAttribute('aria-expanded') === 'true') {
        setDrawerOpen(false);
        menuToggle.focus();
      }
    });
  }

  /* ------------------------------------------------------------------------
     2. FAQ Accordion (Accessible, One Question Per Row)
     ------------------------------------------------------------------------ */
  var faqTriggers = document.querySelectorAll('.faq-trigger');
  faqTriggers.forEach(function (btn) {
    btn.addEventListener('click', function () {
      var expanded = btn.getAttribute('aria-expanded') === 'true';
      var panelId = btn.getAttribute('aria-controls');
      var panel = panelId ? document.getElementById(panelId) : null;
      btn.setAttribute('aria-expanded', expanded ? 'false' : 'true');
      if (panel) {
        panel.hidden = expanded;
      }
    });
  });

  /* ------------------------------------------------------------------------
     3. Flexible Formula Cost Calculator ("Beispiel" - Zero Percentages!)
     ------------------------------------------------------------------------ */
  var slider = document.getElementById('lh-calc-tickets');
  var ticketsOut = document.getElementById('lh-calc-tickets-out');
  var modeBtns = document.querySelectorAll('.calc-mode-btn');
  var channelBtns = document.querySelectorAll('.calc-channel-btn');
  var outHours = document.getElementById('lh-calc-out-hours');
  var outFte = document.getElementById('lh-calc-out-fte');
  var outCost = document.getElementById('lh-calc-out-cost');
  var formulaLive = document.getElementById('lh-calc-formula-live');
  var applyLink = document.getElementById('lh-calc-apply-link');

  var calcState = {
    tickets: 500,
    modeLabel: '',
    modeFactor: 1,
    channelLabel: '',
    channelFactor: 1
  };

  function formatDeInt(num) {
    return Math.round(num).toLocaleString('de-DE');
  }

  function updateCalculator() {
    if (!slider) return;

    var tickets = parseInt(slider.value, 10) || 100;
    var min = parseInt(slider.min, 10) || 100;
    var max = parseInt(slider.max, 10) || 5000;
    var pct = ((tickets - min) / (max - min)) * 100;
    slider.style.setProperty('--slider-pct', pct.toFixed(1) + '%');

    calcState.tickets = tickets;

    var minsPerTicket = parseFloat(calcCfg.minutesPerTicket) || 8;
    var hoursPerFte = parseFloat(calcCfg.hoursPerFte) || 160;
    var hourlyRate = parseFloat(calcCfg.hourlyRate) || 22;
    var currency = calcCfg.currency || '€';
    var tUnit = calcCfg.ticketsUnit || 'Tickets';
    var hUnit = calcCfg.hoursUnit || 'Std.';
    var fUnit = calcCfg.fteUnit || 'FTE';

    var baseHours = (tickets * minsPerTicket) / 60;
    var totalHours = baseHours * calcState.modeFactor * calcState.channelFactor;
    var ftes = Math.max(1, Math.ceil(totalHours / hoursPerFte));
    var exampleCost = totalHours * hourlyRate;

    if (ticketsOut) {
      ticketsOut.textContent = formatDeInt(tickets) + ' ' + tUnit;
    }
    if (outHours) {
      outHours.textContent = formatDeInt(totalHours) + ' ' + hUnit;
    }
    if (outFte) {
      outFte.textContent = String(ftes) + ' ' + fUnit;
    }
    if (outCost) {
      outCost.textContent = formatDeInt(exampleCost) + ' ' + currency;
    }
    if (formulaLive) {
      formulaLive.textContent =
        '(' + formatDeInt(tickets) + ' × ' + minsPerTicket + ' Min. ÷ 60) × ' +
        calcState.modeFactor.toFixed(2).replace('.', ',') + ' × ' +
        calcState.channelFactor.toFixed(2).replace('.', ',') + ' × ' +
        hourlyRate + ' ' + currency + ' = ' + formatDeInt(exampleCost) + ' ' + currency + ' (Beispiel)';
    }
  }

  if (slider) {
    var activeMode = document.querySelector('.calc-mode-btn.is-active');
    if (activeMode) {
      calcState.modeLabel = activeMode.getAttribute('data-label') || '';
      calcState.modeFactor = parseFloat(activeMode.getAttribute('data-factor')) || 1;
    }
    var activeChan = document.querySelector('.calc-channel-btn.is-active');
    if (activeChan) {
      calcState.channelLabel = activeChan.getAttribute('data-label') || '';
      calcState.channelFactor = parseFloat(activeChan.getAttribute('data-factor')) || 1;
    }

    updateCalculator();
    slider.addEventListener('input', updateCalculator);

    modeBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        modeBtns.forEach(function (b) {
          b.classList.remove('is-active');
          b.setAttribute('aria-checked', 'false');
        });
        btn.classList.add('is-active');
        btn.setAttribute('aria-checked', 'true');
        calcState.modeLabel = btn.getAttribute('data-label') || '';
        calcState.modeFactor = parseFloat(btn.getAttribute('data-factor')) || 1;
        updateCalculator();
      });
    });

    channelBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        channelBtns.forEach(function (b) {
          b.classList.remove('is-active');
          b.setAttribute('aria-checked', 'false');
        });
        btn.classList.add('is-active');
        btn.setAttribute('aria-checked', 'true');
        calcState.channelLabel = btn.getAttribute('data-label') || '';
        calcState.channelFactor = parseFloat(btn.getAttribute('data-factor')) || 1;
        updateCalculator();
      });
    });

    if (applyLink) {
      applyLink.addEventListener('click', function () {
        try {
          sessionStorage.setItem('lh_calc_context', JSON.stringify(calcState));
        } catch (err) {
          // Ignore storage unavailability
        }
      });
    }
  }

  /* ------------------------------------------------------------------------
     4. Pre-fill Booking Form from Calculator Session (if available)
     ------------------------------------------------------------------------ */
  var bookingForm = document.getElementById('lh-booking-form');
  var bookingFeedback = document.getElementById('lh-booking-feedback');

  if (bookingForm) {
    try {
      var savedRaw = sessionStorage.getItem('lh_calc_context');
      if (savedRaw) {
        var saved = JSON.parse(savedRaw);
        var ticketsInput = document.getElementById('lh-lead-tickets');
        var channelsInput = document.getElementById('lh-lead-channels');
        var contextInput = document.getElementById('lh-form-calc-context');
        if (ticketsInput && !ticketsInput.value && saved.tickets) {
          ticketsInput.value = String(saved.tickets);
        }
        if (channelsInput && !channelsInput.value && saved.channelLabel) {
          channelsInput.value = saved.channelLabel;
        }
        if (contextInput) {
          contextInput.value =
            (saved.tickets ? saved.tickets + ' Tickets' : '') +
            (saved.modeLabel ? ' · ' + saved.modeLabel : '') +
            (saved.channelLabel ? ' · ' + saved.channelLabel : '');
        }
      }
    } catch (err) {
      // Ignore storage errors
    }
  }

  /* ------------------------------------------------------------------------
     5. 2-Click DSGVO Booking Widget Loader (Optional Calendly / Cal.com)
     ------------------------------------------------------------------------ */
  var loadCalBtn = document.getElementById('lh-load-calendly-btn');
  var widgetSlot = document.getElementById('lh-booking-widget-slot');

  if (loadCalBtn && widgetSlot) {
    loadCalBtn.addEventListener('click', function () {
      var tpl = document.getElementById('lh-custom-booking-tpl');
      if (tpl && tpl.content) {
        var frag = document.importNode(tpl.content, true);
        var scripts = Array.prototype.slice.call(frag.querySelectorAll('script'));
        scripts.forEach(function (oldScript) {
          if (oldScript.parentNode) oldScript.parentNode.removeChild(oldScript);
        });
        widgetSlot.innerHTML = '';
        widgetSlot.appendChild(frag);
        scripts.forEach(function (oldScript) {
          var s = document.createElement('script');
          if (oldScript.src) {
            s.src = oldScript.src;
            s.async = true;
          } else {
            s.textContent = oldScript.textContent;
          }
          document.body.appendChild(s);
        });
        widgetSlot.classList.add('is-loaded');
        return;
      }

      if (cfg.calendlyUrl) {
        var targetSrc = cfg.calendlyUrl;
        try {
          var u = new URL(cfg.calendlyUrl);
          if (u.hostname.indexOf('calendly.com') !== -1 && !u.searchParams.has('embed_type')) {
            u.searchParams.set('embed_domain', window.location.hostname || 'localhost');
            u.searchParams.set('embed_type', 'Inline');
            targetSrc = u.toString();
          }
        } catch (err) {
          targetSrc = cfg.calendlyUrl;
        }
        var iframe = document.createElement('iframe');
        iframe.src = targetSrc;
        iframe.className = 'booking-iframe';
        iframe.title = 'Terminbuchung';
        iframe.loading = 'lazy';
        widgetSlot.innerHTML = '';
        widgetSlot.appendChild(iframe);
        widgetSlot.classList.add('is-loaded');
      }
    });
  }

  /* ------------------------------------------------------------------------
     6. 9-Field Consultation Booking Form Submission
     ------------------------------------------------------------------------ */
  function showFeedback(el, type, text) {
    if (!el) return;
    el.className = 'form-feedback form-field--full ' + (type === 'success' ? 'is-success' : 'is-error');
    el.textContent = text;
    el.hidden = false;
  }

  if (bookingForm) {
    bookingForm.addEventListener('submit', function (e) {
      e.preventDefault();

      var nameVal = (document.getElementById('lh-lead-name') || { value: '' }).value.trim();
      var companyVal = (document.getElementById('lh-lead-company') || { value: '' }).value.trim();
      var branchVal = (document.getElementById('lh-lead-branch') || { value: '' }).value.trim();
      var ticketsVal = (document.getElementById('lh-lead-tickets') || { value: '' }).value.trim();
      var langsVal = (document.getElementById('lh-lead-languages') || { value: '' }).value.trim();
      var channelsVal = (document.getElementById('lh-lead-channels') || { value: '' }).value.trim();
      var helpdeskVal = (document.getElementById('lh-lead-helpdesk') || { value: '' }).value.trim();
      var emailVal = (document.getElementById('lh-lead-email') || { value: '' }).value.trim();
      var phoneVal = (document.getElementById('lh-lead-phone') || { value: '' }).value.trim();
      var calcContextVal = (document.getElementById('lh-form-calc-context') || { value: '' }).value.trim();
      var consentBox = document.getElementById('lh-lead-consent');
      var hpVal = (document.getElementById('lh-booking-hp') || { value: '' }).value;

      if (!emailVal || emailVal.indexOf('@') === -1 || emailVal.indexOf('.') === -1) {
        showFeedback(bookingFeedback, 'error', i18n.emailRequired || 'Bitte geben Sie eine gültige E-Mail-Adresse ein.');
        return;
      }

      if (!nameVal || !companyVal || !consentBox || !consentBox.checked) {
        showFeedback(bookingFeedback, 'error', i18n.fieldsRequired || 'Bitte füllen Sie die Pflichtfelder aus und bestätigen Sie die Datenschutzerklärung.');
        return;
      }

      var submitBtn = bookingForm.querySelector('button[type="submit"]');
      if (submitBtn) submitBtn.disabled = true;

      var body = new URLSearchParams();
      body.append('action', 'lingohouse_submit_lead');
      body.append('nonce', cfg.nonce || '');
      body.append('name', nameVal);
      body.append('company', companyVal);
      body.append('branch', branchVal);
      body.append('tickets', ticketsVal);
      body.append('languages', langsVal);
      body.append('channels', channelsVal);
      body.append('helpdesk', helpdeskVal);
      body.append('email', emailVal);
      body.append('phone', phoneVal);
      body.append('calc_context', calcContextVal);
      body.append('privacy_consent', '1');
      body.append('website_url', hpVal);

      fetch(cfg.ajaxUrl || '/wp-admin/admin-ajax.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
        body: body.toString(),
        credentials: 'same-origin'
      })
        .then(function (res) {
          return res.json();
        })
        .then(function (json) {
          if (submitBtn) submitBtn.disabled = false;
          if (!json || !json.success) {
            var errMsg = (json && json.data && json.data.message) ? json.data.message : (i18n.fieldsRequired || 'Fehler.');
            showFeedback(bookingFeedback, 'error', errMsg);
            return;
          }

          showFeedback(bookingFeedback, 'success', json.data.message || i18n.bookingSaved);
          bookingForm.reset();
          try {
            sessionStorage.removeItem('lh_calc_context');
          } catch (err) {
            // Ignore
          }
        })
        .catch(function () {
          if (submitBtn) submitBtn.disabled = false;
          showFeedback(bookingFeedback, 'error', i18n.networkError || 'Verbindungsfehler.');
        });
    });
  }
})();
