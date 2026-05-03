/**
 * Inisialisasi Flatpickr untuk input bertanda .js-calendar-date (tanggal)
 * dan .js-calendar-datetime (tanggal+waktu). Locale dari data-app-locale pada <body>.
 */
(function () {
  function localeObject() {
    var loc = document.body && document.body.getAttribute('data-app-locale');
    if (loc === 'id' && typeof flatpickr !== 'undefined' && flatpickr.l10ns && flatpickr.l10ns.id) {
      return flatpickr.l10ns.id;
    }
    return undefined;
  }

  function bindDateInputs(locale) {
    document.querySelectorAll('input.js-calendar-date').forEach(function (el) {
      if (el._flatpickr) {
        return;
      }
      flatpickr(el, {
        locale: locale,
        dateFormat: 'Y-m-d',
        altInput: true,
        altFormat: 'd/m/Y',
        allowInput: false,
        clickOpens: true,
        disableMobile: true,
        monthSelectorType: 'static',
      });
    });
  }

  function bindDateTimeInputs(locale) {
    document.querySelectorAll('input.js-calendar-datetime').forEach(function (el) {
      if (el._flatpickr) {
        return;
      }
      flatpickr(el, {
        locale: locale,
        enableTime: true,
        time_24hr: true,
        dateFormat: 'Y-m-d H:i',
        altInput: true,
        altFormat: 'd/m/Y H:i',
        allowInput: false,
        clickOpens: true,
        disableMobile: true,
        monthSelectorType: 'static',
      });
    });
  }

  function init() {
    if (typeof flatpickr === 'undefined') {
      return;
    }
    var locale = localeObject();
    bindDateInputs(locale);
    bindDateTimeInputs(locale);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
