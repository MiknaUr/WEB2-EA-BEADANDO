<header id="header">
    <a href="/" class="logo"><strong>Forma-1</strong> Archívum</a>
    @auth
        <ul class="icons">
            <li>Bejelentkezve: <strong>{{ Auth::user()->name }}</strong>@if (Auth::user()->role == 1) (admin)@endif</li>
        </ul>
    @endauth
</header>
