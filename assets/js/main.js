/**
 * Lingo House Frontend Interactions (Zero Dependencies, 100% Local)
 */
(function () {
  'use strict';

  var cfg = window.lingoHouseConfig || {};
  var i18n = cfg.i18n || {};

  var state = {
    email: '',
    ftes: 5,
    mode: ''
  };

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
     2. Interactive ROI Calculator
     ------------------------------------------------------------------------ */
  var slider = document.getElementById('lh-roi-slider');
  var fteOutput = document.getElementById('lh-roi-fte-output');
  var modeButtons = document.querySelectorAll('.roi-mode-btn');
  var selectionSummary = document.getElementById('lh-roi-selection-summary');
  var applyBtn = document.getElementById('lh-roi-apply-btn');

  var hiddenFtes = document.getElementById('lh-form-roi-ftes');
  var hiddenMode = document.getElementById('lh-form-roi-mode');
  var contextPill = document.getElementById('lh-roi-context-pill');
  var contextText = document.getElementById('lh-roi-context-text');

  function getUnitLabel(count) {
    return parseInt(count, 10) === 1
      ? (i18n.fteSingular || 'Agent')
      : (i18n.ftePlural || 'Agenten');
  }

  function syncRoiUI() {
    if (!slider) return;
    var val = parseInt(slider.value, 10) || 1;
    var min = parseInt(slider.min, 10) || 1;
    var max = parseInt(slider.max, 10) || 25;
    var pct = ((val - min) / (max - min)) * 100;

    state.ftes = val;
    slider.style.setProperty('--slider-pct', pct.toFixed(1) + '%');

    var fteLabel = val + ' ' + getUnitLabel(val);
    if (fteOutput) {
      fteOutput.textContent = fteLabel;
    }

    var summary = state.mode ? (fteLabel + ' · ' + state.mode) : fteLabel;
    if (selectionSummary) {
      selectionSummary.textContent = summary;
    }
    if (hiddenFtes) hiddenFtes.value = String(val);
    if (hiddenMode) hiddenMode.value = state.mode;
    if (contextPill && contextText && state.mode) {
      contextText.textContent = summary;
    }
  }

  if (slider) {
    var activeModeBtn = document.querySelector('.roi-mode-btn.is-active');
    if (activeModeBtn) {
      state.mode = activeModeBtn.getAttribute('data-mode-label') || '';
    }
    syncRoiUI();

    slider.addEventListener('input', syncRoiUI);

    modeButtons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        modeButtons.forEach(function (b) {
          b.classList.remove('is-active');
          b.setAttribute('aria-checked', 'false');
        });
        btn.classList.add('is-active');
        btn.setAttribute('aria-checked', 'true');
        state.mode = btn.getAttribute('data-mode-label') || '';
        syncRoiUI();
      });
    });

    if (applyBtn) {
      applyBtn.addEventListener('click', function () {
        syncRoiUI();
        if (contextPill && contextText) {
          contextText.textContent = state.ftes + ' ' + getUnitLabel(state.ftes) + (state.mode ? ' · ' + state.mode : '');
          contextPill.hidden = false;
        }
      });
    }
  }

  /* ------------------------------------------------------------------------
     3. AJAX Lead Submission Helper
     ------------------------------------------------------------------------ */
  function showFeedback(el, type, text) {
    if (!el) return;
    el.className = 'form-feedback ' + (type === 'success' ? 'is-success' : 'is-error');
    el.textContent = text;
    el.hidden = false;
  }

  function submitLead(payload) {
    var body = new URLSearchParams();
    body.append('action', 'lingohouse_submit_lead');
    body.append('nonce', cfg.nonce || '');
    Object.keys(payload).forEach(function (key) {
      body.append(key, payload[key]);
    });

    return fetch(cfg.ajaxUrl || '/wp-admin/admin-ajax.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
      body: body.toString(),
      credentials: 'same-origin'
    }).then(function (res) {
      return res.json();
    });
  }

  /* ------------------------------------------------------------------------
     4. Section 1: Hero Email Conversion Form
     ------------------------------------------------------------------------ */
  var heroForm = document.getElementById('lh-hero-form');
  var heroEmailInput = document.getElementById('lh-hero-email');
  var heroFeedback = document.getElementById('lh-hero-feedback');
  var bookingContactInput = document.getElementById('lh-lead-contact');

  if (heroForm && heroEmailInput) {
    heroForm.addEventListener('submit', function (e) {
      e.preventDefault();
      var emailVal = heroEmailInput.value.trim();
      var hpVal = (document.getElementById('lh-hero-hp') || {}).value || '';

      if (!emailVal || emailVal.indexOf('@') === -1 || emailVal.indexOf('.') === -1) {
        showFeedback(heroFeedback, 'error', i18n.emailRequired || 'Bitte geben Sie eine gültige E-Mail-Adresse ein.');
        heroEmailInput.focus();
        return;
      }

      var submitBtn = heroForm.querySelector('button[type="submit"]');
      if (submitBtn) submitBtn.disabled = true;

      submitLead({
        source: 'hero_email',
        email: emailVal,
        website_url: hpVal
      })
        .then(function (json) {
          if (submitBtn) submitBtn.disabled = false;
          if (!json || !json.success) {
            var errMsg = (json && json.data && json.data.message) ? json.data.message : (i18n.emailRequired || 'Fehler.');
            showFeedback(heroFeedback, 'error', errMsg);
            return;
          }

          state.email = emailVal;
          if (bookingContactInput && !bookingContactInput.value) {
            bookingContactInput.value = emailVal;
          }
          showFeedback(heroFeedback, 'success', json.data.message || i18n.heroSaved);

          var rechner = document.getElementById('rechner');
          if (rechner) {
            rechner.scrollIntoView({ behavior: 'smooth', block: 'start' });
          }
        })
        .catch(function () {
          if (submitBtn) submitBtn.disabled = false;
          showFeedback(heroFeedback, 'error', i18n.networkError || 'Verbindungsfehler.');
        });
    });
  }

  /* ------------------------------------------------------------------------
     5. Section 9: 2-Click DSGVO Booking Widget Loader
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
     6. Section 9: Alternative Contact Form Submission
     ------------------------------------------------------------------------ */
  var bookingForm = document.getElementById('lh-booking-form');
  var bookingFeedback = document.getElementById('lh-booking-feedback');

  if (bookingForm) {
    bookingForm.addEventListener('submit', function (e) {
      e.preventDefault();

      var nameVal = (document.getElementById('lh-lead-name') || { value: '' }).value.trim();
      var companyVal = (document.getElementById('lh-lead-company') || { value: '' }).value.trim();
      var contactVal = (document.getElementById('lh-lead-contact') || { value: '' }).value.trim();
      var consentBox = document.getElementById('lh-lead-consent');
      var hpVal = (document.getElementById('lh-booking-hp') || {}).value || '';

      if (!nameVal || !companyVal || !contactVal || !consentBox || !consentBox.checked) {
        showFeedback(bookingFeedback, 'error', i18n.fieldsRequired || 'Bitte alle Pflichtfelder ausfüllen.');
        return;
      }

      var submitBtn = bookingForm.querySelector('button[type="submit"]');
      if (submitBtn) submitBtn.disabled = true;

      submitLead({
        source: 'booking_form',
        name: nameVal,
        company: companyVal,
        contact: contactVal,
        email: state.email || '',
        roi_ftes: (hiddenFtes && hiddenFtes.value) ? hiddenFtes.value : String(state.ftes),
        roi_mode: (hiddenMode && hiddenMode.value) ? hiddenMode.value : state.mode,
        privacy_consent: '1',
        website_url: hpVal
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
        })
        .catch(function () {
          if (submitBtn) submitBtn.disabled = false;
          showFeedback(bookingFeedback, 'error', i18n.networkError || 'Verbindungsfehler.');
        });
    });
  }
})();
