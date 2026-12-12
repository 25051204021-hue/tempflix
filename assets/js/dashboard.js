// Mengelola interaksi dashboard, termasuk modal judul dan daftar tontonan.
let currentItemId = null;

const heroCarousel = document.getElementById('heroCarousel');
if (heroCarousel) {
  const heroSlides = Array.from(heroCarousel.querySelectorAll('.hero-slide'));
  const heroDots = Array.from(heroCarousel.querySelectorAll('.hero-carousel-dot'));
  const autoAdvanceMs = Number(heroCarousel.dataset.autoplay || 0);
  let activeHeroIndex = 0;
  let autoAdvanceTimer = null;

  const showHeroSlide = index => {
    activeHeroIndex = (index + heroSlides.length) % heroSlides.length;
    heroSlides.forEach((slide, slideIndex) => {
      const active = slideIndex === activeHeroIndex;
      slide.classList.toggle('active', active);
      slide.setAttribute('aria-hidden', active ? 'false' : 'true');
    });
    heroDots.forEach((dot, dotIndex) => {
      const active = dotIndex === activeHeroIndex;
      dot.classList.toggle('active', active);
      dot.setAttribute('aria-pressed', active ? 'true' : 'false');
    });
  };

  const stopAutoAdvance = () => {
    if (autoAdvanceTimer !== null) {
      window.clearInterval(autoAdvanceTimer);
      autoAdvanceTimer = null;
    }
  };

  const startAutoAdvance = () => {
    if (autoAdvanceMs < 1 || heroSlides.length < 2 || autoAdvanceTimer !== null
      || document.hidden || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      return;
    }
    autoAdvanceTimer = window.setInterval(() => showHeroSlide(activeHeroIndex + 1), autoAdvanceMs);
  };

  heroCarousel.querySelectorAll('[data-hero-step]').forEach(button => {
    button.addEventListener('click', () => {
      showHeroSlide(activeHeroIndex + Number(button.dataset.heroStep));
      stopAutoAdvance();
      startAutoAdvance();
    });
  });
  heroDots.forEach((dot, index) => {
    dot.addEventListener('click', () => {
      showHeroSlide(index);
      stopAutoAdvance();
      startAutoAdvance();
    });
  });
  heroCarousel.addEventListener('mouseenter', stopAutoAdvance);
  heroCarousel.addEventListener('mouseleave', startAutoAdvance);
  heroCarousel.addEventListener('focusin', stopAutoAdvance);
  heroCarousel.addEventListener('focusout', event => {
    if (!heroCarousel.contains(event.relatedTarget)) startAutoAdvance();
  });
  document.addEventListener('visibilitychange', () => {
    if (document.hidden) stopAutoAdvance();
    else startAutoAdvance();
  });
  startAutoAdvance();
}

document.querySelectorAll('.progress-fill[data-progress]').forEach(fill => {
  const progress = Math.max(0, Math.min(100, Number(fill.dataset.progress) || 0));
  fill.style.width = progress + '%';
});

document.querySelectorAll('.carousel-row').forEach(row => {
  let startX = 0;
  let initialScroll = 0;
  let activePointerId = null;
  let dragged = false;
  let suppressClickUntil = 0;

  row.addEventListener('pointerdown', event => {
    if (event.pointerType !== 'mouse' || event.button !== 0 || event.target.closest('button')) return;
    startX = event.clientX;
    initialScroll = row.scrollLeft;
    activePointerId = event.pointerId;
    dragged = false;
  });

  window.addEventListener('pointermove', event => {
    if (activePointerId !== event.pointerId) return;
    const distance = event.clientX - startX;
    if (Math.abs(distance) > 6) {
      if (!dragged) {
        row.setPointerCapture(event.pointerId);
      }
      dragged = true;
      row.classList.add('is-dragging');
      row.scrollLeft = initialScroll - distance;
    }
  });

  const finishDrag = event => {
    if (activePointerId !== event.pointerId) return;
    if (row.hasPointerCapture(event.pointerId)) {
      row.releasePointerCapture(event.pointerId);
    }
    if (dragged) {
      suppressClickUntil = Date.now() + 250;
      row.classList.remove('is-dragging');
    }
    activePointerId = null;
    dragged = false;
  };
  window.addEventListener('pointerup', finishDrag);
  window.addEventListener('pointercancel', finishDrag);
  row.addEventListener('click', event => {
    if (Date.now() < suppressClickUntil) {
      event.preventDefault();
      event.stopPropagation();
    }
  }, true);
});

const profileToggleBtn = document.getElementById('profileToggleBtn');
const profileDropdown = document.getElementById('profileDropdown');
const profileMenuWrap = document.getElementById('profileMenuWrap');

document.querySelectorAll('.card-watchlist-button').forEach(button => {
  button.addEventListener('click', async event => {
    event.preventDefault();
    event.stopPropagation();

    const saved = button.dataset.saved === 'true';
    const feedback = button.parentElement.querySelector('.card-watchlist-feedback');
    const body = new URLSearchParams();
    body.append('csrf_token', document.getElementById('dashboardCsrfToken').value);
    body.append('content_id', button.dataset.contentId);
    body.append('action', saved ? 'remove' : 'add');
    button.disabled = true;
    if (feedback) feedback.textContent = '';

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

      window.location.reload();
    } catch (error) {
      if (feedback) feedback.textContent = 'Gagal memperbarui My List.';
      console.error('Gagal memperbarui My List dari kartu katalog.', error);
    } finally {
      button.disabled = false;
    }
  });
});

if (profileToggleBtn && profileDropdown) {
  profileToggleBtn.addEventListener('click', event => {
    event.stopPropagation();
    const isOpen = profileDropdown.classList.toggle('open');
    profileToggleBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
  });

  document.addEventListener('click', event => {
    if (profileMenuWrap && !profileMenuWrap.contains(event.target)) {
      profileDropdown.classList.remove('open');
      profileToggleBtn.setAttribute('aria-expanded', 'false');
    }
  });

  document.addEventListener('keydown', event => {
    if (event.key === 'Escape') {
      profileDropdown.classList.remove('open');
      profileToggleBtn.setAttribute('aria-expanded', 'false');
      closeDetailModal();
    }
  });
}

function openDetailModal(item) {
  currentItemId = item.id;
  document.getElementById('modalPoster').src = item.poster || item.backdrop || '';
  document.getElementById('modalPoster').alt = item.title || '';
  document.getElementById('modalTitle').textContent = item.title || '';

  const metaParts = [];
  if (item.type) metaParts.push(item.type);
  if (item.episode) metaParts.push(item.episode);
  if (item.genre) metaParts.push(item.genre);
  if (item.year) metaParts.push(item.year);
  if (item.rating) metaParts.push('Rating ' + item.rating);

  document.getElementById('modalMeta').textContent = metaParts.join(' • ');
  document.getElementById('modalSynopsis').textContent = item.synopsis || '';

  const epWrap = document.getElementById('modalEpisodesWrap');
  const epSelect = document.getElementById('modalEpisodeSelect');
  epSelect.innerHTML = '';

  if (Array.isArray(item.episodes) && item.episodes.length > 0) {
    item.episodes.forEach(ep => {
      const opt = document.createElement('option');
      opt.value = ep.id;
      opt.textContent = 'S' + ep.season_number + ':E' + ep.episode_number + ' — ' + ep.title + ' (' + ep.duration_minutes + ' mnt)';
      if (item.episode_id && Number(item.episode_id) === Number(ep.id)) {
        opt.selected = true;
      }
      epSelect.appendChild(opt);
    });
    epWrap.style.display = 'block';
  } else {
    epWrap.style.display = 'none';
  }

  document.getElementById('detailModal').classList.add('open');
}

function closeDetailModal() {
  const modal = document.getElementById('detailModal');
  if (modal) modal.classList.remove('open');
}

function closeModalOnBackdrop(event) {
  if (event.target.id === 'detailModal') closeDetailModal();
}

function playCurrentContent() {
  if (!currentItemId) return;

  const epWrap = document.getElementById('modalEpisodesWrap');
  const epSelect = document.getElementById('modalEpisodeSelect');
  let targetUrl = './?nav=player&id=' + encodeURIComponent(currentItemId);

  if (epWrap.style.display !== 'none' && epSelect.value) {
    targetUrl += '&episode_id=' + encodeURIComponent(epSelect.value);
  }

  window.location.href = targetUrl;
}
