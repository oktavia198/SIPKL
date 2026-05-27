<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Siswa</title>
</head>
<body>

    <h1>Dashboard Siswa</h1>

    <p>
        Selamat datang,
        {{ Auth::user()->name }}
        ({{ Auth::user()->role }})
    </p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf

        <button type="submit">
            Logout
        </button>
    </form>

</body>
</html>