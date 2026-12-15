(function () {
  'use strict';

  function init() {
    var body = document.body;
    var toggle = document.querySelector('.fleetng-nav-collapse');
    var mobile = document.querySelector('.fleetng-mobile-toggle');
    var desktop = window.matchMedia('(min-width: 1200px)');
    function sync() {
      var collapsed = false;
      try { collapsed = localStorage.getItem('fleetng-nav-collapsed') === 'true'; } catch (error) {}
      body.classList.toggle('fleetng-nav-collapsed', desktop.matches && collapsed);
      body.classList.remove('menu-open');
      if (toggle) toggle.setAttribute('aria-expanded', String(!(desktop.matches && collapsed)));
      if (mobile) mobile.setAttribute('aria-expanded', 'false');
    }
    sync();
    if (desktop.addEventListener) desktop.addEventListener('change', sync);
    else desktop.addListener(sync);
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
  else init();
}());
