<h1>Dashboard Admin</h1>

Selamat datang {{ Auth::user()->name }}

<br><br>

<form method="POST" action="{{ route('logout') }}">
    @csrf

    <button type="submit">
        Logout
    </button>
</form>