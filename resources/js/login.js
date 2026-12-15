const landing = document.getElementById('landing');
const auth = document.getElementById('auth');
const panelLogin = document.getElementById('panel-login');
const panelRegister = document.getElementById('panel-register');
const bgAfter = document.getElementById('bg-after');

// Fungsi untuk membuka Auth dengan memilih panel ('login' atau 'register')
function bukaAuth(mode) {
  landing.classList.add('hidden');
  auth.classList.remove('hidden');
  auth.classList.add('flex');

  // Memicu efek fade pada background
  bgAfter.classList.remove('opacity-0');
  bgAfter.classList.add('opacity-100');

  gantiPanel(mode);
  window.scrollTo(0, 0);
}

// Fungsi berpindah antar panel tanpa mengulang transisi background
function gantiPanel(mode) {
  if (mode === 'login') {
    panelRegister.classList.add('hidden');
    panelRegister.classList.remove('flex');
    panelLogin.classList.remove('hidden');
    panelLogin.classList.add('flex');
    document.getElementById('email').focus({ preventScroll: true });
  } else {
    panelLogin.classList.add('hidden');
    panelLogin.classList.remove('flex');
    panelRegister.classList.remove('hidden');
    panelRegister.classList.add('flex');
    document.getElementById('reg-nama').focus({ preventScroll: true });
  }
}

// Fungsi menutup panel dan kembali ke halaman utama
function tutupAuth() {
  auth.classList.add('hidden');
  auth.classList.remove('flex');
  landing.classList.remove('hidden');

  // Mengembalikan background ke semula dengan efek fade
  bgAfter.classList.remove('opacity-100');
  bgAfter.classList.add('opacity-0');

  window.scrollTo(0, 0);
}

// Event Listeners
document.getElementById('btn-login').addEventListener('click', () => bukaAuth('login'));
document.getElementById('btn-to-register').addEventListener('click', () => bukaAuth('register'));

document.getElementById('switch-to-register').addEventListener('click', () => gantiPanel('register'));
document.getElementById('switch-to-login').addEventListener('click', () => gantiPanel('login'));

// Semua tombol dengan class .btn-kembali (logo maupun tombol "← Kembali ke Beranda")
document.querySelectorAll('.btn-kembali').forEach(btn => {
  btn.addEventListener('click', tutupAuth);
});