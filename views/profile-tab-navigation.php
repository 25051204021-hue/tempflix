<!-- TAB NAVIGASI -->
        <div class="settings-tabs">
            <button type="button" class="tab-btn <?= $activeTab === 'avatar' ? 'active' : '' ?>" onclick="bukaTab('avatar', this)">Avatar</button>
            <button type="button" class="tab-btn <?= $activeTab === 'username' ? 'active' : '' ?>" onclick="bukaTab('username', this)">Ganti Username</button>
            <button type="button" class="tab-btn <?= $activeTab === 'password' ? 'active' : '' ?>" onclick="bukaTab('password', this)">Ganti Password</button>
            <button type="button" class="tab-btn <?= $activeTab === 'keamanan' ? 'active' : '' ?>" onclick="bukaTab('keamanan', this)">Pertanyaan Pemulihan</button>
        </div>

        