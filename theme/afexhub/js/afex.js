(function () {
  'use strict';

  var YT = 'https://www.youtube.com/embed/uLk1oB5Q06w?autoplay=1';
  var modal = document.getElementById('afx-video');
  var frame = document.getElementById('afx-video-frame');

  function openVideo() {
    if (!modal || !frame) return;
    frame.src = YT;
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
  }

  function closeVideo() {
    if (!modal || !frame) return;
    modal.style.display = 'none';
    frame.src = '';
    document.body.style.overflow = '';
  }

  document.querySelectorAll('[data-open-video]').forEach(function (b) { b.addEventListener('click', openVideo); });
  document.querySelectorAll('[data-close-video]').forEach(function (b) { b.addEventListener('click', closeVideo); });

  if (modal) {
    modal.addEventListener('click', function (e) { if (e.target === modal) closeVideo(); });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && modal.style.display === 'flex') closeVideo();
    });
  }

  // Mobile nav toggle
  var burger = document.querySelector('[data-burger]');
  var mobile = document.getElementById('afx-mobile');
  if (burger && mobile) {
    burger.addEventListener('click', function () {
      var open = mobile.classList.toggle('open');
      burger.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    mobile.querySelectorAll('a').forEach(function (a) {
      a.addEventListener('click', function () {
        mobile.classList.remove('open');
        burger.setAttribute('aria-expanded', 'false');
      });
    });
  }
})();
