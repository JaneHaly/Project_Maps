
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Peta Kampus</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f3f6fa;
            color: #263445;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            background: #17365d;
            color: white;
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
        }

        .logo {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 40px;
            padding-left: 10px;
        }

        .menu-title {
            font-size: 11px;
            color: #a9bdd4;
            margin: 10px 10px 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .menu a {
            display: block;
            padding: 13px 15px;
            margin-bottom: 8px;
            border-radius: 8px;
            color: #dce7f5;
            text-decoration: none;
            font-size: 14px;
            transition: 0.2s;
        }

        .menu a:hover,
        .menu a.active {
            background: #315a91;
            color: white;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 25px;
            border-top: 1px solid #355477;
        }

        .logout-button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background: #315a91;
            color: white;
            cursor: pointer;
            font-size: 14px;
        }

        .logout-button:hover {
            background: #426fa9;
        }

        /* MAIN CONTENT */
        .main-content {
            flex: 1;
            padding: 40px;
        }

        .page-title {
            margin-bottom: 28px;
        }

        .page-title h1 {
            font-size: 28px;
            margin-bottom: 8px;
        }

        .page-title p {
            color: #718096;
            font-size: 14px;
        }

        .profile-card {
            background: white;
            max-width: 950px;
            border-radius: 14px;
            padding: 32px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.05);
        }

        .profile-header {
            display: flex;
            align-items: center;
            gap: 22px;
            padding-bottom: 28px;
            border-bottom: 1px solid #e8edf3;
        }

        .profile-avatar {
            width: 95px;
            height: 95px;
            border-radius: 50%;
            background: #dce8f5;
            color: #315a91;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 34px;
            font-weight: bold;
            flex-shrink: 0;
        }

        .profile-header h2 {
            font-size: 23px;
            margin-bottom: 8px;
        }

        .profile-header p {
            color: #718096;
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .role-badge {
            display: inline-block;
            margin-top: 12px;
            padding: 7px 14px;
            background: #e5efff;
            color: #315a91;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .section-title {
            margin: 28px 0 18px;
            font-size: 18px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .info-item {
            padding: 20px;
            background: #f7f9fc;
            border-radius: 10px;
            border: 1px solid #edf1f6;
        }

        .info-item label {
            display: block;
            color: #718096;
            font-size: 12px;
            margin-bottom: 10px;
        }

        .info-item p {
            font-size: 15px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .back-link {
            display: inline-block;
            margin-top: 28px;
            color: #315a91;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        /* RESPONSIVE */
        @media (max-width: 700px) {
            .layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                padding: 20px;
            }

            .logo {
                margin-bottom: 20px;
            }

            .menu-title {
                margin-top: 5px;
            }

            .sidebar-bottom {
                margin-top: 15px;
            }

            .main-content {
                padding: 25px 18px;
            }

            .profile-card {
                padding: 22px;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 400px) {
            .profile-header {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        
.edit-button {
    margin-top: 25px;
    padding: 12px 22px;
    background: #315a91;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 14px;
}

.edit-button:hover {
    background: #244675;
}

.edit-form {
    display: none;
    margin-top: 20px;
    padding: 22px;
    background: #f7f9fc;
    border-radius: 10px;
}

.edit-form.show {
    display: block;
}

.edit-form label {
    display: block;
    margin-bottom: 8px;
    font-size: 14px;
    font-weight: bold;
}

.edit-form input {
    width: 100%;
    padding: 12px;
    border: 1px solid #dce3ec;
    border-radius: 7px;
    margin-bottom: 15px;
}

.save-button {
    padding: 11px 20px;
    background: #198754;
    color: white;
    border: none;
    border-radius: 7px;
    cursor: pointer;
}

.cancel-button {
    padding: 11px 20px;
    background: #718096;
    color: white;
    border: none;
    border-radius: 7px;
    cursor: pointer;
}

.status-message {
    padding: 12px;
    margin-bottom: 18px;
    background: #d1e7dd;
    color: #0f5132;
    border-radius: 7px;
}

/* BANNER PROFILE */
.main-content {
    padding: 32px;
}

.profile-card {
    max-width: 1100px;
    padding: 0;
    overflow: hidden;
}

.profile-hero {
    position: relative;
    min-height: 340px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;

    background-image:
        linear-gradient(
            rgba(10, 30, 55, 0.45),
            rgba(10, 30, 55, 0.55)
        ),
        url('/images/gedung-kampus.webp'); 

    background-size: cover;
    background-position: center 55%;
    transition: min-height 0.4s ease;
}

.hero-title {
    position: absolute;
    top: 25px;
    left: 30px;
    font-size: 25px;
}

.hero-content {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    gap: 12px;
    transition: all 0.4s ease;
}

.profile-hero .profile-avatar {
    width: 110px;
    height: 110px;
    border: 4px solid white;
    background: #e2eaf5;
    color: #17365d;
    font-size: 42px;
}

.hero-identity h2 {
    font-size: 25px;
    margin-bottom: 8px;
}

.hero-identity p {
    color: white;
}

.profile-hero.scrolled {
    min-height: 160px;
}

.profile-hero.scrolled .hero-content {
    flex-direction: row;
    text-align: left;
    padding: 20px 35px;
    width: 100%;
}

.profile-hero.scrolled .profile-avatar {
    width: 75px;
    height: 75px;
    font-size: 28px;
}

.profile-details {
    padding: 5px 32px 32px;
}

/* TAMPILAN HP */
@media (max-width: 700px) {
    .main-content {
        padding: 18px;
    }

    .profile-hero {
        min-height: 300px;
    }

    .profile-hero.scrolled {
        min-height: 130px;
    }

    .profile-hero.scrolled .hero-content {
        padding: 15px;
        gap: 12px;
    }

    .profile-hero.scrolled .profile-avatar {
        width: 60px;
        height: 60px;
        font-size: 23px;
    }

    .hero-identity h2 {
        font-size: 18px;
    }

    .profile-details {
        padding: 5px 18px 25px;
    }
}

    </style>
</head>

<body>

<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="logo">
            PETA KAMPUS
        </div>

        <p class="menu-title">Menu Utama</p>

        <nav class="menu">

            @if ($user->role === 'admin')
                <a href="{{ route('admin.dashboard') }}">
                    Dashboard Admin
                </a>
            @else
                <a href="{{ route('peta') }}">
                    Peta Kampus
                </a>
            @endif

            <a href="{{ route('profile.index') }}" class="active">
                Profile Saya
            </a>

        </nav>

        <div class="sidebar-bottom">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-button">
                    Keluar
                </button>
            </form>
        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

    <div class="profile-card">

        <!-- BANNER PROFILE -->
        <section class="profile-hero" id="profileHero">

            <h1 class="hero-title">Profile</h1>

            <div class="hero-content">

                <div class="profile-avatar">
                    {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                </div>

                <div class="hero-identity">
                    <h2>{{ $user->name }}</h2>
                    <p>{{ $user->email }}</p>

                    <span class="role-badge">
                        {{ ucfirst($user->role ?? 'User') }}
                    </span>
                </div>

            </div>

        </section>

        <!-- INFORMASI PROFILE -->
        <div class="profile-details">

            <h3 class="section-title">Informasi Akun</h3>

            <div class="info-grid">

                <div class="info-item">
                    <label>Nama Lengkap</label>
                    <p>{{ $user->name }}</p>
                </div>

                <div class="info-item">
                    <label>Email</label>
                    <p>{{ $user->email }}</p>
                </div>

                <div class="info-item">
                    <label>Role Pengguna</label>
                    <p>{{ ucfirst($user->role ?? 'User') }}</p>
                </div>

                <div class="info-item">
                    <label>Tanggal Bergabung</label>
                    <p>
                        {{ $user->created_at?->format('d F Y') ?? '-' }}
                    </p>
                </div>

            </div>
    </main>
            
@if (session('status'))
    <div class="status-message">
        {{ session('status') }}
    </div>
@endif

@if ($errors->any())
    <div class="status-message">
        {{ $errors->first() }}
    </div>
@endif

<button type="button" class="edit-button" onclick="toggleEdit()">
    Edit Profil
</button>

<div class="edit-form" id="editForm">

    <h3 class="section-title">Edit Informasi Profil</h3>

    <form method="POST" action="{{ route('profile.update') }}">
        @csrf
        @method('PUT')

        <label for="name">Nama Lengkap</label>

        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $user->name) }}"
            maxlength="255"
            required
        >

        <button type="submit" class="save-button">
            Simpan Perubahan
        </button>

        <button
            type="button"
            class="cancel-button"
            onclick="toggleEdit()"
        >
            Batal
        </button>
    </form>

</div>


            @if ($user->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="back-link">
                    ← Kembali ke Dashboard Admin
                </a>
            @else
                <a href="{{ route('peta') }}" class="back-link">
                    ← Kembali ke Peta Kampus
                </a>
            @endif

        </div>

    </main>

</div>
     
<script>
    function toggleEdit() {
        const form = document.getElementById('editForm');

        form.classList.toggle('show');
    }
</script>

</body>
</html>
