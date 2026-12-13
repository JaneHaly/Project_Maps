document.addEventListener('DOMContentLoaded', function () {

    const password = document.getElementById('password');

    const passwordConfirmation = document.getElementById(
        'password_confirmation'
    );

    const form = document.getElementById('reset-password-form');
    const feedback = document.getElementById('password-feedback');

    const toggleButtons = document.querySelectorAll('.toggle-password');

    if (!password || !passwordConfirmation || !form || !feedback) {
        console.error('Elemen form password tidak ditemukan.');
        return;
    }

    toggleButtons.forEach(button => {

        button.addEventListener('click', function () {

            const target = document.getElementById(this.dataset.target);

            if (!target) return;

            if (target.type === 'password') {
                target.type = 'text';
                this.textContent = 'Sembunyikan';
            } else {
                target.type = 'password';
                this.textContent = 'Lihat';
            }

        });

    });

    function showFeedback(message, type) {

        feedback.textContent = message;

        feedback.className = 'password-feedback ' + type;

    }

    form.addEventListener('submit', function (event) {

        const passwordValue = password.value;
        const confirmationValue = passwordConfirmation.value;

        if (passwordValue === '' || confirmationValue === '') {

            event.preventDefault();

            showFeedback(
                'Silakan isi kedua kolom password terlebih dahulu.',
                'error'
            );

            return;
        }

        if (passwordValue.length < 6) {

            event.preventDefault();

            showFeedback(
                'Password harus memiliki minimal 6 karakter.',
                'error'
            );

            password.focus();
            return;
        }

        if (!/[0-9]/.test(passwordValue)) {

            event.preventDefault();

            showFeedback(
                'Password harus menyertakan setidaknya satu angka.',
                'error'
            );

            password.focus();
            return;
        }

        if (passwordValue !== confirmationValue) {

            event.preventDefault();

            showFeedback(
                'Konfirmasi password tidak sama dengan password baru.',
                'error'
            );

            passwordConfirmation.focus();
            return;
        }

    });

});
