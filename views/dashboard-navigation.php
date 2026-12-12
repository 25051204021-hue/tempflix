<!-- NAVIGATION BAR -->
  <header class="navbar"><meta charset="utf-8">
    <div class="nav-left">
      <a href="./?nav=dashboard" class="brand-logo">TEMPFLIX</a>
      <ul class="nav-links">
        <li><a href="./?nav=dashboard" class="active">Home</a></li>
        <li><a href="#series-section">Series</a></li>
        <li><a href="#movies-section">Movies</a></li>
        <li><a href="#my-list-section">My List</a></li>
        <?php if ($userRole === 'admin'): ?>
          <li><a href="admin-dashboard" class="admin-link">Panel Admin</a></li>
        <?php endif; ?>
      </ul>
    </div>

    <div class="nav-right">
      <form class="search-box" method="POST" action="./">
        <?= csrfInput() ?>
        <input
          type="text"
          name="q_search"
          placeholder="Cari judul/genre..."
          value="<?= e($searchQuery) ?>"
        >
        <button type="submit">Cari</button>
      </form>

      <div class="profile-menu-wrap" id="profileMenuWrap">
        <button
          type="button"
          class="profile-badge"
          id="profileToggleBtn"
          aria-expanded="false"
          aria-controls="profileDropdown"
        >
          <?php if ($profileAvatar !== ''): ?>
            <img src="<?= e($profileAvatar) ?>" alt="<?= e($activeProfile) ?>" class="profile-avatar">
          <?php else: ?>
            <span class="profile-avatar"><?= e(strtoupper(substr($activeProfile, 0, 1))) ?></span>
          <?php endif; ?>
          <span><?= e($activeProfile) ?></span>
          <span class="profile-caret">▼</span>
        </button>

        <div class="profile-dropdown" id="profileDropdown" role="menu">
          <div class="profile-dropdown-header">
            Login sebagai (<?= e(strtoupper($userRole)) ?>)
            <strong><?= e($activeProfile) ?></strong>
          </div>

          <a href="./?nav=profil" class="profile-dropdown-item" role="menuitem">
            <span>Pengaturan Profil &amp; Akun</span>
          </a>

          <form action="logout.php" method="POST" class="logout-form">
            <?= csrfInput() ?>
            <button type="submit" class="profile-dropdown-item logout-link" role="menuitem">
              <span>Logout</span>
              <span>⎋</span>
            </button>
          </form>
        </div>
      </div>
    </div>
  </header>

  