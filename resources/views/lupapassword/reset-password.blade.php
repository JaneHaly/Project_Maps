
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ubah Password - Campus Map UNESA</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/resetpassword.css') }}">
    <script src="{{ asset('js/resetpassword.js') }}" defer></script>
</head>

<body>

    <main class="reset-container">

        <div class="judul">
            <h1>Ubah Password</h1>
            <p>Password baru untuk akun Campus Map UNESA</p>
        </div>

        <div class="intro">
            <h2>Buat Password Baru</h2>
            <p> Silakan buat password baru untuk mengamankan akun Anda. </p>
        </div>

        
<form id="reset-password-form"
    Method="POST"
    action="{{ route('password.update') }}">

    @csrf
    

    <div class="password-section">

        <div class="mb-3">
            <label for="password" class="form-label">
                Password Baru
            </label>

            <div class="password-input-wrap">
                <input type="password" name="password" id="password" class="form-control"
                    placeholder="Masukkan password baru" minlength="6" autocomplete="new-password" required>

                <button
                    type="button"
                    class="toggle-password"
                    data-target="password">
                    Lihat
                </button>
            </div>

            <small>
                Minimal 6 karakter dan harus menyertakan angka.
            </small>
        </div>

        <div class="mb-3">
            <label for="password_confirmation" class="form-label">
                Konfirmasi Password Baru
            </label>

            <div class="password-input-wrap">
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control"
                    placeholder="Masukkan ulang password baru" minlength="6" autocomplete="new-password" required>

                <button type="button" class="toggle-password" data-target="password_confirmation">
                    Lihat
                </button>
            </div>
        </div>

        <div
            id="password-feedback"
            class="password-feedback"
            role="status"
            aria-live="polite">
        </div>

        <button type="submit" class="btn-ubah">
            Ubah Password
        </button>

    </div>

</form>


        <div class="back-login">
            <a href="{{ route('login') }}">
                Kembali ke Halaman Login
            </a>
        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
