// Mengelola interaksi pemilihan avatar dan profil di browser.
function bukaTab(tabName, btnEl) {
  const sections = ['avatar', 'username', 'password', 'keamanan'];
  sections.forEach(name => {
    const section = document.getElementById('tab-' + name);
    if (section) section.classList.toggle('active', name === tabName);
  });

  document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
  btnEl.classList.add('active');
}

function updateAvatarPreview(src) {
  const box = document.querySelector('.preview-box');
  let img = document.getElementById('previewAvatarImg');
  const fallback = document.getElementById('previewAvatarFallback');

  if (src) {
    if (!img) {
      img = document.createElement('img');
      img.id = 'previewAvatarImg';
      img.alt = 'Avatar';
      img.className = 'preview-img';
      if (fallback) {
        fallback.replaceWith(img);
      } else if (box) {
        box.prepend(img);
      }
    }
    img.src = src;
  }
}

const avatarPresetInput = document.getElementById('avatar_preset');
const avatarFileInput = document.getElementById('avatar_file');
let avatarPreviewUrl = '';

document.querySelectorAll('.preset-btn[data-avatar-preset]').forEach(button => {
  button.addEventListener('click', () => {
    if (avatarPresetInput) {
      avatarPresetInput.value = button.dataset.avatarPreset || '';
    }
    if (avatarFileInput) {
      avatarFileInput.value = '';
    }

    document.querySelectorAll('.preset-btn[data-avatar-preset]').forEach(presetButton => {
      const selected = presetButton === button;
      presetButton.classList.toggle('selected', selected);
      presetButton.setAttribute('aria-pressed', selected ? 'true' : 'false');
    });

    const image = button.querySelector('img');
    if (image) {
      updateAvatarPreview(image.src);
    }
  });
});

if (avatarFileInput) {
  avatarFileInput.addEventListener('change', () => {
    const file = avatarFileInput.files && avatarFileInput.files[0];
    if (!file) return;

    if (avatarPresetInput) {
      avatarPresetInput.value = '';
    }
    document.querySelectorAll('.preset-btn[data-avatar-preset]').forEach(button => {
      button.classList.remove('selected');
      button.setAttribute('aria-pressed', 'false');
    });

    if (avatarPreviewUrl) {
      URL.revokeObjectURL(avatarPreviewUrl);
    }
    avatarPreviewUrl = URL.createObjectURL(file);
    updateAvatarPreview(avatarPreviewUrl);
  });
}
