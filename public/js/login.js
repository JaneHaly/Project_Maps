const landing = document.getElementById('landing');
const login = document.getElementById('login');
const bgAfter = document.getElementById('bg-after');

function tampilkanLogin(buka){
  landing.classList.toggle('hidden', buka);
  login.classList.toggle('hidden', !buka);
  login.classList.toggle('flex', buka);
  
  // Efek fade khusus pada gambar background
  bgAfter.classList.toggle('opacity-100', buka);
  bgAfter.classList.toggle('opacity-0', !buka);
  
  window.scrollTo(0, 0);
}

document.getElementById('btn-login').addEventListener('click', () => {
  tampilkanLogin(true);
  document.getElementById('email').focus({preventScroll: true});
});
document.getElementById('btn-back').addEventListener('click', () => tampilkanLogin(false));
document.getElementById('form-login').addEventListener('submit', e => e.preventDefault());