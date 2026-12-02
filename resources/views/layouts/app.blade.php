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

  <!-- Bootstrap 5 (grid dan utilitas; JS tidak dipakai) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  @vite(['resources/css/style.css', 'resources/js/style.js'])
</head>

<body>

  @php
    $currentUser = auth()->user();
    $rolePrefix = match (true) {
        $currentUser->hasRole('admin') => 'admin',
        $currentUser->hasRole('dosen') => 'dosen',
        $currentUser->hasRole('mahasiswa') => 'mahasiswa',
        default => 'admin',
    };
  @endphp

    @include('components.toast-container')

    <!-- KONTEN LAYOUT ANDA -->

  <a class="skip-link" href="#mainContent">Lewati ke konten utama</a>

  <header class="app-header">
   @include('components.header')
  </header>

  <button class="sidebar-backdrop" id="sidebarBackdrop" type="button"
    aria-label="Tutup navigasi" tabindex="-1"></button>

  <aside class="app-sidebar" id="appSidebar" aria-label="Navigasi utama">
   @include('components.sidebar')
  </aside>

  <main class="app-main" id="mainContent">
    @yield('content')
  </main>

  <dialog class="confirm-dialog" id="logoutDialog"
    aria-labelledby="logoutTitle" aria-describedby="logoutDesc">

    <form class="confirm-body" id="logoutForm" method="post" action="{{ route('logout') }}">
      @csrf
      <div class="confirm-icon" aria-hidden="true"><i class="bi bi-box-arrow-right"></i></div>
      <h2 class="confirm-title" id="logoutTitle">Keluar dari akun?</h2>
      <p class="confirm-text" id="logoutDesc">Anda perlu masuk lagi untuk mengakses E-Absensi.</p>
      <div class="confirm-actions">
        <button class="btn-outline-soft" type="button" data-dialog-close autofocus>Batal</button>
        <button class="btn-solid" type="submit">Keluar</button>
      </div>
    </form>
  </dialog>

  <dialog class="confirm-dialog" id="deleteDialog"
    aria-labelledby="deleteTitle" aria-describedby="deleteDesc deleteMessage">
    <div class="confirm-body">
      <div class="confirm-icon delete-confirm-icon" aria-hidden="true">
        <i class="bi bi-trash3"></i>
      </div>
      <h2 class="confirm-title" id="deleteTitle">Hapus data?</h2>
      <p class="confirm-text delete-confirm-description" id="deleteDesc">
        Anda yakin ingin menghapus <span id="deleteEntity"></span>
        <strong id="deleteTargetName"></strong>?
      </p>
      <p class="confirm-text delete-confirm-message" id="deleteMessage"></p>
      <div class="confirm-actions">
        <button class="btn-outline-soft" type="button" data-delete-cancel autofocus>Batal</button>
        <button class="btn-delete" type="button" data-delete-confirm-submit>Hapus</button>
      </div>
    </div>
  </dialog>

@stack('script')
 
</body>

</html>