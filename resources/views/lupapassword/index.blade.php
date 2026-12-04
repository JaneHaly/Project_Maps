<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lupa Kata Sandi — Campus Map UNESA</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Jost:wght@500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #142d4e;
            --navy-2: #254b70;
            --gold: #d99b26;
            --ink: #1e293b;
            --muted: #718096;
            --paper: #f4f7fa;
            --line: #e2e8f0;
            --soft: #f1f5f9;
            --green: #168653;
        }

        * { box-sizing: border-box; }
        body {
            min-height: 100vh;
            margin: 0;
            color: var(--ink);
            background: var(--paper);
            font-family: 'Instrument Sans', sans-serif;
        }

        .page-shell { min-height: 100vh; }

        /* Panel foto sebelah kiri */
        .visual-panel {
            position: relative;
            min-height: 100vh;
            padding: 36px clamp(28px, 4vw, 64px);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            isolation: isolate;
            background: var(--navy);
        }
        .visual-panel::before {
            content: '';
            position: absolute;
            inset: 0;
            z-index: -2;
            background: url("{{ asset('images/lupapassword.jpeg') }}") center / cover no-repeat;
            transform: scale(1.015);
        }
        .visual-panel::after {
            content: '';
            position: absolute;
            inset: 0;
            z-index: -1;
            background: linear-gradient(145deg, rgba(20,45,78,.82), rgba(20,45,78,.60) 48%, rgba(9,26,48,.88));
        }

        .brand-mark {
            width: 48px;
            height: 48px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 auto;
            border-radius: 13px;
            color: var(--navy);
            background: #fff;
            box-shadow: 0 8px 22px rgba(0,0,0,.16);
            font-size: 24px;
            position: relative;
        }
        .brand-mark::after {
            content: '';
            position: absolute;
            width: 11px;
            height: 11px;
            border-radius: 50%;
            top: -3px;
            right: -3px;
            background: var(--gold);
            border: 2px solid var(--navy);
        }
        .brand-title { color: #fff; font: 700 21px/1.1 'Jost', sans-serif; }
        .brand-subtitle { color: rgba(255,255,255,.82); font-size: 13px; }

        .visual-copy { max-width: 570px; padding: 60px 0 22px; color: #fff; }
        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 13px;
            border: 1px solid rgba(255,255,255,.27);
            border-radius: 999px;
            color: #fff;
            background: rgba(255,255,255,.10);
            font-size: 12px;
            letter-spacing: .04em;
            text-transform: uppercase;
            backdrop-filter: blur(8px);
        }
        .visual-copy h1 {
            max-width: 540px;
            margin: 21px 0 13px;
            font: 700 clamp(32px, 3.25vw, 48px)/1.08 'Jost', sans-serif;
            letter-spacing: -.6px;
        }
        .visual-copy p {
            max-width: 475px;
            margin: 0;
            color: rgba(255,255,255,.86);
            font-size: 15px;
            line-height: 1.8;
        }
        .visual-note {
            display: flex;
            align-items: center;
            gap: 13px;
            width: fit-content;
            max-width: 100%;
            margin-top: 28px;
            padding: 13px 17px;
            border: 1px solid rgba(255,255,255,.32);
            border-radius: 15px;
            background: rgba(255,255,255,.94);
            color: var(--navy);
            box-shadow: 0 16px 35px rgba(0,0,0,.14);
        }
        .visual-note-icon {
            width: 39px;
            height: 39px;
            display: grid;
            place-items: center;
            border-radius: 11px;
            background: #edf3f8;
            color: var(--navy-2);
            font-size: 19px;
        }
        .visual-note strong { display: block; font-size: 13px; }
        .visual-note small { display: block; margin-top: 2px; color: var(--muted); font-size: 11px; }
        .visual-footer { color: rgba(255,255,255,.72); font-size: 12px; }

        /* Panel formulir */
        .form-panel {
            min-height: 100vh;
            padding: 28px clamp(22px, 4vw, 58px) 20px;
            display: flex;
            flex-direction: column;
            background:
                radial-gradient(circle at 95% 5%, rgba(217,155,38,.10), transparent 24%),
                var(--paper);
        }
        .utility-bar { display: flex; justify-content: flex-end; align-items: center; min-height: 48px; }
        .mobile-brand { display: none; }
        .theme-button {
            width: 42px;
            height: 42px;
            display: inline-grid;
            place-items: center;
            border: 1px solid var(--line);
            border-radius: 50%;
            color: var(--navy);
            background: #fff;
            box-shadow: 0 4px 12px rgba(20,45,78,.06);
        }
        .form-stage { flex: 1; display: flex; align-items: center; justify-content: center; padding: 26px 0; }
        .reset-card {
            width: 100%;
            max-width: 470px;
            padding: clamp(25px, 3vw, 38px);
            border: 1px solid rgba(226,232,240,.95);
            border-radius: 22px;
            background: #fff;
            box-shadow: 0 18px 55px rgba(28,49,73,.09);
        }
        .card-kicker {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 14px;
            color: var(--navy-2);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .04em;
            text-transform: uppercase;
        }
        .card-kicker i { color: var(--gold); font-size: 15px; }
        .card-heading { margin: 0 0 7px; color: var(--ink); font: 700 27px/1.2 'Jost', sans-serif; }
        .card-description { margin: 0; color: var(--muted); font-size: 13.5px; line-height: 1.65; }

        .step-track { display: flex; align-items: center; margin: 25px 0 27px; }
        .step-item { display: flex; align-items: center; gap: 8px; color: #9aa7b6; font-size: 11px; font-weight: 600; white-space: nowrap; }
        .step-circle {
            width: 27px;
            height: 27px;
            display: inline-grid;
            place-items: center;
            border: 1px solid #d7e0e9;
            border-radius: 50%;
            background: #fff;
            color: #8492a3;
            font-size: 11px;
        }
        .step-item.active { color: var(--navy); }
        .step-item.active .step-circle { border-color: var(--navy); background: var(--navy); color: #fff; box-shadow: 0 0 0 4px #eaf0f6; }
        .step-item.done { color: var(--green); }
        .step-item.done .step-circle { border-color: #bfe5d1; background: #eaf8f0; color: var(--green); }
        .step-line { flex: 1; min-width: 12px; height: 1px; margin: 0 9px; background: #e3e9ef; }

        .form-label { margin-bottom: 7px; color: #27364a; font-size: 12px; font-weight: 600; }
        .input-wrap { position: relative; }
        .input-wrap > i {
            position: absolute;
            top: 50%;
            left: 14px;
            z-index: 2;
            transform: translateY(-50%);
            color: #75859a;
            font-size: 16px;
        }
        .form-control {
            min-height: 47px;
            padding: 11px 14px 11px 43px;
            border-color: #e1e8ef;
            border-radius: 10px;
            background: var(--soft);
            color: var(--ink);
            font-size: 13px;
            box-shadow: none !important;
        }
        .form-control::placeholder { color: #8795a6; }
        .form-control:focus { border-color: #8aa4c0; background: #fff; }
        .field-hint { margin-top: 7px; color: #8491a1; font-size: 11px; line-height: 1.5; }
        .btn-navy {
            min-height: 47px;
            border: 0;
            border-radius: 10px;
            background: var(--navy);
            color: #fff;
            font-size: 13px;
            font-weight: 700;
            transition: transform .16s ease, background .16s ease, box-shadow .16s ease;
            box-shadow: 0 7px 15px rgba(20,45,78,.12);
        }
        .btn-navy:hover { background: #1e4168; color: #fff; transform: translateY(-1px); }
        .btn-navy:active { transform: translateY(0); }
        .btn-outline-soft {
            min-height: 43px;
            border: 1px solid var(--line);
            border-radius: 10px;
            color: var(--navy);
            background: #fff;
            font-size: 12px;
            font-weight: 600;
        }
        .btn-outline-soft:hover { border-color: #aebdcd; background: #f8fafc; color: var(--navy); }
        .back-link { color: #64748b; font-size: 12px; text-decoration: none; }
        .back-link:hover { color: var(--navy); }
        .notice-box {
            display: flex;
            gap: 10px;
            margin-top: 18px;
            padding: 12px 13px;
            border: 1px solid #e5edf5;
            border-radius: 10px;
            background: #f7f9fc;
            color: #64748b;
            font-size: 11px;
            line-height: 1.55;
        }
        .notice-box i { margin-top: 1px; color: var(--navy-2); font-size: 14px; }
        .otp-group { display: flex; justify-content: space-between; gap: 8px; }
        .otp-input {
            width: 100%;
            min-width: 0;
            height: 54px;
            padding: 0;
            border: 1px solid #e1e8ef;
            border-radius: 10px;
            outline: none;
            background: var(--soft);
            color: var(--navy);
            text-align: center;
            font: 700 21px 'Jost', sans-serif;
        }
        .otp-input:focus { border-color: #8aa4c0; background: #fff; box-shadow: 0 0 0 3px rgba(37,75,112,.09); }
        .password-toggle {
            position: absolute;
            top: 50%;
            right: 12px;
            transform: translateY(-50%);
            border: 0;
            background: transparent;
            color: #718096;
        }
        .feedback { display: none; padding: 10px 12px; border-radius: 9px; font-size: 12px; line-height: 1.45; }
        .feedback.show { display: block; }
        .feedback.error { color: #b42318; background: #fff1f0; border: 1px solid #ffd8d5; }
        .feedback.info { color: #245b42; background: #edf8f1; border: 1px solid #d6efdf; }
        .step-panel { display: none; }
        .step-panel.active { display: block; animation: rise .24s ease both; }
        @keyframes rise { from { opacity: 0; transform: translateY(7px); } to { opacity: 1; transform: translateY(0); } }
        .panel-footer { padding-top: 18px; text-align: center; color: #8995a4; font-size: 11px; }
        .panel-footer a { color: var(--navy); font-weight: 600; text-decoration: none; }

        @media (max-width: 991.98px) {
            .visual-panel { display: none; }
            .form-panel { min-height: 100vh; padding: 18px 20px; }
            .utility-bar { justify-content: space-between; }
            .mobile-brand { display: flex; align-items: center; gap: 10px; }
            .mobile-brand .brand-mark { width: 38px; height: 38px; border-radius: 10px; font-size: 20px; background: var(--navy); color: white; }
            .mobile-brand .brand-mark::after { border-color: var(--paper); }
            .mobile-brand .brand-title { color: var(--navy); font-size: 17px; }
            .mobile-brand .brand-subtitle { color: #718096; font-size: 10px; }
        }
        @media (max-width: 420px) {
            .reset-card { padding: 23px 19px; border-radius: 17px; }
            .step-item { gap: 5px; font-size: 10px; }
            .step-line { margin: 0 6px; }
            .otp-group { gap: 5px; }
            .otp-input { height: 49px; }
        }
    </style>
</head>
<body>
<div class="container-fluid page-shell">
    <div class="row g-0 min-vh-100">
        <!-- Sisi kiri: foto kampus -->
        <aside class="col-lg-7 visual-panel">
            <header class="d-flex align-items-center gap-3">
                <div class="brand-mark"><i class="bi bi-map"></i></div>
                <div>
                    <div class="brand-title">Campus Map UNESA</div>
                    <div class="brand-subtitle">Universitas Negeri Surabaya</div>
                </div>
            </header>

            <div class="visual-copy">
                <span class="eyebrow"><i class="bi bi-shield-lock"></i> Pemulihan akun</span>
                <h1>Akun Anda, akses kampus Anda.</h1>
                <p>Lupa kata sandi bukan berarti kehilangan akses. Verifikasi identitas akun UNESA Anda untuk mengatur ulang kata sandi dengan aman.</p>

                <div class="visual-note">
                    <div class="visual-note-icon"><i class="bi bi-envelope-check"></i></div>
                    <div>
                        <strong>Verifikasi melalui kode keamanan</strong>
                        <small>Kode dikirim ke email UNESA yang terdaftar</small>
                    </div>
                </div>
            </div>

            <footer class="visual-footer">Universitas Negeri Surabaya <span class="mx-1">•</span> Ketintang &amp; Lidah Wetan</footer>
        </aside>

        <!-- Sisi kanan: formulir lupa kata sandi -->
        <main class="col-lg-5 form-panel">
            <div class="utility-bar">
                <div class="mobile-brand">
                    <div class="brand-mark"><i class="bi bi-map"></i></div>
                    <div>
                        <div class="brand-title">Campus Map UNESA</div>
                        <div class="brand-subtitle">Universitas Negeri Surabaya</div>
                    </div>
                </div>
            </div>

            <div class="form-stage">
                <section class="reset-card" aria-labelledby="reset-title">
                    <div class="card-kicker"><i class="bi bi-arrow-counterclockwise"></i> Bantuan akun</div>
                    <h2 class="card-heading" id="reset-title">Lupa kata sandi?</h2>
                    <p class="card-description">Ikuti beberapa langkah berikut untuk mendapatkan kembali akses ke akun Campus Map UNESA.</p>

                    <div class="step-track" aria-label="Tahapan pemulihan akun">
                        <div class="step-item active" data-step-label="1"><span class="step-circle">1</span><span>Akun</span></div>
                        <div class="step-line"></div>
                        <div class="step-item" data-step-label="2"><span class="step-circle">2</span><span>Verifikasi</span></div>
                        <div class="step-line"></div>
                        <div class="step-item" data-step-label="3"><span class="step-circle">3</span><span>Sandi baru</span></div>
                    </div>

                    <div id="feedback" class="feedback mb-3" role="status" aria-live="polite"></div>

                    <!-- LANGKAH 1: IDENTITAS AKUN -->
                    <div class="step-panel active" data-step="1">
                        <form id="account-form" novalidate>
                            <div class="mb-3">
                                <label for="account" class="form-label">Email UNESA atau NIM / NIP</label>
                                <div class="input-wrap">
                                    <i class="bi bi-person-vcard"></i>
                                    <input class="form-control" id="account" name="account" type="text" placeholder="nama@mhs.unesa.ac.id atau NIM / NIP" autocomplete="username" required>
                                </div>
                                <div class="field-hint">Gunakan akun yang terdaftar pada Campus Map UNESA.</div>
                            </div>
                            <button class="btn btn-navy w-100" type="submit">Lanjutkan <i class="bi bi-arrow-right ms-2"></i></button>
                        </form>
                        <div class="notice-box">
                            <i class="bi bi-info-circle"></i>
                            <span>Pastikan Anda memiliki akses ke email UNESA yang terhubung dengan akun. Kode verifikasi akan dikirim ke alamat tersebut.</span>
                        </div>
                    </div>

                    <!-- LANGKAH 2: KODE VERIFIKASI -->
                    <div class="step-panel" data-step="2">
                        <p class="card-description mb-3">Masukkan 6 digit kode verifikasi yang dikirim ke email akun Anda <strong id="masked-account" class="text-dark"></strong>.</p>
                        <form id="otp-form" novalidate>
                            <label class="form-label" for="otp-1">Kode verifikasi</label>
                            <div class="otp-group mb-3" aria-label="Enam digit kode verifikasi">
                                <input class="otp-input" id="otp-1" type="text" inputmode="numeric" maxlength="1" autocomplete="one-time-code" aria-label="Digit 1">
                                <input class="otp-input" type="text" inputmode="numeric" maxlength="1" aria-label="Digit 2">
                                <input class="otp-input" type="text" inputmode="numeric" maxlength="1" aria-label="Digit 3">
                                <input class="otp-input" type="text" inputmode="numeric" maxlength="1" aria-label="Digit 4">
                                <input class="otp-input" type="text" inputmode="numeric" maxlength="1" aria-label="Digit 5">
                                <input class="otp-input" type="text" inputmode="numeric" maxlength="1" aria-label="Digit 6">
                            </div>
                            <button class="btn btn-navy w-100" type="submit">Verifikasi kode <i class="bi bi-shield-check ms-2"></i></button>
                        </form>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <button type="button" class="btn btn-link p-0 back-link" data-back="1"><i class="bi bi-arrow-left me-1"></i>Ubah akun</button>
                            <button type="button" class="btn btn-link p-0 back-link" id="resend-code">Kirim ulang kode</button>
                        </div>
                        <div class="field-hint mt-2">Periksa kotak masuk atau folder spam pada email Anda.</div>
                    </div>

                    <!-- LANGKAH 3: SANDI BARU -->
                    <div class="step-panel" data-step="3">
                        <p class="card-description mb-3">Buat kata sandi baru untuk melindungi akun Campus Map UNESA Anda.</p>
                        <form id="password-form" novalidate>
                            <div class="mb-3">
                                <label for="new-password" class="form-label">Kata sandi baru</label>
                                <div class="input-wrap">
                                    <i class="bi bi-lock"></i>
                                    <input class="form-control pe-5" id="new-password" type="password" placeholder="Minimal 8 karakter" autocomplete="new-password" required>
                                    <button class="password-toggle" type="button" data-toggle="new-password" aria-label="Tampilkan kata sandi"><i class="bi bi-eye"></i></button>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="confirm-password" class="form-label">Konfirmasi kata sandi</label>
                                <div class="input-wrap">
                                    <i class="bi bi-lock-fill"></i>
                                    <input class="form-control" id="confirm-password" type="password" placeholder="Ulangi kata sandi baru" autocomplete="new-password" required>
                                </div>
                            </div>
                            <button class="btn btn-navy w-100" type="submit">Simpan kata sandi <i class="bi bi-check2-circle ms-2"></i></button>
                        </form>
                    </div>

                    <!-- KONDISI SELESAI (tampilan demo) -->
                    <div class="step-panel text-center" data-step="4">
                        <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle" style="width:62px;height:62px;background:#eaf8f0;color:#168653;font-size:28px;"><i class="bi bi-check2"></i></div>
                        <h3 class="h5 fw-bold mb-2" style="font-family:'Jost',sans-serif;">Kata sandi siap diperbarui</h3>
                        <p class="card-description mb-4">Alur tampilan berhasil diselesaikan. Hubungkan formulir ini ke proses reset password Laravel sebelum digunakan pada aplikasi sebenarnya.</p>
                        <a href="{{ url('/login') }}" class="btn btn-navy w-100">Kembali ke halaman masuk</a>
                    </div>
                </section>
            </div>

            <footer class="panel-footer">Ingat kata sandi Anda? <a href="{{ url('/login') }}">Kembali ke halaman masuk</a></footer>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(() => {
    const panels = [...document.querySelectorAll('.step-panel')];
    const labels = [...document.querySelectorAll('[data-step-label]')];
    const feedback = document.getElementById('feedback');
    const accountInput = document.getElementById('account');
    const otpInputs = [...document.querySelectorAll('.otp-input')];
    let currentStep = 1;

    function showFeedback(message, type = 'info') {
        feedback.textContent = message;
        feedback.className = `feedback show ${type} mb-3`;
    }

    function clearFeedback() {
        feedback.textContent = '';
        feedback.className = 'feedback mb-3';
    }

    function goToStep(step) {
        currentStep = step;
        panels.forEach(panel => panel.classList.toggle('active', Number(panel.dataset.step) === step));
        labels.forEach(item => {
            const number = Number(item.dataset.stepLabel);
            item.classList.toggle('active', number === step);
            item.classList.toggle('done', number < step);
            const circle = item.querySelector('.step-circle');
            circle.innerHTML = number < step ? '<i class="bi bi-check2"></i>' : String(number);
        });
        clearFeedback();
        if (step === 2) setTimeout(() => otpInputs[0].focus(), 100);
    }

    function maskAccount(value) {
        if (value.includes('@')) {
            const [name, domain] = value.split('@');
            return `${name.slice(0, 2)}${'•'.repeat(Math.max(2, name.length - 2))}@${domain}`;
        }
        return value.length > 4 ? `${value.slice(0, 2)}${'•'.repeat(value.length - 4)}${value.slice(-2)}` : value;
    }

    document.getElementById('account-form').addEventListener('submit', event => {
        event.preventDefault();
        const account = accountInput.value.trim();
        if (!account) {
            showFeedback('Masukkan email UNESA atau NIM / NIP terlebih dahulu.', 'error');
            accountInput.focus();
            return;
        }
        if (account.includes('@') && !/^[^\s@]+@unesa\.ac\.id$/i.test(account)) {
            showFeedback('Gunakan alamat email dengan domain @mhs.unesa.ac.id.', 'error');
            accountInput.focus();
            return;
        }
        if (!account.includes('@') && !/^\d{6,}$/.test(account)) {
            showFeedback('NIM / NIP harus berupa angka (minimal 6 digit).', 'error');
            accountInput.focus();
            return;
        }
        document.getElementById('masked-account').textContent = maskAccount(account);
        goToStep(2);
        showFeedback('Layar verifikasi ditampilkan. Sambungkan langkah ini ke layanan pengiriman kode melalui Laravel.', 'info');
    });

    otpInputs.forEach((input, index) => {
        input.addEventListener('input', () => {
            input.value = input.value.replace(/\D/g, '').slice(0, 1);
            if (input.value && index < otpInputs.length - 1) otpInputs[index + 1].focus();
        });
        input.addEventListener('keydown', event => {
            if (event.key === 'Backspace' && !input.value && index > 0) otpInputs[index - 1].focus();
            if (event.key === 'ArrowLeft' && index > 0) otpInputs[index - 1].focus();
            if (event.key === 'ArrowRight' && index < otpInputs.length - 1) otpInputs[index + 1].focus();
        });
        input.addEventListener('paste', event => {
            const pasted = (event.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '').slice(0, 6);
            if (!pasted) return;
            event.preventDefault();
            pasted.split('').forEach((digit, i) => { if (otpInputs[i]) otpInputs[i].value = digit; });
            otpInputs[Math.min(pasted.length, 5)].focus();
        });
    });

    document.getElementById('otp-form').addEventListener('submit', event => {
        event.preventDefault();
        const code = otpInputs.map(input => input.value).join('');
        if (code.length !== 6) {
            showFeedback('Masukkan seluruh 6 digit kode verifikasi.', 'error');
            otpInputs.find(input => !input.value)?.focus();
            return;
        }
        // DEMO FRONT-END: validasi kode sebenarnya harus dilakukan di server Laravel.
        goToStep(3);
    });

    document.getElementById('resend-code').addEventListener('click', () => {
        showFeedback('Tombol kirim ulang siap dihubungkan ke endpoint pengiriman OTP Laravel.', 'info');
    });

    document.querySelectorAll('[data-back="1"]').forEach(button => button.addEventListener('click', () => goToStep(1)));

    document.querySelectorAll('[data-toggle]').forEach(button => {
        button.addEventListener('click', () => {
            const input = document.getElementById(button.dataset.toggle);
            const icon = button.querySelector('i');
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            icon.className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    });

    document.getElementById('password-form').addEventListener('submit', event => {
        event.preventDefault();
        const password = document.getElementById('new-password').value;
        const confirmation = document.getElementById('confirm-password').value;
        if (password.length < 8) {
            showFeedback('Kata sandi harus memiliki minimal 8 karakter.', 'error');
            document.getElementById('new-password').focus();
            return;
        }
        if (password !== confirmation) {
            showFeedback('Konfirmasi kata sandi belum sama.', 'error');
            document.getElementById('confirm-password').focus();
            return;
        }
        // DEMO FRONT-END: jangan menyimpan kata sandi dari JavaScript.
        goToStep(4);
    });
})();
</script>
</body>
</html>
