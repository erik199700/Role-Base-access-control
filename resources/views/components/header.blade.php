 <div class="header-brand-area">
      <button class="icon-button mobile-menu-button" id="sidebarToggle" type="button"
        aria-label="Buka navigasi" aria-controls="appSidebar" aria-expanded="false">
        <i class="bi bi-list" aria-hidden="true"></i>
      </button>
      <a class="brand" href="{{ route($rolePrefix . '.dashboard') }}" aria-label="E-Absensi, beranda">{{ config('app.name') }}</a>
    </div>

    <div class="header-actions">
      <div class="profile-menu" id="profileMenu">
        <button class="profile-avatar" id="profileToggle" type="button"
          aria-label="Buka menu profil" aria-haspopup="true"
          aria-controls="profileDropdown" aria-expanded="false">E</button>

        <div class="profile-dropdown" id="profileDropdown" hidden>
          <div class="profile-identity">
            <i class="bi bi-person-circle" aria-hidden="true"></i>
            <span>{{ auth()->user()->name }}</span>
          </div>

          <div class="theme-switcher" role="group" aria-label="Pilih tema">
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

          @can('editProfile', auth()->user())
            <a class="profile-action text-decoration-none" href="{{ route($rolePrefix . '.edit.profile') }}"
              @if (request()->routeIs($rolePrefix . '.edit.profile')) aria-current="page" @endif>
              <i class="bi bi-gear" aria-hidden="true"></i>
              Pengaturan akun
            </a>
          @endcan

          <button class="profile-action" id="logoutOpen" type="button">
            <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
            Keluar
          </button>
        </div>
      </div>
    </div>