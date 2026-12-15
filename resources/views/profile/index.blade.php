<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Peta Kampus</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>


<body class="bg-slate-100 text-slate-800">

<div class="min-h-screen w-full">

    <!-- MAIN CONTENT -->
    <main class="mx-auto w-full max-w-[1400px] px-4 py-6 sm:px-6 md:py-10 lg:px-10">

        <div class="mx-auto w-full max-w-[1100px] overflow-visible rounded-xl bg-white shadow-sm">

            <!-- BANNER PROFILE -->
            <section
                class="relative flex min-h-[280px] justify-center bg-cover bg-center text-white md:min-h-[340px]"
                id="profileHero"
                style="background-image: linear-gradient(rgba(10,30,55,0.30), rgba(10,30,55,0.40)), url('/images/banner-unesa.jpg');">

                <h1 class="absolute left-5 top-5 text-[22px] font-bold md:left-[30px] md:top-[25px] md:text-[25px]">
                    
                </h1>

                <div class="hero-content absolute bottom-[-175px] left-1/2 z-10 flex w-full -translate-x-1/2 flex-col items-center gap-3 text-center transition-all duration-500">

                    <div class="flex h-[90px] w-[90px] shrink-0 items-center justify-center rounded-full border-4 border-white bg-[#e2eaf5] text-[35px] font-bold text-[#17365d] md:h-[110px] md:w-[110px] md:text-[42px]">
                        {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                    </div>

                    <div class="hero-identity">
                        <h2 class="mb-2 text-[21px] font-bold text-slate-800 md:text-[25px]">
                            {{ $user->name }}
                        </h2>

                        <p class="break-words text-[13px] text-slate-500 md:text-sm">
                            {{ $user->email }}
                        </p>

                        <span class="mt-2 inline-block rounded-full bg-blue-100 px-3.5 py-2 text-xs font-bold text-[#315a91]">
                            {{ ucfirst($user->role ?? 'User') }}
                        </span>
                    </div>

                </div>
            </section>



        <!-- INFORMASI PROFILE -->
        
<div class="profile-details px-[18px] pb-6 pt-[190px] md:px-8 md:pb-8">

    <h3 class="mb-[18px] mt-7 text-lg font-bold text-slate-800">
        Informasi Akun
    </h3>

    <div class="grid grid-cols-1 gap-[18px] md:grid-cols-2">

        <div class="rounded-[10px] border border-slate-100 bg-slate-50 p-5">
            <label class="mb-2.5 block text-xs text-slate-500">
                Nama Lengkap
            </label>

            <p class="break-words text-[15px] font-semibold text-slate-800">
                {{ $user->name }}
            </p>
        </div>

        <div class="rounded-[10px] border border-slate-100 bg-slate-50 p-5">
            <label class="mb-2.5 block text-xs text-slate-500">
                Email
            </label>

            <p class="break-words text-[15px] font-semibold text-slate-800">
                {{ $user->email }}
            </p>
        </div>

        <div class="rounded-[10px] border border-slate-100 bg-slate-50 p-5">
            <label class="mb-2.5 block text-xs text-slate-500">
                Role Pengguna
            </label>

            <p class="break-words text-[15px] font-semibold text-slate-800">
                {{ ucfirst($user->role ?? 'User') }}
            </p>
        </div>

        <div class="rounded-[10px] border border-slate-100 bg-slate-50 p-5">
            <label class="mb-2.5 block text-xs text-slate-500">
                Tanggal Bergabung
            </label>

            <p class="break-words text-[15px] font-semibold text-slate-800">
                {{ $user->created_at?->format('d F Y') ?? '-' }}
            </p>
        </div>

    </div>
</div>

            

@if (session('status'))
    <div class="mb-[18px] rounded-lg bg-green-100 p-3 text-sm text-green-800">
        {{ session('status') }}
    </div>
@endif

@if ($errors->any())
    <div class="mb-[18px] rounded-lg bg-red-100 p-3 text-sm text-red-800">
        {{ $errors->first() }}
    </div>
@endif


<!-- FORM EDIT PROFIL -->
<div
    class="mt-5 hidden rounded-[10px] bg-slate-50 p-[22px]"
    id="editForm"
>

    <h3 class="mb-[18px] text-lg font-bold text-slate-800">
        Edit Informasi Profil
    </h3>

    <form method="POST" action="{{ route('profile.update') }}">
        @csrf
        @method('PUT')

        <label
            for="name"
            class="mb-2 block text-sm font-bold text-slate-700"
        >
            Nama Lengkap
        </label>

        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $user->name) }}"
            maxlength="255"
            required
            class="mb-[15px] w-full rounded-lg border border-slate-300 bg-white p-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
        >

        <div class="flex flex-wrap gap-2">

            <button
                type="submit"
                class="rounded-lg bg-green-700 px-5 py-[11px] text-sm text-white transition hover:bg-green-800"
            >
                Simpan Perubahan
            </button>

            <button
                type="button"
                class="rounded-lg bg-slate-500 px-5 py-[11px] text-sm text-white transition hover:bg-slate-600"
                onclick="toggleEdit()"
            >
                Batal
            </button>

        </div>
    </form>

</div>



<!-- TOMBOL EDIT DAN KEMBALI -->
<div class="mt-8 flex flex-col items-center gap-5">

    <button
        type="button"
        class="rounded-lg bg-[#315a91] px-8 py-3 text-sm font-semibold text-white transition hover:bg-[#244675]"
        onclick="toggleEdit()"
    >
        Edit Profil
    </button>

    <!-- TOMBOL LOGOUT -->
    <form method="POST" action="{{ route('logout') }}">
        @csrf

        <button
            type="submit"
            class="rounded-lg bg-red-600 px-8 py-3 text-sm font-semibold text-white transition hover:bg-red-700"
        >
            Logout
        </button>
    </form>

    
    @if ($user->role === 'admin')
        <a
            href="{{ route('admin.dashboard') }}"
            class="text-center text-sm font-bold text-[#315a91] hover:underline"
        >
            ← Kembali ke Dashboard Admin
        </a>
    @else
        <a
            href="{{ route('map') }}"
            class="text-center text-sm font-bold text-[#315a91] hover:underline"
        >
            ← Kembali ke map Kampus
        </a>
    @endif

</div>




        </div>
    </div>
    </main>

</div>

     



<script>
    // TOMBOL EDIT PROFIL
    function toggleEdit() {
        const form = document.getElementById('editForm');
        form.classList.toggle('hidden');
    }
</script>

</body>
</html>


