<!DOCTYPE html>
<html lang="id">
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IE0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <script src="{{ asset('js/lupapassword.js') }}" defer></script>
    <link rel="stylesheet" href="{{ asset('css/lupapassword.css') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemulihan Akun</title>
    
</head>
<body>
    <main class="reset-container">
                @if(session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif
    <div class="judul">
        <h2>KAMPUS MAP UNESA</h2>
        <p>Pemulihan Akun</p>
    </div>

    <div class="intro">
        <h2>Temukan akun Anda</h2>
        <p>Masukkan email mahasiswa UNESA untuk memulihkan akses akun.</p>
    </div>

    <div class="email-section">
        <h4>Email Mahasiswa</h4>

        <form method="POST"
            action="{{ route('password.send-otp') }}"
            id="email-form">

            @csrf

            <div class="email-row">

                <input
                    type="email"
                    name="email"
                    id="email"
                    class="form-control"
                    placeholder="nama@mhs.unesa.ac.id"
                    value="{{ old('email', session('password_reset_email')) }}"
                    required
                >

                <button type="submit" class="btn-send">
                    Kirim
                </button>

            </div>
        </form>
    </div>


    @if(session('password_reset_email'))

    <div class="otp-section">

        <h4>Kode Verifikasi</h4>

        <p>
            Masukkan enam digit kode yang dikirim ke email Anda.
        </p>

        <form method="POST"
            action="{{ route('password.verify-otp') }}"
            id="otp-form"
            novalidate>

            @csrf

            <input type="hidden" name="otp" id="otp-value">

            <div class="otp-group">

                <input type="text" maxlength="1" inputmode="numeric" class="form-control otp-box">
                <input type="text" maxlength="1" inputmode="numeric" class="form-control otp-box">
                <input type="text" maxlength="1" inputmode="numeric" class="form-control otp-box">
                <input type="text" maxlength="1" inputmode="numeric" class="form-control otp-box">
                <input type="text" maxlength="1" inputmode="numeric" class="form-control otp-box">
                <input type="text" maxlength="1" inputmode="numeric" class="form-control otp-box">

            </div>

            <div id="otp-feedback"></div>

            <button type="submit" class="btn-verify">
                Verifikasi Kode
            </button>

        </form>

        <div class="resend-section">
            <p> Belum menerima kode?

                <button type="submit" form="email-form" class="btn btn-link p-0">
                    Kirim ulang
                </button>
            </p>
        </div>

    </div>

    @endif

    <div class="back-login">
        <a href="{{ route('login') }}" class="btn-back">
        <i class="bi bi-arrow-left"></i>
        Kembali ke Halaman Login
        </a>

    </div>
    
    
    
</main>
</body>
</html>
