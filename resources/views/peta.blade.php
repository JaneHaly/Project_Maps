
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Peta Kampus</title>
</head>
<body>
    <h1>Halo, {{ auth()->user()->name }}</h1>

    <nav>
        <a href="{{ route('profile.index') }}">Profile</a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Keluar</button>
        </form>
    </nav>

</body>
</html>
