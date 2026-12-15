const formAdmin = document.getElementById('form-tambah-admin');
const passInput = document.getElementById('admin-password');
const confirmInput = document.getElementById('admin-password-confirm');
const errorText = document.getElementById('password-error');

function cekKecocokanPassword() {
  if (!confirmInput || !passInput) return true;

  if (confirmInput.value && passInput.value !== confirmInput.value) {
    errorText.classList.remove('hidden');
    confirmInput.classList.add('border-red-600');
    return false;
  }

  errorText.classList.add('hidden');
  confirmInput.classList.remove('border-red-600');
  return true;
}

if (confirmInput && passInput) {
  confirmInput.addEventListener('input', cekKecocokanPassword);
  passInput.addEventListener('input', cekKecocokanPassword);
}

if (formAdmin) {
  formAdmin.addEventListener('submit', (e) => {
    if (!cekKecocokanPassword()) {
      e.preventDefault();
      confirmInput.focus();
    }
  });
}