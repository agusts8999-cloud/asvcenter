/**
 * Format number inputs with thousand separators (display) and parse on submit.
 * Expects data-thousand-sep and data-decimal-sep on <body> or parent.
 */
(function () {
  function sepsFrom(el) {
    var root = el && el.closest ? el.closest('[data-thousand-sep]') : null;
    if (!root) {
      root = document.body;
    }
    return {
      thousand: root.getAttribute('data-thousand-sep') || '.',
      decimal: root.getAttribute('data-decimal-sep') || ',',
    };
  }

  function parseDisplay(str, thousand, decimal) {
    if (!str || typeof str !== 'string') {
      return '';
    }
    var s = str.replace(new RegExp('\\' + thousand, 'g'), '');
    s = s.replace(decimal, '.');
    s = s.replace(/[^\d.-]/g, '');
    return s;
  }

  /**
   * Canonical numeric string for formatDisplay (e.g. "16000.00").
   * When locale uses comma as decimal, server may still send dot decimals — parseDisplay would strip dots as thousands.
   */
  function parseMoneyToCanonical(str, thousand, decimal) {
    if (str === null || str === undefined) {
      return '';
    }
    var s = String(str).trim();
    if (s === '') {
      return '';
    }
    if (decimal !== '.' && s.indexOf(decimal) === -1) {
      if (/^-?\d+\.\d+$/.test(s)) {
        return s;
      }
      if (/^-?\d+$/.test(s)) {
        return s;
      }
    }
    return parseDisplay(s, thousand, decimal);
  }

  function formatDisplay(raw, thousand, decimal) {
    if (raw === '' || raw === null || raw === undefined) {
      return '';
    }
    var rawStr = String(raw).trim().replace(',', '.');
    var sign = '';
    if (rawStr.startsWith('-')) {
      sign = '-';
      rawStr = rawStr.slice(1);
    }
    var n = parseFloat(rawStr);
    if (isNaN(n)) {
      return '';
    }
    var dot = rawStr.indexOf('.');
    var intDigits = dot >= 0 ? rawStr.slice(0, dot) : rawStr;
    intDigits = intDigits.replace(/\D/g, '');
    var fracDigits = dot >= 0 ? rawStr.slice(dot + 1).replace(/\D/g, '').slice(0, 4) : '';
    if (intDigits === '' && fracDigits !== '') {
      intDigits = '0';
    } else if (intDigits === '' && n === 0 && !fracDigits) {
      return '0';
    } else if (intDigits === '' && n !== 0) {
      intDigits = String(Math.trunc(Math.abs(n)));
    }

    var chunks = [];
    for (var i = intDigits.length; i > 0; i -= 3) {
      chunks.push(intDigits.slice(Math.max(0, i - 3), i));
    }
    var intFormatted = sign + chunks.reverse().join(thousand);
    if (fracDigits.length > 0) {
      return intFormatted + decimal + fracDigits.slice(0, 2);
    }
    return intFormatted;
  }

  function applyMoneyDisplay(input) {
    var seps = sepsFrom(input);
    var s = input.value;
    if (s === '' || s === null || s === undefined) {
      return;
    }
    var canonical = parseMoneyToCanonical(s, seps.thousand, seps.decimal);
    if (canonical === '') {
      return;
    }
    input.value = formatDisplay(canonical, seps.thousand, seps.decimal);
  }

  function wireInput(input) {
    if (input.dataset.moneyWired) {
      return;
    }
    input.dataset.moneyWired = '1';

    input.addEventListener('focus', function () {
      var seps = sepsFrom(input);
      var p = parseMoneyToCanonical(input.value, seps.thousand, seps.decimal);
      if (p === '') {
        p = parseDisplay(input.value, seps.thousand, seps.decimal);
      }
      if (p !== '') {
        input.value = p;
      }
    });

    input.addEventListener('blur', function () {
      var seps = sepsFrom(input);
      var p = parseMoneyToCanonical(input.value, seps.thousand, seps.decimal);
      if (p === '') {
        return;
      }
      input.value = formatDisplay(p, seps.thousand, seps.decimal);
    });

    applyMoneyDisplay(input);
  }

  function prepareForm(form) {
    form.addEventListener('submit', function () {
      form.querySelectorAll('input.js-money-input').forEach(function (input) {
        var seps = sepsFrom(input);
        var p = parseMoneyToCanonical(input.value, seps.thousand, seps.decimal);
        if (p === '') {
          p = parseDisplay(input.value, seps.thousand, seps.decimal);
        }
        input.value = p;
      });
    });
  }

  function prepareFormOnce(form) {
    if (form.dataset.moneyFormPrepared) {
      return;
    }
    form.dataset.moneyFormPrepared = '1';
    prepareForm(form);
  }

  function initScope(root) {
    var scope = root || document;
    scope.querySelectorAll('input.js-money-input').forEach(wireInput);
    scope.querySelectorAll('form').forEach(function (f) {
      if (f.querySelector('input.js-money-input')) {
        prepareFormOnce(f);
      }
    });
  }

  document.addEventListener('DOMContentLoaded', function () {
    initScope(document);
  });

  /**
   * Call after changing input.value from script or injecting HTML (AJAX).
   * Already-wired inputs get display reapplied; new inputs get wired once.
   */
  window.refreshMoneyInputs = function (root) {
    var scope = root || document;
    scope.querySelectorAll('input.js-money-input').forEach(function (input) {
      if (!input.dataset.moneyWired) {
        wireInput(input);
      } else {
        applyMoneyDisplay(input);
      }
    });
    scope.querySelectorAll('form').forEach(function (f) {
      if (f.querySelector('input.js-money-input')) {
        prepareFormOnce(f);
      }
    });
  };
})();
