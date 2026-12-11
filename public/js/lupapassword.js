
const otpInputs = document.querySelectorAll('.otp-box');

otpInputs.forEach((input, index) => {

    input.addEventListener('input', function () {

        this.value = this.value.replace(/[^0-9]/g, '');

        if (this.value !== '' && index < otpInputs.length - 1) {
            otpInputs[index + 1].focus();
        }

    });

    input.addEventListener('keydown', function (event) {

    
        if (event.key === 'Backspace' && this.value === '' && index > 0) {
            otpInputs[index - 1].focus();
        }

    
        if (event.key === 'ArrowLeft' && index > 0) {
            otpInputs[index - 1].focus();
        }

        if (event.key === 'ArrowRight' && index < otpInputs.length - 1) {
            otpInputs[index + 1].focus();
        }

    });

});

otpInputs.forEach((input, index) => {

    input.addEventListener('paste', function (event) {

        event.preventDefault();

        const pastedText = event.clipboardData
            .getData('text')
            .replace(/[^0-9]/g, '')
            .slice(0, 6);

        pastedText.split('').forEach((digit, i) => {
            otpInputs[i].value = digit;
        });

        const nextEmpty = Array.from(otpInputs)
            .findIndex(input => input.value === '');

        if (nextEmpty !== -1) {
            otpInputs[nextEmpty].focus();
        } else {
            otpInputs[otpInputs.length - 1].focus();
        }

    });

});

const otpForm = document.getElementById('otp-form');
const otpValue = document.getElementById('otp-value');
const otpFeedback = document.getElementById('otp-feedback');

if (otpForm) {

    otpForm.addEventListener('submit', function(event) {

        const code = Array.from(otpInputs)
            .map(input => input.value)
            .join('');

        if (code.length !== 6) {
            event.preventDefault();

            otpFeedback.textContent =
                'Masukkan seluruh enam digit kode verifikasi.';

            otpFeedback.className = 'text-danger small mt-2';

            return;
        }

        otpValue.value = code;

    });

}
