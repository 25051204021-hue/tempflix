<?php
// D. Hapus Episode
    if (isset($_POST['hapus_episode'])) {
        $epId = (int)($_POST['episode_id'] ?? 0);
        $delEp = $pdo->prepare("DELETE FROM episodes WHERE id = :id");
        $delEp->execute(['id' => $epId]);
        $sukses = true;
        $pesan = "Episode berhasil dihapus.";
    }
