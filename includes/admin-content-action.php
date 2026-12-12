<?php
// B. Tambah atau Edit Video / Konten + Genre
    if (isset($_POST['simpan_konten'])) {
        $editId         = (int)($_POST['content_id'] ?? 0);
        $title          = trim($_POST['title'] ?? '');
        $slugInput      = trim($_POST['slug'] ?? '');
        $synopsis       = trim($_POST['synopsis'] ?? '');
        $contentType    = in_array(($_POST['content_type'] ?? 'movie'), ['movie', 'series'], true)
                          ? $_POST['content_type'] : 'movie';
        $releaseYear    = (int)($_POST['release_year'] ?? date('Y'));
        $durationInput  = trim((string)($_POST['duration_minutes'] ?? ''));
        $durationMin    = $durationInput !== '' && ctype_digit($durationInput)
            ? (int)$durationInput
            : null;
        $ageRatingInput = $_POST['age_rating'] ?? '13+';
        $ageRating      = is_string($ageRatingInput) ? trim($ageRatingInput) : '';
        $uploadErr      = $durationInput !== '' && ($durationMin === null || $durationMin < 1)
            ? "Durasi video tidak valid."
            : '';
        $existingContent = null;
        if ($editId > 0) {
            $existingStmt = $pdo->prepare("
                SELECT poster_url, backdrop_url, video_url, video_url_360p, video_url_720p, video_url_1080p
                FROM contents
                WHERE id = :id
                LIMIT 1
            ");
            $existingStmt->execute(['id' => $editId]);
            $existingContent = $existingStmt->fetch(PDO::FETCH_ASSOC) ?: null;
            if ($existingContent === null) {
                $uploadErr = "Konten yang akan diedit tidak ditemukan.";
            }
        }

        $posterUrl      = $existingContent['poster_url'] ?? '';
        $backdropUrl    = $existingContent['backdrop_url'] ?? '';
        $videoUrl       = $existingContent['video_url'] ?? '';
        $videoUrl360p   = $existingContent['video_url_360p'] ?? '';
        $videoUrl720p   = $existingContent['video_url_720p'] ?? '';
        $videoUrl1080p  = $existingContent['video_url_1080p'] ?? '';
        $isFeatured     = isset($_POST['is_featured']) ? 1 : 0;
        $isTrending     = isset($_POST['is_trending']) ? 1 : 0;
        $isKids         = isset($_POST['is_kids']) ? 1 : 0;
        $selectedGenres = isset($_POST['genres']) && is_array($_POST['genres']) ? $_POST['genres'] : [];

        if ($uploadErr === '' && !in_array($ageRating, ['13+', '18+'], true)) {
            $uploadErr = "Pilih rating usia 13+ atau 18+.";
        }
        if ($uploadErr === '' && $isKids === 1 && $ageRating === '18+') {
            $uploadErr = "Konten anak tidak boleh menggunakan rating 18+. Gunakan rating 13+.";
        }
        if ($uploadErr === '' && ($title === '' || $synopsis === '')) {
            $uploadErr = "Judul dan sinopsis wajib diisi.";
        }

        $uploadedPaths = [];
        $cleanupUploads = static function () use (&$uploadedPaths): void {
            $projectRoot = dirname(__DIR__);
            foreach ($uploadedPaths as $relativePath) {
                $fullPath = $projectRoot . DIRECTORY_SEPARATOR
                    . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);
                if (is_file($fullPath) && !unlink($fullPath)) {
                    error_log('TEMPFLIX could not remove an unused content upload: ' . $relativePath);
                }
            }
        };

        $videoUploads = [
            ['video_file', &$videoUrl],
            ['video_file_360p', &$videoUrl360p],
            ['video_file_720p', &$videoUrl720p],
            ['video_file_1080p', &$videoUrl1080p]
        ];
        foreach ($videoUploads as &$videoUpload) {
            if ($uploadErr !== '') {
                break;
            }
            $uploadedPath = uploadVideoLokal($_FILES[$videoUpload[0]] ?? [], $uploadErr);
            if ($uploadedPath !== null) {
                $videoUpload[1] = $uploadedPath;
                $uploadedPaths[] = $uploadedPath;
            }
        }
        unset($videoUpload);

        if ($uploadErr === '') {
            $uploadedPath = uploadContentImage($_FILES['poster_file'] ?? [], 'posters', $uploadErr);
            if ($uploadedPath !== null) {
                $posterUrl = $uploadedPath;
                $uploadedPaths[] = $uploadedPath;
            }
        }
        if ($uploadErr === '') {
            $uploadedPath = uploadContentImage($_FILES['backdrop_file'] ?? [], 'backdrops', $uploadErr);
            if ($uploadedPath !== null) {
                $backdropUrl = $uploadedPath;
                $uploadedPaths[] = $uploadedPath;
            }
        }

        $mainVideoSelected = ($_FILES['video_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
        if ($uploadErr === '' && $mainVideoSelected && $durationMin === null) {
            $uploadErr = "Durasi video tidak terbaca. Pilih video yang dapat diputar di browser.";
        }
        if ($uploadErr === '' && $contentType === 'movie' && $videoUrl === '') {
            $uploadErr = "Upload file video wajib untuk konten Movie.";
        }

        if ($uploadErr !== '') {
            $cleanupUploads();
            $pesan = $uploadErr;
        } else {
            if ($posterUrl === '') {
                $posterUrl = 'https://images.unsplash.com/photo-1534447677768-be436bb09401?auto=format&fit=crop&w=600&q=80';
            }
            if ($backdropUrl === '') {
                $backdropUrl = $posterUrl;
            }
            $slug = buatSlugKonten($slugInput !== '' ? $slugInput : $title);

            try {
                $pdo->beginTransaction();

                if ($isFeatured === 1) {
                    $pdo->exec("UPDATE contents SET is_featured = 0");
                }

                if ($editId > 0) {
                    $stmt = $pdo->prepare("
                        UPDATE contents
                        SET title = :title,
                            slug = :slug,
                            synopsis = :synopsis,
                            content_type = :content_type,
                            release_year = :release_year,
                            duration_minutes = :duration_minutes,
                            age_rating = :age_rating,
                            poster_url = :poster_url,
                            backdrop_url = :backdrop_url,
                            video_url = :video_url,
                            video_url_360p = :video_url_360p,
                            video_url_720p = :video_url_720p,
                            video_url_1080p = :video_url_1080p,
                            is_featured = :is_featured,
                            is_trending = :is_trending,
                            is_kids = :is_kids
                        WHERE id = :id
                    ");
                    $stmt->execute([
                        'title'            => $title,
                        'slug'             => $slug,
                        'synopsis'         => $synopsis,
                        'content_type'     => $contentType,
                        'release_year'     => $releaseYear,
                        'duration_minutes' => $durationMin,
                        'age_rating'       => $ageRating,
                        'poster_url'       => $posterUrl,
                        'backdrop_url'     => $backdropUrl,
                        'video_url'        => $videoUrl,
                        'video_url_360p'   => $videoUrl360p !== '' ? $videoUrl360p : null,
                        'video_url_720p'   => $videoUrl720p !== '' ? $videoUrl720p : null,
                        'video_url_1080p'  => $videoUrl1080p !== '' ? $videoUrl1080p : null,
                        'is_featured'      => $isFeatured,
                        'is_trending'      => $isTrending,
                        'is_kids'          => $isKids,
                        'id'               => $editId
                    ]);
                    simpanGenreKonten($pdo, $editId, $selectedGenres);
                    $pdo->commit();

                    $sukses = true;
                    $pesan = 'Konten, video, dan genre "' . $title . '" berhasil diperbarui.';
                } else {
                    $stmt = $pdo->prepare("
                        INSERT INTO contents (
                            title, slug, synopsis, content_type, release_year, duration_minutes,
                            age_rating, poster_url, backdrop_url, video_url,
                            video_url_360p, video_url_720p, video_url_1080p, is_featured, is_trending, is_kids
                        ) VALUES (
                            :title, :slug, :synopsis, :content_type, :release_year, :duration_minutes,
                            :age_rating, :poster_url, :backdrop_url, :video_url,
                            :video_url_360p, :video_url_720p, :video_url_1080p, :is_featured, :is_trending, :is_kids
                        )
                    ");
                    $stmt->execute([
                        'title'            => $title,
                        'slug'             => $slug,
                        'synopsis'         => $synopsis,
                        'content_type'     => $contentType,
                        'release_year'     => $releaseYear,
                        'duration_minutes' => $durationMin,
                        'age_rating'       => $ageRating,
                        'poster_url'       => $posterUrl,
                        'backdrop_url'     => $backdropUrl,
                        'video_url'        => $videoUrl,
                        'video_url_360p'   => $videoUrl360p !== '' ? $videoUrl360p : null,
                        'video_url_720p'   => $videoUrl720p !== '' ? $videoUrl720p : null,
                        'video_url_1080p'  => $videoUrl1080p !== '' ? $videoUrl1080p : null,
                        'is_featured'      => $isFeatured,
                        'is_trending'      => $isTrending,
                        'is_kids'          => $isKids
                    ]);
                    $newId = (int)$pdo->lastInsertId();
                    simpanGenreKonten($pdo, $newId, $selectedGenres);
                    $pdo->commit();

                    $sukses = true;
                    $pesan = 'Konten, video, dan genre "' . $title . '" berhasil ditambahkan.';
                }
            } catch (PDOException $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                $cleanupUploads();
                error_log('TEMPFLIX failed to save content: ' . $e->getMessage());
                $pesan = "Konten gagal disimpan. Periksa log server atau hubungi administrator.";
            }
        }
    }

    