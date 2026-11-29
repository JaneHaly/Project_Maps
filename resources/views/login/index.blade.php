<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk (Desktop) — Campus Map UNESA</title>
  
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  
    <!-- Google Fonts & Material Symbols -->
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Jost:wght@500;600;700&family=Source+Code+Pro:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/login.css', 'resources/js/login.js'])
</head>
<body>

    <div class="container-fluid p-0">
        <div class="row g-0 min-vh-100" style="min-height: 1024px;">
      
        <!-- Left Spatial Showcase Panel -->
        <aside class="col-lg-7 d-none d-lg-flex flex-column justify-content-between position-relative overflow-hidden bg-primary-navy p-section">
            <img src="{{ asset('images/login.jpg') }}" alt="Gedung Perpustakaan Pusat Universitas Negeri Surabaya" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover">
            <div class="position-absolute top-0 start-0 w-100 h-100 hero-gradient-overlay" aria-hidden="true"></div>

            <!-- Top Brand Mark -->
                <header class="position-relative z-1 d-flex align-items-center gap-3">
                    <div class="position-relative d-inline-flex align-items-center justify-content-center rounded-app-md bg-white text-primary-navy shadow" style="width: 44px; height: 44px;">
                        <span class="material-symbols-outlined" style="font-size: 24px;" aria-hidden="true">map</span>
                        <span class="position-absolute rounded-circle bg-unesa-gold border border-2 border-primary-navy" style="width: 12px; height: 12px; top: -4px; right: -4px;" aria-hidden="true"></span>
                    </div>
                    <div class="d-flex flex-column">
                        <span class="font-headline text-headline-md text-white">Campus Map UNESA</span>
                        <span class="font-label text-label-sm text-white text-opacity-75">Universitas Negeri Surabaya</span>
                    </div>
                </header>

                <!-- Bottom Editorial & Spatial Preview -->
                <div class="position-relative z-1 d-flex flex-column gap-4" style="max-width: 576px;">
                    <div class="d-flex flex-column gap-3">
                        <h2 class="font-headline text-display-lg text-white mb-0">Navigasi Kampus Lebih Mudah</h2>
                        <p class="font-body text-body-md text-white text-opacity-75 mb-0" style="max-width: 65ch;">Temukan gedung fakultas, perpustakaan, fasilitas parkir, dan rute tercepat di area Ketintang dan Lidah Wetan dalam satu peta interaktif.</p>
                    </div>
                </div>

                <!-- Floating Spatial Landmark Pill -->
                <div class="d-inline-flex align-items-center justify-content-between gap-3 p-3 rounded-app-lg bg-app-surface-translucent border-app shadow-lg" style="max-width: 448px;">
                    <div class="d-flex align-items-center gap-3">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-app-md bg-app-surface-variant text-app-primary" style="width: 40px; height: 40px;">
                            <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">local_library</span>
                        </div>
                        <div class="d-flex flex-column">
                            <span class="font-title text-title-md text-app-on-surface">Perpustakaan Pusat</span>
                            <span class="font-body text-body-sm text-app-on-surface-variant">Kampus Ketintang • Wi-Fi &amp; Parkir</span>
                        </div>
                    </div>
                    <span class="font-mono-code text-mono-sm text-app-primary">4 mnt</span>
                </div>
            </div>
        </aside>

      <!-- Right Auth Form Column -->
      <div class="col-12 col-lg-5 d-flex flex-column justify-content-between p-4 p-lg-5">
        
        <!-- Top Utility Bar -->
        <header class="d-flex align-items-center justify-content-between justify-content-lg-end">
          <div class="d-flex align-items-center gap-2 d-lg-none">
            <div class="d-inline-flex align-items-center justify-content-center rounded-app-md bg-app-primary text-app-on-primary" style="width: 36px; height: 36px;">
              <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">map</span>
            </div>
            <span class="font-headline text-headline-md text-app-on-surface">Campus Map UNESA</span>
          </div>

          <button id="theme-toggle" type="button" aria-label="Ubah tema tampilan" class="btn btn-theme-toggle rounded-circle d-inline-flex align-items-center justify-content-center p-0 shadow-sm transition-state focus-ring-blue">
            <span id="theme-icon" class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">dark_mode</span>
          </button>
        </header>

        <!-- Centered Auth Card -->
        <main class="flex-grow-1 d-flex align-items-center justify-content-center py-4">
          <article class="w-100 rounded-app-xl bg-app-surface border-app p-section shadow-lg d-flex flex-column gap-4" style="max-width: 448px;">
            
            <header class="d-flex flex-column gap-1">
              <h1 class="font-headline text-headline-lg text-app-on-surface mb-0">
                Masuk ke Akun
              </h1>
              <p class="font-body text-body-md text-app-on-surface-variant mb-0">
                Simpan gedung favorit dan akses riwayat rute kampus Anda.
              </p>
            </header>

            <form id="login-form" class="d-flex flex-column gap-3" novalidate>
              
              <!-- Email / NIM Input -->
              <div class="d-flex flex-column gap-1">
                <label for="identifier" class="font-label text-label-sm text-app-on-surface">
                  Email atau NIM / NIP
                </label>
                <div class="position-relative d-flex align-items-center">
                  <span class="material-symbols-outlined text-app-on-surface-variant position-absolute pe-none" style="font-size: 18px; left: 12px;" aria-hidden="true">mail</span>
                  <input id="identifier" name="identifier" type="text" autocomplete="username" placeholder="nama@unesa.ac.id" class="form-control form-control-unesa w-100">
                </div>
              </div>

              <!-- Password Input with Reveal -->
              <div class="d-flex flex-column gap-1">
                <label for="password" class="font-label text-label-sm text-app-on-surface">
                  Kata Sandi
                </label>
                <div class="position-relative d-flex align-items-center">
                  <span class="material-symbols-outlined text-app-on-surface-variant position-absolute pe-none" style="font-size: 18px; left: 12px;" aria-hidden="true">lock</span>
                  <input id="password" name="password" type="password" autocomplete="current-password" placeholder="Masukkan kata sandi" class="form-control form-control-unesa w-100" style="padding-right: 42px;">
                  <button id="toggle-password" type="button" aria-label="Tampilkan kata sandi" class="btn border-0 position-absolute d-inline-flex align-items-center justify-content-center p-0 rounded-app-sm text-app-on-surface-variant focus-ring-blue" style="right: 10px; width: 32px; height: 32px;">
                    <span id="password-eye-icon" class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">visibility</span>
                  </button>
                </div>
              </div>

              <!-- Remember & Forgot Password -->
              <div class="d-flex align-items-center justify-content-between gap-2 my-1">
                <label class="d-inline-flex align-items-center gap-2 user-select-none mb-0" style="cursor: pointer;">
                  <input id="remember" type="checkbox" class="form-check-input form-check-input-unesa mt-0">
                  <span class="font-body text-body-sm text-app-on-surface-variant">
                    Ingat saya
                  </span>
                </label>
                <a href="#lupa-sandi" class="font-label text-label-sm text-app-primary text-decoration-none focus-ring-blue rounded-app-sm">
                  Lupa kata sandi?
                </a>
              </div>

              <!-- Inline Feedback Banner (hidden by default) -->
              <p id="form-status" role="status" aria-live="polite" class="d-none font-body text-body-sm px-3 py-2 rounded-app-md mb-0"></p>

              <!-- Primary Sign-In Action -->
              <button type="submit" class="btn btn-unesa-primary w-100 d-inline-flex align-items-center justify-content-center gap-2 shadow-sm focus-ring-blue">
                <span class="font-label text-label-lg">Masuk ke Peta Kampus</span>
              </button>
            </form>

            <!-- Divider -->
            <div class="d-flex align-items-center gap-3">
              <span class="flex-grow-1 bg-divider" aria-hidden="true"></span>
              <span class="font-label text-label-sm text-app-on-surface-variant">atau</span>
              <span class="flex-grow-1 bg-divider" aria-hidden="true"></span>
            </div>

            <!-- SSO & Guest Alternatives -->
            <div class="d-flex flex-column gap-2">
              <button type="button" class="btn btn-unesa-sso w-100 d-inline-flex align-items-center justify-content-center gap-2 focus-ring-blue">
                <span class="material-symbols-outlined text-app-primary" style="font-size: 18px;" aria-hidden="true">school</span>
                <span class="font-label text-label-lg">Masuk dengan SSO UNESA</span>
              </button>

              <button type="button" class="btn btn-unesa-guest w-100 d-inline-flex align-items-center justify-content-center gap-1 focus-ring-blue">
                <span class="font-label text-label-sm">Lanjutkan sebagai Tamu</span>
                <span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">arrow_forward</span>
              </button>
            </div>
          </article>
        </main>

        <!-- Subtle Institutional Footer -->
        <footer class="text-center py-2">
          <p class="font-body text-body-sm text-app-on-surface-variant mb-0">
            Universitas Negeri Surabaya • Ketintang &amp; Lidah Wetan
          </p>
        </footer>
      </div>
    </div>
  </div>

  <!-- Bootstrap 5.3 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>