<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Verifikasi 2 Langkah</title></head>
<body style="font-family:sans-serif; max-width:320px; margin:40px auto; text-align:center">
    <h1>Verifikasi 2 Langkah</h1>

    @if ($qr)
        <p>Pindai QR code ini dengan Google Authenticator.</p>
        {!! $qr !!}
        <p>Atau masukkan kunci ini:<br><code>{{ $secret }}</code></p>
    @else
        <p>Masukkan kode dari aplikasi, atau satu recovery code.</p>
    @endif

    @error('code') <p style="color:red">{{ $message }}</p> @enderror

    <form method="POST" action="{{ route('2fa.verify') }}">
        @csrf
        <input name="code" autocomplete="one-time-code" placeholder="Kode" required autofocus>
        <button type="submit">Verifikasi</button>
    </form>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <p><button type="submit">Keluar</button></p>
    </form>
</body>
</html>
