/* ============================================================
   Salon Loop LP  -  スクロール演出 + CTAリンク差し込み
   jQuery非依存。フッターで読み込まれます。
   CTAのURLは PHP から window.SALON_LOOP_CONFIG に渡されます。
   ============================================================ */
(function () {
  'use strict';

  var root = document.querySelector('.salon-loop');
  if (!root) { return; }

  /* --- スクロールで .reveal をフェードイン --- */
  var targets = root.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); }
      });
    }, { threshold: 0.12 });
    targets.forEach(function (el, i) {
      el.style.transitionDelay = (i % 3 * 80) + 'ms';
      io.observe(el);
    });
  } else {
    targets.forEach(function (el) { el.classList.add('in'); });
  }

  /* --- CTAリンク先を一括設定 --- */
  var cfg = window.SALON_LOOP_CONFIG || {};
  var url = cfg.contactUrl;
  if (url && url !== '#') {
    root.querySelectorAll('[data-cta]').forEach(function (a) {
      a.setAttribute('href', url);
    });
  }
})();
