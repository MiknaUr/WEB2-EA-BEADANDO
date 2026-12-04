<nav id="menu">
    <header class="major">
        <h2>Menü</h2>
    </header>
    <ul>
        <li><a class="{{ Request::is('/') ? 'active' : '' }}" href="/">Főoldal</a></li>
        <li><a class="{{ Request::is('adatbazis') ? 'active' : '' }}" href="/adatbazis">Adatbázis</a></li>
        <li><a class="{{ Request::is('kapcsolat') ? 'active' : '' }}" href="/kapcsolat">Kapcsolat</a></li>
        @auth
            <li><a class="{{ Request::is('uzenetek') ? 'active' : '' }}" href="/uzenetek">Üzenetek</a></li>
        @endauth
        <li><a class="{{ Request::is('diagram') ? 'active' : '' }}" href="/diagram">Diagram</a></li>
        @auth
            @if (Auth::user()->role == 1)
                <li><a class="{{ Request::is('crud*') ? 'active' : '' }}" href="/crud">CRUD</a></li>
            @endif
        @endauth
        <li><a class="{{ Request::is('teszt') ? 'active' : '' }}" href="/teszt">Teszt</a></li>
        <li><a class="{{ Request::is('react') ? 'active' : '' }}" href="/react">React</a></li>
        @guest
            <li><a class="{{ Request::is('login') ? 'active' : '' }}" href="/login">Bejelentkezés</a></li>
            <li><a class="{{ Request::is('register') ? 'active' : '' }}" href="/register">Regisztráció</a></li>
        @endguest
        @auth
            <li>
                <form method="post" action="/logout">
                    @csrf
                    <button type="submit" class="button small">Kijelentkezés</button>
                </form>
            </li>
        @endauth
    </ul>
</nav>
