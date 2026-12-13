(function () {
  var THEME_KEY = 'urenergy-theme';
  var root = document.documentElement;
  var themeBtn = document.getElementById('themeToggle');

  function storeTheme(value) {
    try { localStorage.setItem(THEME_KEY, value); } catch (e) {}
  }

  function applyTheme(theme) {
    root.setAttribute('data-theme', theme);
    if (themeBtn) themeBtn.setAttribute('aria-pressed', theme === 'dark' ? 'true' : 'false');
  }

  // Tema awal sudah di-set oleh script kecil di <head>; di sini tinggal sinkronkan tombol.
  applyTheme(root.getAttribute('data-theme') || 'light');

  if (themeBtn) {
    themeBtn.addEventListener('click', function () {
      var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
      applyTheme(next);
      storeTheme(next);
    });
  }

  document.querySelectorAll('.nav-toggle').forEach(function (toggle) {
    var menu = document.getElementById(toggle.getAttribute('aria-controls'));
    if (!menu) return;

    toggle.addEventListener('click', function () {
      var isOpen = menu.classList.toggle('open');
      menu.classList.toggle('show', isOpen);
      toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });

    menu.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        menu.classList.remove('open', 'show');
        toggle.setAttribute('aria-expanded', 'false');
      });
    });
  });
})();
