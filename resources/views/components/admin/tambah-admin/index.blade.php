<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tambah Akun Admin - UNESA Campus Maps</title>
<link href="https://fonts.googleapis.com/css2?family=Jost:wght@600;700&family=Tinos&display=swap" rel="stylesheet">
@vite(['resources/css/tambah-admin.css', 'resources/js/tambah-admin.js'])
<script src="https://cdn.tailwindcss.com/3.4.17"></script>
<script>
tailwind.config = {
  theme: {
    extend: {
      colors: { navy: '#1f3656' },
      fontFamily: {
        jost: ['Jost', 'sans-serif'],
        serif: ['Tinos', '"Times New Roman"', 'serif']
      }
    }
  }
}
</script>
</head>
<body class="font-serif bg-[#f4f6f9] min-h-screen flex items-center justify-center p-4 sm:p-6">

  <main class="kartu-admin w-full max-w-[960px] rounded-[24px] bg-white shadow-[0_12px_45px_rgba(0,0,0,0.12)] overflow-hidden flex flex-col md:flex-row">
    
    <!-- Sisi Kiri: Form Tambah Akun Admin -->
    <section class="w-full md:w-[44%] px-8 py-10 sm:px-11 sm:py-12 flex flex-col justify-center">
      <h1 class="font-jost text-2xl sm:text-[26px] font-bold text-navy">Tambah Akun Admin</h1>

      <form id="form-tambah-admin" method="POST" action="{{ route('admin.users.store') }}" class="mt-6 text-[13px] text-navy space-y-4">
        @csrf

        @if ($errors->any())
          <p class="text-red-600 text-xs font-semibold">{{ $errors->first() }}</p>
        @endif

        <label class="block">Nama
          <input id="admin-nama" name="name" value="{{ old('name') }}" type="text" required autocomplete="name" placeholder="Nama User"
            class="mt-1.5 block h-11 w-full rounded-[10px] border border-navy bg-[#f5f5f5] px-4 text-sm text-black placeholder:text-gray-500 focus:outline-none focus:ring-2 focus:ring-navy/50">
        </label>

        <label class="block">Email
          <input id="admin-email" name="email" value="{{ old('email') }}" type="email" required autocomplete="email" placeholder="Nama@mhs.unesa.ac.id"
            class="mt-1.5 block h-11 w-full rounded-[10px] border border-navy bg-[#f5f5f5] px-4 text-sm text-black placeholder:text-gray-500 focus:outline-none focus:ring-2 focus:ring-navy/50">
        </label>

        <label class="block">Kata Sandi
          <input id="admin-password" name="password" type="password" required minlength="8" autocomplete="new-password" placeholder="Masukan Kata Sandi"
            class="mt-1.5 block h-11 w-full rounded-[10px] border border-navy bg-[#f5f5f5] px-4 text-sm text-black placeholder:text-gray-500 focus:outline-none focus:ring-2 focus:ring-navy/50">
        </label>

        <label class="block">Konfirmasi Kata Sandi
          <input id="admin-password-confirm" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password" placeholder="Konfirmasi Kata Sandi"
            class="mt-1.5 block h-11 w-full rounded-[10px] border border-navy bg-[#f5f5f5] px-4 text-sm text-black placeholder:text-gray-500 focus:outline-none focus:ring-2 focus:ring-navy/50">
        </label>

        <!-- Pesan Error Validasi Client-Side -->
        <p id="password-error" class="hidden text-xs text-red-600 font-semibold">Konfirmasi kata sandi tidak cocok.</p>

        <div class="pt-3">
          <button type="submit" class="h-11 w-full rounded-[10px] bg-navy text-sm font-bold text-white transition hover:bg-[#162943] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2">
            Tambah Akun Admin
          </button>
        </div>
      </form>

      <!-- Tombol Kembali (Sesuaikan route tujuan kembali) -->
      <div class="mt-5 text-center">

        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 text-xs text-gray-500 transition hover:text-navy">
            <span>&larr;</span> kembali
        </a>

      </div>
    </section>

    <!-- Sisi Kanan: Foto Gedung Rektorat UNESA -->
    <section class="bg-rektorat hidden md:block md:w-[56%] min-h-[560px] bg-cover bg-center" aria-label="Gedung Rektorat Universitas Negeri Surabaya"></section>

  </main>

</body>
</html>