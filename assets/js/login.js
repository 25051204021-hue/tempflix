// Mengelola interaksi formulir login di browser.
const passInput = document.getElementById('password');
const toggleBtn = document.getElementById('togglePass');

if (passInput && toggleBtn) {
  toggleBtn.addEventListener('click', () => {
    const isHidden = passInput.type === 'password';
    passInput.type = isHidden ? 'text' : 'password';
    toggleBtn.textContent = isHidden ? 'Sembunyi' : 'Lihat';
  });
}
