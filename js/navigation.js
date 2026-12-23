(function () {
  'use strict';

  var sidebar = document.getElementById('navhub-sidebar');
  var backdrop = document.querySelector('[data-sidebar-close]');
  var mobileQuery = window.matchMedia('(max-width: 1023px)');

  function closeMobileSidebar() {
    if (!sidebar) return;
    sidebar.classList.remove('mobile-open');
    if (backdrop) backdrop.classList.remove('is-visible');
    document.body.style.overflow = '';
  }

  function toggleMobileSidebar() {
    if (!sidebar) return;
    var opening = !sidebar.classList.contains('mobile-open');
    if (window.innerWidth >= 1024) {
      sidebar.classList.toggle('collapsed');
      return;
    }
    sidebar.classList.toggle('mobile-open', opening);
    if (backdrop) backdrop.classList.toggle('is-visible', opening);
    document.body.style.overflow = opening ? 'hidden' : '';
  }

  document.querySelectorAll('[data-toggle="mobile-menu"]').forEach(function (button) {
    button.addEventListener('click', function (event) {
      event.preventDefault();
      if (sidebar && sidebar.classList.contains('mobile-open')) closeMobileSidebar();
      else toggleMobileSidebar();
    });
  });

  document.querySelectorAll('[data-toggle="sidebar"]').forEach(function (button) {
    button.addEventListener('click', function (event) {
      event.preventDefault();
      if (sidebar) sidebar.classList.toggle('collapsed');
    });
  });

  if (backdrop) backdrop.addEventListener('click', closeMobileSidebar);

  document.querySelectorAll('[data-submenu-toggle]').forEach(function (button) {
    button.addEventListener('click', function () {
      var submenu = button.nextElementSibling;
      var expanded = button.getAttribute('aria-expanded') === 'true';
      button.setAttribute('aria-expanded', expanded ? 'false' : 'true');
      if (submenu) submenu.classList.toggle('hidden', expanded);
      var chevron = button.querySelector('.submenu-chevron');
      if (chevron) chevron.classList.toggle('rotate-180', !expanded);
    });
  });

  document.querySelectorAll('a.smooth').forEach(function (link) {
    link.addEventListener('click', function (event) {
      var href = link.getAttribute('href') || '';
      var hash = href.indexOf('#') >= 0 ? href.slice(href.indexOf('#')) : '';
      if (!hash || (href.charAt(0) !== '#' && link.origin !== window.location.origin)) return;
      var target = document.getElementById(hash.slice(1));
      if (!target) return;
      event.preventDefault();
      target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      if (window.history && window.history.replaceState) window.history.replaceState(null, '', hash);
      document.querySelectorAll('.sidebar-link[aria-current]').forEach(function (item) {
        item.removeAttribute('aria-current');
      });
      link.setAttribute('aria-current', 'location');
      closeMobileSidebar();
    });
  });

  document.querySelectorAll('[rel="go-top"]').forEach(function (link) {
    link.addEventListener('click', function (event) {
      event.preventDefault();
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  });

  document.querySelectorAll('[data-dismiss-bulletin]').forEach(function (button) {
    button.addEventListener('click', function () {
      var bulletin = document.getElementById('bulletin_box');
      if (bulletin) bulletin.remove();
    });
  });

  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') closeMobileSidebar();
  });

  function handleBreakpoint(event) {
    if (!event.matches) closeMobileSidebar();
  }
  if (mobileQuery.addEventListener) mobileQuery.addEventListener('change', handleBreakpoint);
})();
