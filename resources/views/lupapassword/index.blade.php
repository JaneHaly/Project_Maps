<!DOCTYPE html>
<html lang="en">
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
    <div class="judul">
        <h2>KAMPUS MAP UNESA</h2>
        <p>Pemulihan Akun</p>
    </div>

    <div class="intro">
        <h2>Temukan akun Anda</h2>
        <p>Masukkan email mahasiswa UNESA untuk memulihkan akses akun.</p>
    </div>

    <div class="email-section">
        <h4>Email Mahasiswa </h4>
        <div class="email-row">
            <input type="text" name="email" id="email" 
            class="form-control" placeholder="nama@mhs.unesa.ac.id" >
            <button type="button" class="btn-send">Kirim</button>
        </div>    
    </div>

    <div class="otp-section">
        <h4>Kode verifikasi</h4>

        <div class="otp-group">

        <input type="text" maxlength="1" inputmode="numeric"
            class="form-control text-center otp-box"
            autocomplete="one-time-code" aria-label="Digit 1">

        <input type="text" maxlength="1" inputmode="numeric"
            class="form-control text-center otp-box" aria-label="Digit 2">

        <input type="text" maxlength="1" inputmode="numeric"
            class="form-control text-center otp-box" aria-label="Digit 3">

        <input type="text" maxlength="1" inputmode="numeric"
            class="form-control text-center otp-box" aria-label="Digit 4">

        <input type="text" maxlength="1" inputmode="numeric"
            class="form-control text-center otp-box" aria-label="Digit 5">

        <input type="text" maxlength="1" inputmode="numeric"
            class="form-control text-center otp-box" aria-label="Digit 6">
        </div>

        <button type="button" class="btn-verify"> 
            Verifikasi kode
        </button>
    </div>

    <div class="resend-section">
        <p>Belum menerima kode? <a href="#">Kirim ulang</a></p>
    </div>

    <div class="back-login">
        <a href="{{ route('login') }}" class="btn-back">
        <i class="bi bi-arrow-left"></i>
        Kembali ke Halaman Login
        </a>

    </div>
    
    
    
</main>
</body>
</html>
