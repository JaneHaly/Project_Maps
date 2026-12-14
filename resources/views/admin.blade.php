
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin</title>
</head>
<body>
    <h1>Dashboard Admin: {{ auth()->user()->name }}</h1>

    <nav>
        <a href="{{ route('profile.index') }}">Profile</a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Keluar</button>
        </form>
    </nav>

    <h2>Tambah Admin</h2>

    @if (session('status'))
        <p>{{ session('status') }}</p>
    @endif

    @if ($errors->any())
        <p>{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="{{ route('admin.users.store') }}">
        @csrf

        <p>
            <input name="name"
                   value="{{ old('name') }}"
                   placeholder="Nama"
                   required>
        </p>

        <p>
            <input name="email"
                   type="email"
                   value="{{ old('email') }}"
                   placeholder="Email UNESA"
                   required>
        </p>

        <p>
            <input name="password"
                   type="password"
                   placeholder="Kata sandi"
                   required>
        </p>

        <p>
            <input name="password_confirmation"
                   type="password"
                   placeholder="Ulangi kata sandi"
                   required>
        </p>

        <button type="submit">Tambah Admin</button>
    </form>
</body>
</html>
