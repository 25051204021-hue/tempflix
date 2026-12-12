<?php
// C. Tambah atau Edit Episode pada Series
    if (isset($_POST['simpan_episode'])) {
        $editEpId      = (int)($_POST['episode_id'] ?? 0);
        $seriesId      = (int)($_POST['series_content_id'] ?? 0);
        $seasonNumber  = max(1, (int)($_POST['season_number'] ?? 1));
        $episodeNumber = max(1, (int)($_POST['episode_number'] ?? 1));
        $epTitle       = trim($_POST['episode_title'] ?? '');
        $epDuration    = max(1, (int)($_POST['episode_duration'] ?? 1));
        $epVideoUrl    = trim($_POST['episode_video_url'] ?? '');
        $epVideoUrl360p  = trim($_POST['episode_video_url_360p'] ?? '');
        $epVideoUrl720p  = trim($_POST['episode_video_url_720p'] ?? '');
        $epVideoUrl1080p = trim($_POST['episode_video_url_1080p'] ?? '');

        $uploadErr = "";
        foreach ([$epVideoUrl, $epVideoUrl360p, $epVideoUrl720p, $epVideoUrl1080p] as $sourcePath) {
            if ($sourcePath !== '' && !validPathVideoLokal($sourcePath)) {
                $uploadErr = "Sumber episode harus berupa file lokal di folder Videos/.";
                break;
            }
        }
        $uploadedPath = $uploadErr === ''
            ? uploadVideoLokal($_FILES['episode_video_file'] ?? [], $uploadErr)
            : null;
        if ($uploadedPath !== null) {
            $epVideoUrl = $uploadedPath;
        }

        $cekSeries = $pdo->prepare("SELECT id, title FROM contents WHERE id = :id AND content_type = 'series' LIMIT 1");
        $cekSeries->execute(['id' => $seriesId]);
        $seriesRow = $cekSeries->fetch();

        if ($uploadErr !== "") {
            $pesan = $uploadErr;
        } elseif (!$seriesRow) {
            $pesan = "Pilih judul series yang valid.";
        } elseif ($epTitle === '' || $epVideoUrl === '') {
            $pesan = "Judul episode dan sumber video episode wajib diisi.";
        } else {
            try {
                if ($editEpId > 0) {
                    // Nomor season dan episode harus unik di dalam series yang sama.
                    $cekDuplikat = $pdo->prepare("
                        SELECT id FROM episodes
                        WHERE content_id = :cid AND season_number = :season AND episode_number = :ep AND id != :eid
                        LIMIT 1
                    ");
                    $cekDuplikat->execute([
                        'cid'    => $seriesId,
                        'season' => $seasonNumber,
                        'ep'     => $episodeNumber,
                        'eid'    => $editEpId
                    ]);

                    if ($cekDuplikat->fetch()) {
                        $pesan = "Season {$seasonNumber} Episode {$episodeNumber} sudah digunakan oleh episode lain pada series \"{$seriesRow['title']}\".";
                    } else {
                        $updEp = $pdo->prepare("
                            UPDATE episodes
                            SET content_id = :cid,
                                season_number = :season,
                                episode_number = :ep,
                                title = :title,
                                duration_minutes = :dur,
                                video_url = :video,
                                video_url_360p = :video_360p,
                                video_url_720p = :video_720p,
                                video_url_1080p = :video_1080p
                            WHERE id = :eid
                        ");
                        $updEp->execute([
                            'cid'    => $seriesId,
                            'season' => $seasonNumber,
                            'ep'     => $episodeNumber,
                            'title'  => $epTitle,
                            'dur'    => $epDuration,
                            'video'  => $epVideoUrl,
                            'video_360p' => $epVideoUrl360p !== '' ? $epVideoUrl360p : null,
                            'video_720p' => $epVideoUrl720p !== '' ? $epVideoUrl720p : null,
                            'video_1080p' => $epVideoUrl1080p !== '' ? $epVideoUrl1080p : null,
                            'eid'    => $editEpId
                        ]);

                        $sukses = true;
                        $pesan = 'Episode #' . $editEpId . ' (S' . $seasonNumber . ':E' . $episodeNumber . ' - "' . $epTitle . '") berhasil diperbarui.';
                    }
                } else {
                    $cekDuplikat = $pdo->prepare("
                        SELECT id FROM episodes
                        WHERE content_id = :cid AND season_number = :season AND episode_number = :ep
                        LIMIT 1
                    ");
                    $cekDuplikat->execute([
                        'cid'    => $seriesId,
                        'season' => $seasonNumber,
                        'ep'     => $episodeNumber
                    ]);

                    if ($cekDuplikat->fetch()) {
                        $pesan = "Season {$seasonNumber} Episode {$episodeNumber} sudah ada pada series \"{$seriesRow['title']}\".";
                    } else {
                        $insEp = $pdo->prepare("
                            INSERT INTO episodes (
                                content_id, season_number, episode_number, title, duration_minutes, video_url,
                                video_url_360p, video_url_720p, video_url_1080p
                            ) VALUES (
                                :cid, :season, :ep, :title, :dur, :video, :video_360p, :video_720p, :video_1080p
                            )
                        ");
                        $insEp->execute([
                            'cid'    => $seriesId,
                            'season' => $seasonNumber,
                            'ep'     => $episodeNumber,
                            'title'  => $epTitle,
                            'dur'    => $epDuration,
                            'video'  => $epVideoUrl,
                            'video_360p' => $epVideoUrl360p !== '' ? $epVideoUrl360p : null,
                            'video_720p' => $epVideoUrl720p !== '' ? $epVideoUrl720p : null,
                            'video_1080p' => $epVideoUrl1080p !== '' ? $epVideoUrl1080p : null
                        ]);

                        $sukses = true;
                        $pesan = 'Episode S' . $seasonNumber . ':E' . $episodeNumber . ' ("' . $epTitle . '") berhasil ditambahkan ke "' . $seriesRow['title'] . '".';
                    }
                }
            } catch (PDOException $e) {
                error_log('TEMPFLIX failed to save episode: ' . $e->getMessage());
                $pesan = "Episode gagal disimpan. Periksa log server atau hubungi administrator.";
            }
        }
    }

    