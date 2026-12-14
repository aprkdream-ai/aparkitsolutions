/* Google Analytics 4 loader. Kept out of inline HTML so the CSP can stay strict;
   with data-consent set, nothing from Google is requested or stored until the visitor accepts;
   gtag.js is fetched on first interaction (or 5 s after load) so it never delays rendering. */
(function () {
  'use strict';
  var me = document.currentScript, ga = me && me.getAttribute('data-ga4'), ads = me && me.getAttribute('data-ads');
  var id = ga || ads, policy = me && me.getAttribute('data-consent'), KEY = 'apark-consent';
  if (!id) return;

  var read = function () { try { return localStorage.getItem(KEY); } catch (e) { return null; } };
  var save = function (v) { try { localStorage.setItem(KEY, v); } catch (e) { /* storage blocked: ask again next time */ } };

  var start = function () {
    if (window.gtag) return;
    window.dataLayer = window.dataLayer || [];
    window.gtag = function () { window.dataLayer.push(arguments); };
    window.gtag('js', new Date());
    if (ga) window.gtag('config', ga);
    if (ads) {
      window.gtag('config', ads);
      var lead = me.getAttribute('data-ads-lead');
      if (lead) window.adsLead = ads + '/' + lead;
    }
    var load = function () {
      var s = document.createElement('script');
      s.async = true;
      s.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(id);
      document.head.appendChild(s);
    };
    // Load on the first interaction, or 5 s after page load, so gtag.js never competes with rendering.
    var done = false, events = ['scroll', 'pointerdown', 'keydown', 'touchstart', 'mousemove'];
    var go = function () {
      if (done) return; done = true;
      events.forEach(function (e) { window.removeEventListener(e, go, { passive: true }); });
      load();
    };
    events.forEach(function (e) { window.addEventListener(e, go, { passive: true, once: true }); });
    var timer = function () { setTimeout(go, 5000); };
    if (document.readyState === 'complete') timer(); else window.addEventListener('load', timer);
  };

  var ask = function () {
    if (document.querySelector('.consent')) return;
    var box = document.createElement('section'), p = document.createElement('p'), a = document.createElement('a'), row = document.createElement('div');
    box.className = 'consent'; box.setAttribute('aria-label', 'Cookie notice');
    var labels = (me.getAttribute('data-consent-labels') || 'Accept|Decline|Cookie Policy').split('|');
    p.textContent = (me.getAttribute('data-consent-text') || '') + ' ';
    a.href = policy; a.textContent = labels[2]; p.appendChild(a);
    row.className = 'btn-row';
    [[labels[0], 'granted'], [labels[1], 'denied']].forEach(function (c) {
      var b = document.createElement('button');
      b.type = 'button'; b.className = 'btn btn--sm btn--outline'; b.textContent = c[0];
      b.addEventListener('click', function () {
        var before = read();
        save(c[1]); box.remove();
        if (c[1] === 'granted') { start(); if (window.aparkSource) window.aparkSource(); }
        else if (before === 'granted' || window.gtag) {
          // Withdrawn: remove Google's cookies and reload without the tag.
          document.cookie.split(';').forEach(function (k) {
            var n = k.split('=')[0].trim();
            if (/^(_ga|_gcl)/.test(n)) ['', '; domain=' + location.hostname, '; domain=.' + location.hostname].forEach(function (d) {
              document.cookie = n + '=; Max-Age=0; path=/' + d;
            });
          });
          location.reload();
        }
      });
      row.appendChild(b);
    });
    box.appendChild(p); box.appendChild(row); document.body.appendChild(box);
  };

  document.addEventListener('click', function (e) { if (e.target.closest && e.target.closest('[data-consent-open]')) ask(); });
  if (!policy || read() === 'granted') start(); else if (read() !== 'denied') ask();
})();
