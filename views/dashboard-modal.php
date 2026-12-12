  <!-- MODAL DETAIL KONTEN + PILIH EPISODE -->
  <div id="detailModal" class="modal-backdrop" onclick="closeModalOnBackdrop(event)">
    <div class="modal-box">
      <img id="modalPoster" src="" alt="" class="modal-img">
      <div class="modal-content">
        <h3 id="modalTitle" class="modal-title"></h3>
        <div id="modalMeta" class="modal-meta"></div>
        <p id="modalSynopsis" class="modal-synopsis"></p>

        <div id="modalEpisodesWrap" class="modal-episodes-wrap">
          <label for="modalEpisodeSelect" class="modal-episodes-title">Pilih Episode:</label>
          <select id="modalEpisodeSelect" class="modal-episode-select"></select>
        </div>

        <input type="hidden" id="dashboardCsrfToken" value="<?= e(csrfToken()) ?>">
        <div class="modal-actions">
          <button type="button" class="btn btn-secondary" onclick="closeDetailModal()">Tutup</button>
          <button type="button" class="btn btn-primary" onclick="playCurrentContent()">▶ Putar Sekarang</button>
        </div>
      </div>
    </div>
  </div>

  <script src="assets/js/dashboard.js?v=7"></script>
</body>
</html>