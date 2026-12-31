(function () {
  'use strict';

  var MIN_CHARS = 10;
  var MAX_CHARS = 500;
  var MOBILE_BREAKPOINT = 600;
  var DRAFT_KEY = 'nagarSheba_reportDraft';

  var form = document.getElementById('reportForm');
  var textarea = document.getElementById('details');
  var place = document.getElementById('location');
  var submitBtn = document.getElementById('submitBtn');
  var leftCol = document.getElementById('leftCol');
  var options = document.querySelectorAll('.option');
  var radios = document.querySelectorAll('input[name="ReportType"]');
  var submitArea = document.querySelector('.submit-area');

  textarea.setAttribute('maxlength', MAX_CHARS);

  var counter = document.getElementById('counter');

  var errorBox = document.getElementById('errorBox');

  function showError(msg) {
    errorBox.textContent = msg;
    errorBox.style.display = 'block';
  }

  function hideError() {
    errorBox.style.display = 'none';
  }

  function updateCounter() {
    var len = textarea.value.length;
    counter.textContent = len + ' / ' + MAX_CHARS;
    counter.style.color = len >= MAX_CHARS ? '#b3261e' : (len < MIN_CHARS ? '#777' : '#2e7d32');
  }

  function updateSelectedOption() {
    options.forEach(function (label) {
      var input = label.querySelector('input');
      if (input.checked) {
        label.style.backgroundColor = '#d6e4ff';
        label.style.borderColor = '#243a63';
        label.style.fontWeight = 'bold';
      } else {
        label.style.backgroundColor = '';
        label.style.borderColor = '';
        label.style.fontWeight = '';
      }
    });
  }

  function adjustLayout() {
    if (window.innerWidth > MOBILE_BREAKPOINT) {
      var h = leftCol.offsetHeight - 140;
      textarea.style.height = Math.max(h, 200) + 'px';
    } else {
      textarea.style.height = '200px';
    }
  }

  function saveDraft() {
    try {
      var checked = document.querySelector('input[name="ReportType"]:checked');
      localStorage.setItem(DRAFT_KEY, JSON.stringify({
        type: checked ? checked.value : '',
        details: textarea.value
      }));
    } catch (e) { }
  }

  function loadDraft() {
    try {
      var raw = localStorage.getItem(DRAFT_KEY);
      if (!raw) return;
      var draft = JSON.parse(raw);
      textarea.value = draft.details || '';
      radios.forEach(function (r) { r.checked = (r.value === draft.type); });
    } catch (e) { }
  }

  function clearDraft() {
    try { localStorage.removeItem(DRAFT_KEY); } catch (e) { }
  }

  radios.forEach(function (r) {
    r.addEventListener('change', function () {
      updateSelectedOption();
      hideError();
      saveDraft();
    });
  });

  textarea.addEventListener('input', function () {
    updateCounter();
    hideError();
    saveDraft();
  });

  window.addEventListener('resize', adjustLayout);
  window.addEventListener('orientationchange', adjustLayout);

  form.addEventListener('submit', function (e) {
    var checked = document.querySelector('input[name="ReportType"]:checked');
    var text = textarea.value.trim();

    if (!checked) {
      e.preventDefault();
      showError('Please choose a type of report.');
      leftCol.scrollIntoView({ behavior: 'smooth', block: 'center' });
      return;
    }

    if (place.value.trim().length < 3) {
      e.preventDefault();
      showError('Please enter the location.');
      place.focus();
      return;
    }

    if (text.length < MIN_CHARS) {
      e.preventDefault();
      showError('Please describe the problem in at least ' + MIN_CHARS + ' characters.');
      textarea.focus();
      return;
    }

    e.preventDefault();
    textarea.value = text;
    submitBtn.disabled = true;
    submitBtn.textContent = 'Submitting...';
    submitBtn.style.opacity = '0.7';
    submitBtn.style.cursor = 'not-allowed';

    sendForm(form).then(function (data) {
      if (data.success) {
        clearDraft();
        window.location.href = data.redirect;
        return;
      }
      if (data.redirect) {
        window.location.href = data.redirect;
        return;
      }
      var messages = Object.keys(data.errors || {}).map(function (key) { return data.errors[key]; });
      showError(messages.join(' '));
      submitBtn.disabled = false;
      submitBtn.textContent = 'Submit';
      submitBtn.style.opacity = '';
      submitBtn.style.cursor = '';
    });
  });

  loadDraft();
  updateSelectedOption();
  updateCounter();
  adjustLayout();
})();
