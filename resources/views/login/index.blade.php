<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>UNESA Campus Maps</title>
<link href="https://fonts.googleapis.com/css2?family=Jost:wght@600;700&family=Tinos&display=swap" rel="stylesheet">
@vite(['resources/css/login.css', 'resources/js/login.js'])
<script src="https://cdn.tailwindcss.com/3.4.17"></script>
<script>tailwind.config={theme:{extend:{colors:{navy:'#1f3656'},fontFamily:{jost:['Jost','sans-serif'],serif:['Tinos','"Times New Roman"','serif']}}}}</script>
</head>
<body class="font-serif bg-black">

<!-- LAYER BACKGROUND FIXED (Transisi fade mulus tanpa bergeser) -->
<div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
  <div class="bg-before absolute inset-0 bg-cover bg-center"></div>
  <div id="bg-after" class="bg-after absolute inset-0 bg-cover bg-center opacity-0 transition-opacity duration-1000 ease-in-out"></div>
</div>

<!-- HALAMAN 1: Landing (Desktop) -->
<main id="landing" class="relative min-h-screen text-white">
  <header class="flex items-center justify-between gap-4 px-6 pt-[52px] lg:pl-[73px] lg:pr-[111px]">
    <div class="flex items-center gap-[9px]">
      <svg class="h-[60px] w-[60px] shrink-0" viewBox="0 0 60 60" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round" stroke-linecap="round" aria-hidden="true">
        <rect x="1" y="1" width="58" height="58" rx="14" stroke-width="2"/>
        <path d="M25 15 13 20v27l12-5 12 5 11-5V32M25 15v27M37 38v9"/>
        <path d="M39 33s-8-7-8-14a8 8 0 0 1 16 0c0 7-8 14-8 14Z"/><circle cx="39" cy="19" r="2"/>
      </svg>
      <div><p class="font-jost text-base font-bold leading-tight">UNESA CAMPUS MAPS</p><p class="text-xs">Universitas Negeri Surabaya</p></div>
    </div>
    <div class="flex items-center gap-3">
      <button id="btn-to-register" type="button" class="h-[52px] px-5 shrink-0 rounded-full border border-white/70 text-base transition hover:bg-white hover:text-navy focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2">Daftar</button>
      <button id="btn-login" type="button" class="h-[52px] w-[83px] shrink-0 rounded-full border border-white text-lg transition hover:bg-white hover:text-navy focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2">Log In</button>
    </div>
  </header>
  <h1 class="absolute left-1/2 top-[55%] w-full max-w-[420px] -translate-x-1/2 -translate-y-1/2 px-4 text-center font-jost text-4xl font-bold leading-none sm:text-[50px]">UNESA CAMPUS MAPS</h1>
  <div class="absolute inset-x-6 bottom-8 lg:left-[60px] lg:bottom-[58px]">
    <h2 class="font-jost text-2xl font-semibold lg:text-[32px]">Navigasi Kampus jadi Lebih Mudah</h2>
    <p class="mt-2 max-w-[590px] text-base leading-5">Temukan gedung fakultas, perpustakaan, fasilitas parkir, dan rute tercepat di area Ketintang dan Lidah Wetan dalam satu peta interaktif</p>
  </div>
</main>

<!-- HALAMAN 2: Auth (Berisi Panel Login & Panel Register) -->
<main id="auth" class="hidden overflow-x-hidden min-h-screen flex-col md:flex-row">
  <!-- Sisi Kiri (Sama untuk Login & Register) -->
  <section class="relative min-h-[340px] md:min-h-screen text-white md:w-2/3">
    <div class="px-6 pt-[52px] md:pl-[73px]">
      <button type="button" class="btn-kembali text-left focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2" aria-label="Kembali ke beranda">
        <div class="flex items-center gap-[9px]">
          <svg class="h-[60px] w-[60px] shrink-0" viewBox="0 0 60 60" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round" stroke-linecap="round" aria-hidden="true">
            <rect x="1" y="1" width="58" height="58" rx="14" stroke-width="2"/>
            <path d="M25 15 13 20v27l12-5 12 5 11-5V32M25 15v27M37 38v9"/>
            <path d="M39 33s-8-7-8-14a8 8 0 0 1 16 0c0 7-8 14-8 14Z"/><circle cx="39" cy="19" r="2"/>
          </svg>
          <div><p class="font-jost text-base font-bold leading-tight">UNESA CAMPUS MAPS</p><p class="text-xs">Universitas Negeri Surabaya</p></div>
        </div>
      </button>
    </div>
    <div class="absolute inset-x-6 bottom-8 md:left-[60px] md:bottom-[58px]">
      <h2 class="font-jost text-2xl font-semibold lg:text-[32px]">Navigasi Kampus jadi Lebih Mudah</h2>
      <p class="mt-2 max-w-[590px] text-base leading-5">Temukan gedung fakultas, perpustakaan, fasilitas parkir, dan rute tercepat di area Ketintang dan Lidah Wetan dalam satu peta interaktif</p>
    </div>
  </section>

  <!-- Sisi Kanan: PANEL LOGIN -->
  <section id="panel-login" class="panel-masuk flex items-center justify-center bg-[#fff9f9] px-4 py-8 md:w-1/3">
    <div class="w-full max-w-[345px] rounded-[22px] bg-white px-[30px] py-8 shadow-[0_0_40px_rgba(0,0,0,0.18)] md:min-h-[574px]">
      <!-- Tombol Kembali di atas panel -->
      <button type="button" class="btn-kembali mb-4 inline-flex items-center gap-1.5 text-xs font-semibold text-gray-500 transition hover:text-navy">
        <span>&larr;</span> Kembali ke Beranda
      </button>

      <h2 class="px-1.5 font-jost text-2xl font-semibold text-navy">Masuk Akun</h2>
      <p class="mt-1 px-1.5 text-[13px] text-gray-500">Simpan gedung favorit dan riwayat rute kampus Anda.</p>
      
      <form id="form-login" method="POST" action="{{ route('login.attempt') }}" class="mt-5 text-[13px] text-navy">
        @csrf
        @error('email')
          <p class="text-red-500 text-sm">{{ $message }}</p>
        @enderror
        <label class="block">Email
          <input id="email" name="email" value="{{ old('email') }}" type="email" required autocomplete="email" placeholder="Nama@mhs.unesa.ac.id" class="mt-1 block h-11 w-full rounded-[10px] border border-navy bg-[#f5f5f5] px-4 text-sm text-black placeholder:text-gray-600 focus:outline-none focus:ring-2 focus:ring-navy/50">
        </label>
        <label class="mt-4 block">Kata Sandi
          <input name="password" type="password" required autocomplete="current-password" placeholder="Masukan Kata Sandi" class="mt-1 block h-11 w-full rounded-[10px] border border-navy bg-[#f5f5f5] px-4 text-sm text-black placeholder:text-gray-600 focus:outline-none focus:ring-2 focus:ring-navy/50">
        </label>
        <div class="mt-3 text-right"><a href="{{ route('password.forgot') }}" class="text-[10px] hover:underline">Lupa Kata Sandi?</a></div>
        <button type="submit" class="mt-2 h-11 w-full rounded-[10px] bg-navy font-bold text-white hover:bg-[#162943] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2">Masuk ke Peta Kampus</button>
      </form>

      <div class="my-4 flex items-center gap-2 text-[11px] text-gray-500">
        <span class="h-px flex-1 bg-gray-400"></span>Atau<span class="h-px flex-1 bg-gray-400"></span>
      </div>
      <button type="button" class="h-11 w-full rounded-[10px] border border-navy bg-[#f5f5f5] text-[13px] font-bold text-navy hover:bg-gray-200 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2">Masuk dengan SSO UNESA</button>
      
      <!-- Navigasi ke Register & Tamu -->
      <p class="mt-5 text-center text-[11px] text-gray-600">
        Belum punya akun? <button type="button" id="switch-to-register" class="font-bold text-navy hover:underline">Daftar di sini</button>
      </p>
      <a href="#" class="mt-2 block text-center text-[11px] text-gray-500 hover:text-navy">Lanjutkan sebagai Tamu &rarr;</a>
    </div>
  </section>

  <!-- Sisi Kanan: PANEL REGISTER -->
  <section id="panel-register" class="panel-masuk hidden items-center justify-center bg-[#fff9f9] px-4 py-8 md:w-1/3 md:min-w-[380px]">
    <div class="w-full max-w-[345px] rounded-[22px] bg-white px-[30px] py-8 shadow-[0_0_40px_rgba(0,0,0,0.18)] lg:min-h-[574px]">
      <!-- Tombol Kembali di atas panel -->
      <button type="button" class="btn-kembali mb-4 inline-flex items-center gap-1.5 text-xs font-semibold text-gray-500 transition hover:text-navy">
        <span>&larr;</span> Kembali ke Beranda
      </button>

      <h2 class="px-1.5 font-jost text-2xl font-semibold text-navy">Daftar Akun</h2>
      <p class="mt-1 px-1.5 text-[13px] text-gray-500">Buat akun baru untuk akses penuh fitur peta kampus.</p>
      
      <form id="form-register" method="POST" action="{{ route('register.store') }}" class="mt-5 text-[13px] text-navy">
          @csrf
          @if ($errors->any())
            <p class="mb-3 text-red-500">{{ $errors->first() }}</p>
          @endif
        <label class="block">Nama Lengkap
          <input id="reg-nama" name="name" value="{{ old('name') }}" type="text" required autocomplete="name" placeholder="Nama Mahasiswa / Dosen" class="mt-1 block h-11 w-full rounded-[10px] border border-navy bg-[#f5f5f5] px-4 text-sm text-black placeholder:text-gray-600 focus:outline-none focus:ring-2 focus:ring-navy/50">
        </label>
        <label class="mt-3 block">Email UNESA
          <input name="email" value="{{ old('email') }}" type="email" required autocomplete="email" placeholder="Nama@mhs.unesa.ac.id" class="mt-1 block h-11 w-full rounded-[10px] border border-navy bg-[#f5f5f5] px-4 text-sm text-black placeholder:text-gray-600 focus:outline-none focus:ring-2 focus:ring-navy/50">
        </label>
        <label class="mt-3 block">Kata Sandi
          <input name="password" type="password" required autocomplete="new-password" placeholder="Minimal 8 karakter" class="mt-1 block h-11 w-full rounded-[10px] border border-navy bg-[#f5f5f5] px-4 text-sm text-black placeholder:text-gray-600 focus:outline-none focus:ring-2 focus:ring-navy/50">
        </label>
        <button type="submit" class="mt-5 h-11 w-full rounded-[10px] bg-navy font-bold text-white hover:bg-[#162943] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2">Buat Akun</button>
      </form>

      <!-- Navigasi kembali ke Login -->
      <p class="mt-5 text-center text-[11px] text-gray-600">
        Sudah punya akun? <button type="button" id="switch-to-login" class="font-bold text-navy hover:underline">Masuk di sini</button>
      </p>
      <a href="#" class="mt-2 block text-center text-[11px] text-gray-500 hover:text-navy">Lanjutkan sebagai Tamu &rarr;</a>
    </div>
  </section>
</main>

@if ($errors->any())
<script>
  document.addEventListener('DOMContentLoaded', () =>
    document.getElementById(@json(old('name') !== null ? 'btn-to-register' : 'btn-login')).click());
</script>
@endif

</body>
</html>