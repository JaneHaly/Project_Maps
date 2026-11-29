(function () {
    var html = document.documentElement;
    var themeBtn = document.getElementById('theme-toggle');
    var themeIcon = document.getElementById('theme-icon');
    var pwdInput = document.getElementById('password');
    var togglePwd = document.getElementById('toggle-password');
    var pwdIcon = document.getElementById('password-eye-icon');
    var form = document.getElementById('login-form');
    var identifierInput = document.getElementById('identifier');
    var statusEl = document.getElementById('form-status');

    if (themeBtn) {
        themeBtn.addEventListener('click', function () {
        var currentTheme = html.getAttribute('data-bs-theme');
        var isDark = currentTheme !== 'dark';
        html.setAttribute('data-bs-theme', isDark ? 'dark' : 'light');
        themeIcon.textContent = isDark ? 'light_mode' : 'dark_mode';
        });
    }

    if (togglePwd && pwdInput) {
        togglePwd.addEventListener('click', function () {
            var isHidden = pwdInput.type === 'password';
            pwdInput.type = isHidden ? 'text' : 'password';
            pwdIcon.textContent = isHidden ? 'visibility_off' : 'visibility';
            togglePwd.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        });
    }

    if (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            var idVal = identifierInput.value.trim();
            var pwdVal = pwdInput.value.trim();

            statusEl.classList.remove('d-none', 'bg-app-surface-variant', 'text-status-error', 'text-status-success');

        if (!idVal || !pwdVal) {
            statusEl.textContent = 'Lengkapi email atau NIM dan kata sandi Anda.';
            statusEl.classList.add('bg-app-surface-variant', 'text-status-error');
            return;
        }

        statusEl.textContent = 'Berhasil masuk. Menyiapkan peta kampus...';
        statusEl.classList.add('bg-app-surface-variant', 'text-status-success');
        });
    }
})();