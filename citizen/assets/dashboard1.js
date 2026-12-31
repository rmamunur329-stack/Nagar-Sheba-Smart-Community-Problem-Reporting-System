(function () {
  'use strict';

  var MOBILE_BREAKPOINT = 600;

  var main = document.querySelector('main');
  var intro = main.querySelector('p');
  var sections = document.querySelectorAll('section');

  function addGreeting() {
    var now = new Date();
    var hour = now.getHours();
    var word = hour < 12 ? 'Good morning' : (hour < 18 ? 'Good afternoon' : 'Good evening');
    var dateText = now.toLocaleDateString(undefined, {
      weekday: 'long', year: 'numeric', month: 'long', day: 'numeric'
    });

    var greet = document.createElement('p');
    greet.style.cssText = 'font-size:14px;color:#777;margin:0 0 5px 0;';
    greet.textContent = word + '! Today is ' + dateText + '.';
    intro.insertAdjacentElement('beforebegin', greet);
  }

  function showBanner(message) {
    var banner = document.createElement('div');
    banner.setAttribute('role', 'status');
    banner.style.cssText =
      'position:relative;background:#e6f4ea;color:#1e6b35;border:1px solid #a8d5b5;' +
      'border-radius:8px;padding:12px 40px 12px 15px;margin-top:15px;font-size:15px;' +
      'text-align:left;transition:opacity .4s;';
    banner.textContent = message;

    var close = document.createElement('span');
    close.textContent = '\u00D7';
    close.setAttribute('aria-label', 'Dismiss');
    close.style.cssText =
      'position:absolute;right:12px;top:6px;font-size:22px;cursor:pointer;line-height:1.4;';
    banner.appendChild(close);

    function dismiss() {
      banner.style.opacity = '0';
      setTimeout(function () { if (banner.parentNode) banner.parentNode.removeChild(banner); }, 400);
    }
    close.addEventListener('click', dismiss);
    setTimeout(dismiss, 6000);

    intro.insertAdjacentElement('afterend', banner);
  }

  function handleNewReport() {
    var type = main.getAttribute('data-new-type');
    if (type) {
      showBanner('Your ' + type + ' was submitted successfully.');
    }
  }

  function addReportCount() {
    var count = Number(main.getAttribute('data-report-count'));
    sections.forEach(function (sec) {
      var title = sec.querySelector('h3');
      if (title && title.textContent.trim() === 'My Reports') {
        var badge = document.createElement('span');
        badge.textContent = count;
        badge.title = count + ' submitted report' + (count === 1 ? '' : 's');
        badge.style.cssText =
          'display:inline-block;min-width:22px;padding:0 7px;margin-left:8px;' +
          'background:#243a63;color:#fff;border-radius:11px;font-size:13px;' +
          'line-height:22px;vertical-align:middle;';
        title.appendChild(badge);
      }
    });
  }

  function makeCardsClickable() {
    sections.forEach(function (sec) {
      var link = sec.querySelector('a');
      if (!link) return;

      sec.style.cursor = 'pointer';
      sec.setAttribute('tabindex', '0');
      sec.setAttribute('role', 'link');

      sec.addEventListener('click', function (e) {
        if (e.target.tagName !== 'A') window.location.href = link.href;
      });

      sec.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') window.location.href = link.href;
      });

      sec.addEventListener('touchstart', function () {
        sec.style.borderColor = '#243a63';
        sec.style.backgroundColor = '#eef3fa';
      }, { passive: true });

      ['touchend', 'touchcancel'].forEach(function (evt) {
        sec.addEventListener(evt, function () {
          sec.style.borderColor = '';
          sec.style.backgroundColor = '';
        });
      });

      sec.addEventListener('focus', function () { sec.style.outline = '2px solid #9bb9ed'; });
      sec.addEventListener('blur', function () { sec.style.outline = ''; });
    });
  }

  function adjustLayout() {
    var small = window.innerWidth <= MOBILE_BREAKPOINT;
    sections.forEach(function (sec) {
      sec.style.padding = small ? '15px' : '20px';
      sec.style.marginTop = small ? '12px' : '20px';
    });
  }

  window.addEventListener('resize', adjustLayout);
  window.addEventListener('orientationchange', adjustLayout);

  addGreeting();
  handleNewReport();
  addReportCount();
  makeCardsClickable();
  adjustLayout();
})();
