/* Admin panel behaviour. Every form also works without this file, except adding rows. */
(function () {
  'use strict';
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var csrf = ($('meta[name=csrf-token]') || {}).content;
  var dirty = false, next = 1000;
  var markDirty = function () { dirty = true; $$('[data-unsaved]').forEach(function (e) { e.hidden = false; }); };
  var post = function (url, body) {
    return fetch(url, { method: 'POST', credentials: 'same-origin', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf }, body: JSON.stringify(body) })
      .then(function (r) { if (!r.ok) throw new Error(r.status); return r.json(); });
  };
  var toast = function (text) {
    $$('.toast').forEach(function (t) { t.remove(); });
    var p = document.createElement('p'); p.className = 'toast'; p.setAttribute('role', 'status'); p.textContent = text;
    document.body.appendChild(p); fade(p);
  };
  var fade = function (p) { setTimeout(function () { p.style.opacity = 0; setTimeout(function () { p.remove(); }, 350); }, 4000); };
  $$('[data-toast]').forEach(fade);

  // Confirmation dialog: "Question? Explanation." becomes a heading and a line of text
  var ask = function (text, action, done) {
    var d = document.createElement('dialog'), cut = text.lastIndexOf('? ') + 1;
    d.className = 'ask'; d.setAttribute('aria-labelledby', 'ask-t'); d.setAttribute('aria-describedby', 'ask-d');
    d.innerHTML = '<span class="ask-icon" aria-hidden="true">!</span><h2 id="ask-t"></h2><p id="ask-d"></p><div><button type="button" class="btn btn--quiet" autofocus>Cancel</button><button type="button" class="btn btn--solid-danger"></button></div>';
    $('h2', d).textContent = text.slice(0, cut); $('p', d).textContent = text.slice(cut).trim();
    var b = $$('button', d); b[1].textContent = action;
    b[0].addEventListener('click', function () { d.close(); });
    b[1].addEventListener('click', function () { d.close(); done(); });
    d.addEventListener('click', function (e) { if (e.target === d) d.close(); });
    d.addEventListener('close', function () { d.remove(); });
    document.body.appendChild(d); d.showModal();
  };
  // Leaving a form with unsaved changes through a link on the page
  document.addEventListener('click', function (e) {
    var a = e.target.closest('a[href]');
    if (!dirty || !a || a.target || e.ctrlKey || e.metaKey || e.shiftKey || a.protocol.indexOf('http') || (a.hash && a.pathname === location.pathname)) return;
    e.preventDefault();
    ask('Leave without saving? Your changes on this page will be lost.', 'Leave', function () { dirty = false; location.href = a.href; });
  });

  // Menu drawer
  var menuBtn = $('[data-menu]');
  var menu = function (open) {
    document.body.classList.toggle('menu-open', open);
    menuBtn.setAttribute('aria-expanded', open);
    if (open) $('.side a').focus(); else menuBtn.focus();
  };
  if (menuBtn) menuBtn.addEventListener('click', function () { menu(true); });
  var here = $('.side [aria-current]');
  if (here && here.offsetTop > window.innerHeight - 80) $('.side').scrollTop = here.offsetTop - 200;

  // Text areas grow with their content
  var grow = function (t) { if (t.offsetParent) { t.style.height = 'auto'; t.style.height = Math.min(t.scrollHeight + 2, 520) + 'px'; } };
  $$('textarea[data-grow]').forEach(grow);

  // One option per line, edited as a list. The text area stays the field that is sent.
  $$('textarea[data-items]').forEach(function (t) {
    var label = document.querySelector('label[for="' + t.id + '"]').firstChild.textContent.trim(), box = document.createElement('div'), list = document.createElement('div'), add = document.createElement('button');
    box.className = 'items'; add.type = 'button'; add.className = 'items-add'; add.textContent = '+ Add option';
    var sync = function () { t.value = $$('input', list).map(function (i) { return i.value.trim(); }).filter(Boolean).join('\n'); markDirty(); };
    var item = function (value, after) {
      var row = document.createElement('div'), i = document.createElement('input');
      row.className = 'item'; i.value = value; i.setAttribute('aria-label', label + ' option'); row.appendChild(i);
      [['Move up', '↑'], ['Move down', '↓'], ['Remove', '×']].forEach(function (b) {
        var x = document.createElement('button'); x.type = 'button'; x.textContent = b[1]; x.title = b[0]; x.setAttribute('aria-label', b[0]);
        x.addEventListener('click', function () {
          if (b[1] === '×') { var n = row.nextElementSibling || row.previousElementSibling; row.remove(); (n ? $('input', n) : add).focus(); }
          else if (b[1] === '↑' && row.previousElementSibling) { list.insertBefore(row, row.previousElementSibling); x.focus(); }
          else if (b[1] === '↓' && row.nextElementSibling) { list.insertBefore(row.nextElementSibling, row); x.focus(); }
          sync();
        });
        row.appendChild(x);
      });
      i.addEventListener('input', sync);
      i.addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); item('', row).focus(); } });
      i.addEventListener('paste', function (e) {
        var lines = e.clipboardData.getData('text').split(/\r?\n/).filter(function (l) { return l.trim(); });
        if (lines.length < 2) return;
        e.preventDefault(); var at = row; lines.forEach(function (l, n) { if (!n && !i.value) i.value = l; else at = item(l, at).parentNode; }); sync();
      });
      list.insertBefore(row, after ? after.nextElementSibling : null);
      return i;
    };
    t.value.split('\n').filter(function (l) { return l.trim(); }).forEach(function (l) { item(l); });
    add.addEventListener('click', function () { item('').focus(); });
    box.appendChild(list); box.appendChild(add); t.hidden = true; t.parentNode.insertBefore(box, t.nextSibling);
    document.querySelector('label[for="' + t.id + '"]').removeAttribute('for');
  });

  // Settings: one section at a time, remembered in the address
  var tabs = $('[data-tabs]');
  if (tabs) {
    var showTab = function (id) {
      var links = $$('.subnav a', tabs);
      if (!links.some(function (a) { return a.hash === '#' + id; })) id = ($('.subnav [data-bad]', tabs) || links[0]).hash.slice(1);
      $$('[data-tab]', tabs).forEach(function (s) { s.hidden = s.id !== id; });
      links.forEach(function (a) { if (a.hash === '#' + id) { a.setAttribute('aria-current', 'true'); var n = a.parentNode; n.scrollLeft = a.offsetLeft - n.offsetLeft - 16; } else a.removeAttribute('aria-current'); });
      $$('#' + id + ' textarea[data-grow]').forEach(grow);
      tabs.action = location.pathname + '#' + id; // a save comes back to the same section
    };
    $('.subnav', tabs).addEventListener('click', function (e) {
      var a = e.target.closest('a'); if (!a || e.ctrlKey || e.metaKey) return;
      e.preventDefault(); history.replaceState(null, '', a.hash); showTab(a.hash.slice(1)); window.scrollTo(0, 0);
    });
    window.addEventListener('hashchange', function () { showTab(location.hash.slice(1)); });
    showTab($('.subnav [data-bad]', tabs) ? '' : location.hash.slice(1));
    window.addEventListener('load', function () { setTimeout(function () { window.scrollTo(0, 0); }, 0); });
  }

  // Recommended length counters and the search result preview
  var meter = function (i) {
    var range = i.getAttribute('data-ideal').split(',').map(Number), m = i.parentNode.querySelector('.meter');
    if (!m) { m = document.createElement('span'); m.className = 'meter'; i.parentNode.insertBefore(m, i); }
    var n = i.value.trim().length; m.textContent = n + ' characters'; m.classList.toggle('is-off', n < range[0] || n > range[1]);
  };
  $$('[data-ideal]').forEach(meter);
  var serp = function () {
    var box = $('[data-serp]'); if (!box) return;
    $('[data-serp-title]', box).textContent = ($('#f-meta_title').value || 'Page title') + ' | APARK IT Solutions';
    $('[data-serp-desc]', box).textContent = $('#f-meta_description').value || 'The description appears here.';
  };
  serp();

  // Entry list: text and status filters
  var state = '';
  var filterList = function () {
    var q = ($('[data-filter]') || { value: '' }).value.toLowerCase(), shown = 0;
    $$('[data-list-entries] > li').forEach(function (li) {
      var ok = li.textContent.toLowerCase().indexOf(q) >= 0 && (!state || li.getAttribute('data-status') === state);
      li.hidden = !ok; if (ok) shown++;
    });
    var none = $('[data-none]'); if (none) none.hidden = shown > 0;
  };

  // Entry list: drag by the handle (mouse or touch) or arrow keys
  var list = $('[data-sort]');
  if (list) {
    var drag = null, startOrder = '';
    var order = function () { return $$(':scope > li', list).map(function (li) { return +li.getAttribute('data-id'); }); };
    var save = function () {
      if (order().join() === startOrder) return;
      post(list.getAttribute('data-sort'), { ids: order() }).then(function () { toast('Order saved.'); })
        .catch(function () { toast('The order could not be saved. Reload the page and try again.'); });
    };
    list.addEventListener('pointerdown', function (e) {
      var g = e.target.closest('[data-grip]'); if (!g || e.button) return;
      e.preventDefault(); g.focus(); startOrder = order().join(); drag = g.closest('li'); drag.classList.add('is-dragging'); g.setPointerCapture(e.pointerId);
    });
    list.addEventListener('pointermove', function (e) {
      if (!drag) return;
      var prev = drag.previousElementSibling, nxt = drag.nextElementSibling, mid = function (el) { var r = el.getBoundingClientRect(); return r.top + r.height / 2; };
      while (prev && prev.hidden) prev = prev.previousElementSibling;
      while (nxt && nxt.hidden) nxt = nxt.nextElementSibling;
      if (prev && e.clientY < mid(prev)) list.insertBefore(drag, prev);
      else if (nxt && e.clientY > mid(nxt)) list.insertBefore(drag, nxt.nextElementSibling);
      if (e.clientY < 110) window.scrollBy(0, -12); else if (e.clientY > window.innerHeight - 50) window.scrollBy(0, 12);
    });
    var drop = function () { if (drag) { drag.classList.remove('is-dragging'); drag = null; save(); } };
    list.addEventListener('pointerup', drop); list.addEventListener('pointercancel', drop);
    var keyTimer;
    list.addEventListener('keydown', function (e) {
      var g = e.target.closest('[data-grip]'); if (!g || (e.key !== 'ArrowUp' && e.key !== 'ArrowDown')) return;
      e.preventDefault(); if (!keyTimer) startOrder = order().join();
      var li = g.closest('li'), o = e.key === 'ArrowUp' ? li.previousElementSibling : li.nextElementSibling;
      if (o) list.insertBefore(li, e.key === 'ArrowUp' ? o : o.nextElementSibling);
      g.focus(); clearTimeout(keyTimer); keyTimer = setTimeout(function () { keyTimer = null; save(); }, 700);
    });
  }

  // Markdown editor
  var mdDo = function (box, kind) {
    var t = $('textarea', box), a = t.selectionStart, b = t.selectionEnd, s = t.value.slice(a, b), out;
    if (kind === 'b') out = '**' + (s || 'bold text') + '**';
    else if (kind === 'a') out = '[' + (s || 'link text') + '](https://)';
    else if (kind === 'h') out = '## ' + (s || 'Heading');
    else out = (s || 'List item').split('\n').map(function (l) { return '- ' + l; }).join('\n');
    if ((kind === 'h' || kind === 'l') && a > 0 && t.value[a - 1] !== '\n') out = '\n\n' + out;
    t.focus(); t.setRangeText(out, a, b, 'select'); markDirty();
  };

  document.addEventListener('click', function (e) {
    // Close open pop-up menus when clicking elsewhere
    $$('details.more[open], details.user[open]').forEach(function (d) { if (!d.contains(e.target)) d.open = false; });
    if (e.target.closest('[data-menu-close]')) { menu(false); return; }
    var b = e.target.closest('button'); if (!b) return;
    var row = b.closest('[data-row]');
    if (b.hasAttribute('data-add')) {
      var set = b.closest('[data-rows]'), tmp = document.createElement('div');
      tmp.innerHTML = $('template', set).innerHTML.replace(/__i__/g, next++);
      var added = tmp.firstElementChild; $('[data-list]', set).appendChild(added);
      $('input:not([type=hidden]), textarea, select', added).focus(); markDirty();
    } else if (b.hasAttribute('data-remove')) { row.remove(); markDirty(); }
    else if (b.hasAttribute('data-up') && row.previousElementSibling) { row.parentNode.insertBefore(row, row.previousElementSibling); b.focus(); markDirty(); }
    else if (b.hasAttribute('data-down') && row.nextElementSibling) { row.parentNode.insertBefore(row.nextElementSibling, row); b.focus(); markDirty(); }
    else if (b.hasAttribute('data-state')) {
      state = b.getAttribute('data-state');
      $$('[data-state]').forEach(function (x) { x.setAttribute('aria-pressed', x === b); }); filterList();
    } else if (b.hasAttribute('data-reveal')) {
      var i = document.getElementById(b.getAttribute('data-reveal')), show = i.type === 'password';
      i.type = show ? 'text' : 'password'; b.setAttribute('aria-pressed', show);
    } else if (b.hasAttribute('data-reset')) {
      var f = $('[data-default]', b.parentNode); f.value = f.getAttribute('data-default'); b.hidden = true; markDirty(); if (f.tagName === 'TEXTAREA') grow(f);
    } else if (b.hasAttribute('data-md-do')) mdDo(b.closest('[data-md]'), b.getAttribute('data-md-do'));
    else if (b.hasAttribute('data-md-preview')) {
      var md = b.closest('[data-md]'), ta = $('textarea', md), pane = $('.md-out', md), on = pane.hidden;
      b.setAttribute('aria-pressed', on); b.textContent = on ? 'Edit' : 'Preview'; pane.hidden = !on; ta.hidden = on;
      if (on) { pane.textContent = 'Loading…'; post(md.getAttribute('data-md'), { body: ta.value }).then(function (d) { pane.innerHTML = d.html; }).catch(function () { pane.textContent = 'The preview could not be loaded.'; }); }
    }
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      if (document.body.classList.contains('menu-open')) menu(false);
      $$('details.more[open], details.user[open]').forEach(function (d) { d.open = false; $('summary', d).focus(); });
    }
    if ((e.ctrlKey || e.metaKey) && e.key === 's') { var f = $('form[data-dirty]'); if (f) { e.preventDefault(); f.requestSubmit(); } }
  });

  document.addEventListener('input', function (e) {
    var t = e.target;
    if (t.matches('[data-filter]')) return filterList();
    if (t.matches('[data-refs-filter]')) { $$('.check', t.closest('[data-refs]')).forEach(function (l) { l.hidden = l.textContent.toLowerCase().indexOf(t.value.toLowerCase()) < 0; }); return; }
    if (t.matches('[data-texts-filter]')) { $$('[data-text]').forEach(function (f) { f.hidden = (f.textContent + $('[data-default]', f).value).toLowerCase().indexOf(t.value.toLowerCase()) < 0; }); return; }
    if (t.matches('[data-grow]')) grow(t);
    if (t.matches('[data-ideal]')) { meter(t); serp(); }
    if (t.matches('[data-default]')) $('[data-reset]', t.parentNode).hidden = t.value === t.getAttribute('data-default');
    if (t.closest('[data-refs]')) { var r = t.closest('[data-refs]'); $('[data-count]', r).textContent = $$('input:checked', r).length + ' selected'; }
    if (t.closest('[data-dirty]')) markDirty();
  });

  // Image picker: show the chosen file before saving
  $$('[data-drop]').forEach(function (d) {
    var input = $('input', d), img = $('img', d);
    input.addEventListener('change', function () {
      if (!input.files[0]) return;
      var r = new FileReader(); r.onload = function () { img.src = r.result; img.alt = 'Selected image'; img.hidden = false; }; r.readAsDataURL(input.files[0]);
    });
    ['dragenter', 'dragover'].forEach(function (n) { d.addEventListener(n, function () { d.classList.add('is-over'); }); });
    ['dragleave', 'drop'].forEach(function (n) { d.addEventListener(n, function () { d.classList.remove('is-over'); }); });
  });

  document.addEventListener('submit', function (e) {
    var q = e.target.getAttribute('data-confirm');
    if (q && !e.target.confirmed) {
      e.preventDefault();
      var btn = $('button:not([type=button])', e.target);
      ask(q, (btn.textContent.trim() || btn.getAttribute('aria-label')).split(' ')[0], function () { e.target.confirmed = true; e.target.requestSubmit(); });
      return;
    }
    dirty = false;
    $$('button:not([type=button])', e.target).forEach(function (b) { setTimeout(function () { b.disabled = true; }, 0); });
  });
  window.addEventListener('pageshow', function () { $$('button:disabled').forEach(function (b) { b.disabled = false; }); });
  window.addEventListener('beforeunload', function (e) { if (dirty) e.preventDefault(); });
})();
