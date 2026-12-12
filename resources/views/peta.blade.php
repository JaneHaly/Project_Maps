<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Peta Kampus</title></head>
<body>
    <h1>Halo, {{ auth()->user()->name }}</h1>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Keluar</button>
    </form>
</body>
</html>