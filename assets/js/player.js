// Mengelola kontrol pemutar, kualitas video, kecepatan, dan progres tontonan.
const playerPage = document.body.dataset;
const config = {
  contentId: Number(playerPage.contentId || 0),
  episodeId: playerPage.episodeId ? Number(playerPage.episodeId) : null,
  resumeSeconds: Number(playerPage.resumeSeconds || 0),
  csrfToken: playerPage.csrfToken || '',
  nextEpUrl: playerPage.nextUrl || null,
  videoSources: JSON.parse(playerPage.videoSources || '{}')
};
const videoEl = document.getElementById('streamPlayer');
const speedSelect = document.getElementById('playbackSpeed');
const qualitySelect = document.getElementById('videoQuality');
const watchlistButton = document.getElementById('playerWatchlistToggle');
const watchlistFeedback = document.getElementById('playerWatchlistFeedback');

if (watchlistButton) {
  watchlistButton.addEventListener('click', async () => {
    const saved = watchlistButton.dataset.saved === 'true';
    const body = new URLSearchParams();
    body.append('csrf_token', config.csrfToken);
    body.append('content_id', String(config.contentId));
    body.append('action', saved ? 'remove' : 'add');
    watchlistButton.disabled = true;
    watchlistFeedback.textContent = '';
    watchlistFeedback.hidden = true;

    try {
      const response = await fetch('watchlist-action.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: body.toString()
      });
      if (!response.ok) {
        throw new Error('HTTP ' + response.status);
      }

      const result = await response.json();
      if (result.status !== 'ok' || typeof result.saved !== 'boolean') {
        throw new Error('Respons server tidak valid.');
      }

      watchlistButton.dataset.saved = String(result.saved);
      watchlistButton.setAttribute('aria-pressed', String(result.saved));
      watchlistButton.setAttribute('aria-label', result.saved ? 'Hapus dari My List' : 'Tambahkan ke My List');
    } catch (error) {
      watchlistFeedback.textContent = 'Gagal memperbarui My List. Silakan coba lagi.';
      watchlistFeedback.hidden = false;
      console.error('Gagal memperbarui My List.', error);
    } finally {
      watchlistButton.disabled = false;
    }
  });
}

function filterSeason(selectedSeason) {
  document.querySelectorAll('.season-group').forEach(group => {
    group.style.display = group.dataset.season === String(selectedSeason) ? 'grid' : 'none';
  });
}

const seasonFilterEl = document.getElementById('seasonFilter');
if (seasonFilterEl) {
  filterSeason(seasonFilterEl.value);
}

if (videoEl) {
  let viewRecorded = false;
  let resumeApplied = false;

  if (speedSelect) {
    speedSelect.addEventListener('change', () => {
      videoEl.playbackRate = Number(speedSelect.value);
    });
  }

  if (qualitySelect) {
    qualitySelect.addEventListener('change', () => {
      const nextSource = config.videoSources[qualitySelect.value];
      if (!nextSource) return;

      const wasPlaying = !videoEl.paused && !videoEl.ended;
      const resumeAt = videoEl.currentTime || config.resumeSeconds;
      const playbackRate = videoEl.playbackRate;
      resumeApplied = true;

      videoEl.addEventListener('loadedmetadata', () => {
        if (Number.isFinite(resumeAt) && resumeAt < videoEl.duration) {
          videoEl.currentTime = resumeAt;
        }
        videoEl.playbackRate = playbackRate;
        if (wasPlaying) {
          const playRequest = videoEl.play();
          if (playRequest) {
            playRequest.catch(error => console.error('Gagal melanjutkan pemutaran setelah ganti resolusi.', error));
          }
        }
      }, { once: true });

      videoEl.src = nextSource;
      videoEl.load();
    });
  }

  videoEl.addEventListener('play', async () => {
    if (viewRecorded) return;
    viewRecorded = true;

    const body = new URLSearchParams();
    body.append('csrf_token', config.csrfToken);
    body.append('content_id', String(config.contentId));
    if (config.episodeId !== null) {
      body.append('episode_id', String(config.episodeId));
    }

    try {
      const response = await fetch('record-view.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: body.toString()
      });
      if (!response.ok) {
        throw new Error('HTTP ' + response.status);
      }
    } catch (error) {
      console.error('Gagal mencatat jumlah tontonan.', error);
    }
  });

  videoEl.addEventListener('loadedmetadata', () => {
    if (!resumeApplied && config.resumeSeconds > 0 && config.resumeSeconds < videoEl.duration - 5) {
      videoEl.currentTime = config.resumeSeconds;
    }
    resumeApplied = true;
  });

  let lastSent = 0;
  function sendWatchProgress(force) {
    const now = Date.now();
    if (!force && now - lastSent < 5000) return;
    if (!videoEl.duration || isNaN(videoEl.duration)) return;

    lastSent = now;
    const body = new URLSearchParams();
    body.append('csrf_token', config.csrfToken);
    body.append('content_id', String(config.contentId));
    if (config.episodeId !== null) {
      body.append('episode_id', String(config.episodeId));
    }
    body.append('progress_seconds', String(Math.floor(videoEl.currentTime)));
    body.append('total_seconds', String(Math.max(1, Math.floor(videoEl.duration))));

    fetch('save-progress.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: body.toString(),
      keepalive: true
    }).catch(() => {});
  }

  videoEl.addEventListener('timeupdate', () => sendWatchProgress(false));
  videoEl.addEventListener('pause', () => sendWatchProgress(true));
  videoEl.addEventListener('ended', () => {
    sendWatchProgress(true);
    if (config.nextEpUrl) {
      window.location.href = config.nextEpUrl;
    }
  });
}
