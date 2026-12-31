(function () {
  'use strict';

  var feedbacks = [];
  var emptyMessage = 'Loading...';
  var MOBILE_BREAKPOINT = 600;

  var list = document.getElementById('feedback-list');
  var currentFilter = document.querySelector('main').getAttribute('data-filter') || 'All';
  var toolbar = null;

  function loadFeedbacks() {
    getJson('feedbacks-data1.php')
      .then(function (data) {
        feedbacks = data.feedbacks || [];
        emptyMessage = 'No feedback received yet.';
        render();
      })
      .catch(function () {
        emptyMessage = 'Could not load the feedback. Please reload the page.';
        render();
      });
  }

  function formatDate(value) {
    var d = new Date(value);
    if (isNaN(d.getTime())) return value || 'N/A';
    var dd = String(d.getDate()).padStart(2, '0');
    var mm = String(d.getMonth() + 1).padStart(2, '0');
    return dd + '-' + mm + '-' + d.getFullYear();
  }

  function buildCard(item) {
    var section = document.createElement('section');
    section.className = 'feedback';

    var h3 = document.createElement('h3');
    h3.textContent = item.type || 'Report';

    var meta = document.createElement('p');
    meta.className = 'meta';
    meta.textContent = 'From: ' + (item.officer || 'Officer') + ' | Date: ' + formatDate(item.date);

    var msg = document.createElement('p');
    msg.className = 'message';
    msg.textContent = item.message || '';

    section.appendChild(h3);
    section.appendChild(meta);
    section.appendChild(msg);
    return section;
  }

  function buildToolbar(items) {
    var types = ['All'];
    items.forEach(function (f) {
      if (f.type && types.indexOf(f.type) === -1) types.push(f.type);
    });

    var bar = document.createElement('div');
    bar.style.cssText =
      'display:flex;flex-wrap:wrap;gap:10px;align-items:center;' +
      'justify-content:space-between;margin-top:20px;text-align:left;';

    var count = document.createElement('span');
    count.id = 'feedback-count';
    count.style.cssText = 'font-size:14px;color:#555;';
    bar.appendChild(count);

    if (types.length > 2) {
      var select = document.createElement('select');
      select.setAttribute('aria-label', 'Filter by report type');
      select.style.cssText =
        'padding:8px 10px;border:1px solid #bbb;border-radius:5px;' +
        'font-size:14px;background:#fff;color:#333;max-width:100%;';
      types.forEach(function (t) {
        var opt = document.createElement('option');
        opt.value = t;
        opt.textContent = t === 'All' ? 'All report types' : t;
        if (t === currentFilter) opt.selected = true;
        select.appendChild(opt);
      });
      select.addEventListener('change', function () {
        currentFilter = select.value;
        render();
      });
      bar.appendChild(select);
    }

    return bar;
  }

  function render() {
    var all = feedbacks.slice();

    all.sort(function (a, b) {
      return new Date(b.date).getTime() - new Date(a.date).getTime() || 0;
    });

    list.innerHTML = '';

    if (all.length === 0) {
      var empty = document.createElement('p');
      empty.className = 'empty';
      empty.textContent = emptyMessage;
      list.appendChild(empty);
      return;
    }

    var stillExists = all.some(function (f) { return f.type === currentFilter; });
    if (currentFilter !== 'All' && !stillExists) currentFilter = 'All';

    toolbar = buildToolbar(all);
    list.appendChild(toolbar);

    var shown = all.filter(function (f) {
      return currentFilter === 'All' || f.type === currentFilter;
    });

    shown.forEach(function (item) { list.appendChild(buildCard(item)); });

    document.getElementById('feedback-count').textContent =
      'Showing ' + shown.length + ' of ' + all.length + ' feedback' + (all.length === 1 ? '' : 's');

    adjustLayout();
  }

  function adjustLayout() {
    var small = window.innerWidth <= MOBILE_BREAKPOINT;
    document.querySelectorAll('.feedback').forEach(function (card) {
      card.style.padding = small ? '15px' : '20px';
      card.style.marginTop = small ? '12px' : '20px';
    });
    if (toolbar) toolbar.style.justifyContent = small ? 'center' : 'space-between';
  }

  window.addEventListener('resize', adjustLayout);
  window.addEventListener('orientationchange', adjustLayout);

  render();
  loadFeedbacks();
})();
