<header>
<nav>
    <ul>
        @auth
            <a href="/todos">Visi uzdevumi</a>
            <a href="/diaries">Visi dienasgrāmatas ieraksti</a>
            <a href="/todos/create">Jauns uzdevums</a>
            <a href="/diaries/create">Jauns ieraksts</a>
            <span>Sveiks, {{ Auth::user()->first_name }}</span>
            <form method="POST" action="/logout" style="display: inline;">
                @csrf
                <button type="submit">Atteikties</button>
            </form>
        @endauth

        @guest
            <a href="/">Sākums</a>
            <a href="/login">Pierakstīties</a>
            <a href="/register">Reģistrēties</a>
        @endguest
    </ul>
</nav>
</header>