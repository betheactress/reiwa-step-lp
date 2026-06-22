/* =============================================================
   令和のステップ採用 LP  -  reiwa-step.js
   ・jQuery 非依存（Vanilla JS）
   ・すべての処理を .reiwa-step-lp 配下に限定（他テーマと非干渉）
   ・外部リンク / 動画URL は下の REIWA_STEP_CONFIG に集約
   ----------------------------------------------------------------
   ▼ WordPress 化のときの注意
   　静的版ではこの CONFIG を使ってリンク・動画を流し込みます。
   　WordPress 版では page-reiwa-step.php 側で PHP（ACF等）が
   　値を出力するため、window.REIWA_STEP_CONFIG が既に定義されて
   　いればそちらを優先し、ここでは上書きしません。
   ============================================================= */
(function () {
  'use strict';

  /* ===========================================================
     設定値（ここだけ変更すれば全CTA・動画に反映されます）
     WordPress 版では page-reiwa-step.php が window.REIWA_STEP_CONFIG
     を先に出力するので、その場合は下記デフォルトは使われません。
     =========================================================== */
  var CONFIG = window.REIWA_STEP_CONFIG || {
    // 問い合わせ / 無料相談フォームのURL
    contactUrl: '#contact',
    // 公式LINEのURL
    lineUrl: '#',
    // 最終CTA（無料相談を申し込む）の遷移先：フォーム or LINE
    primaryCtaUrl: '#',
    // YouTube 動画（埋め込み用URL: https://www.youtube.com/embed/◯◯◯）
    youtube1: '', // 代表者インタビュー動画
    youtube2: ''  // スタッフ1日密着動画
  };

  function init(root) {
    if (!root) return;

    /* ---- リンクの流し込み ---- */
    setHref(root, '[data-rs-link="contact"]', CONFIG.contactUrl);
    setHref(root, '[data-rs-link="line"]', CONFIG.lineUrl);
    setHref(root, '[data-rs-link="primary"]', CONFIG.primaryCtaUrl || CONFIG.contactUrl);

    /* ---- YouTube 埋め込み（URLがある場合のみ iframe を生成）---- */
    embedYouTube(root.querySelector('[data-rs-video="1"]'), CONFIG.youtube1, '代表者インタビュー動画');
    embedYouTube(root.querySelector('[data-rs-video="2"]'), CONFIG.youtube2, 'スタッフ1日密着動画');

    /* ---- モバイルナビ ---- */
    var ham = root.querySelector('.reiwa-step-hamburger');
    var nav = root.querySelector('.reiwa-step-nav');
    if (ham && nav) {
      ham.addEventListener('click', function () {
        var open = nav.classList.toggle('is-open');
        ham.classList.toggle('is-open', open);
        ham.setAttribute('aria-expanded', String(open));
      });
      nav.querySelectorAll('a').forEach(function (a) {
        a.addEventListener('click', function () {
          nav.classList.remove('is-open');
          ham.classList.remove('is-open');
          ham.setAttribute('aria-expanded', 'false');
        });
      });
    }

    /* ---- FAQ アコーディオン ---- */
    var faqItems = root.querySelectorAll('.reiwa-step-faq-item');
    faqItems.forEach(function (item) {
      var q = item.querySelector('.reiwa-step-faq-q');
      var a = item.querySelector('.reiwa-step-faq-a');
      if (!q || !a) return;
      q.addEventListener('click', function () {
        var isOpen = item.classList.contains('is-open');
        faqItems.forEach(function (o) {
          o.classList.remove('is-open');
          var oa = o.querySelector('.reiwa-step-faq-a');
          if (oa) oa.style.maxHeight = null;
        });
        if (!isOpen) {
          item.classList.add('is-open');
          a.style.maxHeight = a.scrollHeight + 'px';
        }
      });
    });

    /* ---- スクロールでフェードイン + 棒グラフ伸長 ---- */
    var reveals = root.querySelectorAll('.reiwa-step-reveal');
    if ('IntersectionObserver' in window) {
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (e) {
          if (e.isIntersecting) {
            e.target.classList.add('is-visible');
            e.target.querySelectorAll('.reiwa-step-bar-fill').forEach(function (b) {
              b.style.width = (b.getAttribute('data-w') || 100) + '%';
            });
            io.unobserve(e.target);
          }
        });
      }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
      reveals.forEach(function (el) { io.observe(el); });
    } else {
      reveals.forEach(function (el) {
        el.classList.add('is-visible');
        el.querySelectorAll('.reiwa-step-bar-fill').forEach(function (b) {
          b.style.width = (b.getAttribute('data-w') || 100) + '%';
        });
      });
    }

    /* ---- フッターの年号 ---- */
    var year = root.querySelector('[data-rs-year]');
    if (year) year.textContent = new Date().getFullYear();
  }

  /* ---- ヘルパー ---- */
  function setHref(root, selector, url) {
    if (!url) return;
    root.querySelectorAll(selector).forEach(function (el) {
      el.setAttribute('href', url);
      if (url.indexOf('http') === 0) {
        el.setAttribute('target', '_blank');
        el.setAttribute('rel', 'noopener');
      }
    });
  }

  function embedYouTube(frameEl, url, title) {
    if (!frameEl || !url) return; // URL未設定ならプレースホルダーのまま
    var iframe = document.createElement('iframe');
    iframe.src = url;
    iframe.title = title;
    iframe.loading = 'lazy';
    iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture';
    iframe.setAttribute('allowfullscreen', '');
    frameEl.innerHTML = '';
    frameEl.appendChild(iframe);
  }

  /* ---- 起動 ---- */
  function boot() {
    document.querySelectorAll('.reiwa-step-lp').forEach(init);
  }
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }
})();
