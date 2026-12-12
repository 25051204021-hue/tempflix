<?php
// Mengarahkan aksi formulir admin ke proses pengelolaan pengguna, konten, dan episode.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifikasiCsrf();
    require __DIR__ . '/admin-user-action.php';
    require __DIR__ . '/admin-content-action.php';
    require __DIR__ . '/admin-episode-save-action.php';
    require __DIR__ . '/admin-episode-delete-action.php';
}
