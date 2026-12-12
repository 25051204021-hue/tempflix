<!-- PEMUTAR VIDEO -->
    <div class="video-frame">
      <video id="streamPlayer" controls autoplay preload="metadata" poster="<?= e($content['backdrop_url']) ?>">
        <source src="<?= e($videoSource) ?>" type="video/mp4">
        Browser Anda tidak mendukung pemutaran video HTML5.
      </video>
    </div>

    <div class="player-settings">
      <label class="player-setting">
        <span>Kecepatan</span>
        <select id="playbackSpeed" aria-label="Atur kecepatan pemutaran">
          <option value="0.5">0,5x</option>
          <option value="0.75">0,75x</option>
          <option value="1" selected>Normal (1x)</option>
          <option value="1.25">1,25x</option>
          <option value="1.5">1,5x</option>
          <option value="2">2x</option>
        </select>
      </label>

      <label class="player-setting">
        <span>Resolusi</span>
        <select id="videoQuality" aria-label="Pilih resolusi video" <?= empty($availableVideoQualities) ? 'disabled' : '' ?>>
          <?php foreach (['360p', '720p', '1080p'] as $quality): ?>
            <option
              value="<?= e($quality) ?>"
              <?= empty($videoSources[$quality]) ? 'disabled' : '' ?>
              <?= $selectedVideoQuality === $quality ? 'selected' : '' ?>
            >
              <?= e($quality) ?><?= empty($videoSources[$quality]) ? ' (belum tersedia)' : '' ?>
            </option>
          <?php endforeach; ?>
        </select>
      </label>

      <?php if (empty($availableVideoQualities)): ?>
        <p class="quality-note">Versi resolusi belum diatur; video diputar dari sumber utama.</p>
      <?php endif; ?>
    </div>

    