<!doctype html>
<html lang="id" data-theme="light" data-bs-theme="light">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="color-scheme" content="light dark">
  <title>@yield('title')</title>

  <!-- Terapkan tema tersimpan sebelum render agar tidak berkedip -->
  <script>
    (function() {
      var root = document.documentElement,
        pref = "light";
      try {
        var saved = localStorage.getItem("admin-panel-theme");
        if (saved === "dark" || saved === "system") pref = saved;
      } catch (e) {}
      var theme = pref === "system" ?
        (matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light") :
        pref;
      root.setAttribute("data-theme", theme);
      root.setAttribute("data-bs-theme", theme);
    })();
  </script>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  @vite(['resources/css/auth.css', 'resources/js/auth.js'])
</head>


<body>
  @include('components.toast-container')

  <!-- Pengalih tema di sudut kanan atas -->
  <header class="auth-topbar">
    <div class="theme-pill" role="group" aria-label="Pilih tema">
      <button type="button" class="theme-button" data-theme-choice="light"
        aria-label="Mode terang" title="Mode terang">
        <i class="bi bi-sun-fill" aria-hidden="true"></i>
      </button>
      <button type="button" class="theme-button" data-theme-choice="dark"
        aria-label="Mode gelap" title="Mode gelap">
        <i class="bi bi-moon-fill" aria-hidden="true"></i>
      </button>
      <button type="button" class="theme-button" data-theme-choice="system"
        aria-label="Ikuti sistem" title="Ikuti sistem">
        <i class="bi bi-display" aria-hidden="true"></i>
      </button>
    </div>
  </header>

  <main class="auth-wrapper">
    @yield('content')
  </main>


</body>

</html>