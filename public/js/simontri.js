/* SIMONTRI — interaksi global (tanpa framework, ringan) */
(function () {
  'use strict';
  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* 1. Scroll reveal: semua .card + .reveal muncul berjenjang */
  function initReveal() {
    var els = document.querySelectorAll('.card, .reveal');
    if (!('IntersectionObserver' in window) || reduceMotion) {
      els.forEach(function (el) { el.classList.add('in'); });
      return;
    }
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); }
      });
    }, { threshold: 0.08, rootMargin: '0px 0px -6% 0px' });
    els.forEach(function (el, i) {
      el.classList.add('reveal');
      el.style.transitionDelay = ((i % 6) * 45) + 'ms';
      io.observe(el);
    });
  }

  /* 2. Angka count-up: <span data-count="123" data-decimals="1"> */
  function countUp(el) {
    var target = parseFloat(el.getAttribute('data-count'));
    if (isNaN(target)) return;
    var decimals = parseInt(el.getAttribute('data-decimals') || '0', 10);
    var dur = 1100, t0 = null;
    if (reduceMotion) { el.textContent = target.toFixed(decimals); return; }
    function tick(t) {
      if (!t0) t0 = t;
      var p = Math.min((t - t0) / dur, 1);
      var eased = 1 - Math.pow(1 - p, 3);
      el.textContent = (target * eased).toFixed(decimals);
      if (p < 1) requestAnimationFrame(tick);
      else el.textContent = target.toFixed(decimals);
    }
    requestAnimationFrame(tick);
  }
  function initCounters() {
    var els = document.querySelectorAll('[data-count]');
    if (!('IntersectionObserver' in window)) { els.forEach(countUp); return; }
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) { countUp(e.target); io.unobserve(e.target); }
      });
    }, { threshold: 0.4 });
    els.forEach(function (el) { io.observe(el); });
  }

  /* 3. Toast: hanya .js-toast (notifikasi flash) yang hilang otomatis.
     Jangan tebak dari isi teks — kartu konten seperti "Rincian Pelanggaran"
     juga diawali emoji ⚠️ dan dulu ikut terhapus. */
  function initToasts() {
    document.querySelectorAll('.js-toast').forEach(function (card) {
      card.classList.add('alert-toast');
      setTimeout(function () {
        card.classList.add('hide');
        setTimeout(function () { card.remove(); }, 450);
      }, 5000);
    });
  }

  /* 4. Jam live: <span data-clock> + sapaan <span data-greeting> */
  function initClock() {
    var clock = document.querySelector('[data-clock]');
    function pad(n) { return (n < 10 ? '0' : '') + n; }
    function render() {
      var d = new Date();
      var time = pad(d.getHours()) + ':' + pad(d.getMinutes()) + ':' + pad(d.getSeconds());
      if (clock) clock.textContent = time;
      document.querySelectorAll('[data-greeting]').forEach(function (g) {
        var h = d.getHours();
        g.textContent = h < 11 ? 'Selamat pagi' : h < 15 ? 'Selamat siang' : h < 19 ? 'Selamat sore' : 'Selamat malam';
      });
    }
    if (clock || document.querySelector('[data-greeting]')) { render(); setInterval(render, 1000); }
  }

  /* 5. Konfirmasi hapus yang lebih jelas: pakai data-confirm */
  function initConfirm() {
    document.querySelectorAll('form').forEach(function (form) {
      if (form.dataset.confirmBound) return;
      form.dataset.confirmBound = '1';
      form.addEventListener('submit', function (ev) {
        var msg = form.getAttribute('onsubmit') ? null : form.dataset.confirm;
        if (msg && !window.confirm(msg)) ev.preventDefault();
      });
    });
  }

  /* 6. Navbar shadow + tombol back-to-top */
  function initChrome() {
    var header = document.querySelector('header');
    var btn = document.getElementById('toTop');
    function onScroll() {
      var y = window.scrollY || 0;
      if (header) header.classList.toggle('scrolled', y > 8);
      if (btn) btn.classList.toggle('show', y > 500);
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
    if (btn) btn.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
    });
  }

  /* 7. Ripple ringan di tombol utama (HP terasa hidup) */
  function initRipple() {
    if (reduceMotion) return;
    document.querySelectorAll('.btn-primary').forEach(function (btn) {
      btn.addEventListener('pointerdown', function () {
        btn.style.transform = 'scale(.98)';
        setTimeout(function () { btn.style.transform = ''; }, 150);
      });
    });
  }

  document.addEventListener('DOMContentLoaded', function () {
    initReveal(); initCounters(); initToasts(); initClock(); initConfirm(); initChrome(); initRipple();
  });
})();
