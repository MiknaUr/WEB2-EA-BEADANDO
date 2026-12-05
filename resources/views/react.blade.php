<x-mainpage title="React | Forma-1 Archívum">
    <section>
        <header class="main">
            <h1>React</h1>
        </header>
        <p>Ez az oldal a pilóták tábláját kezeli egy React alkalmazással. Az adatokat Axios kérésekkel tölti le és küldi el a szerver JSON végpontjainak, ezért a lista, a mentés és a törlés is oldalfrissítés nélkül történik.</p>
        <div id="react-pilotak" data-bejelentkezve="{{ Auth::check() ? '1' : '0' }}"></div>
        @viteReactRefresh
        @vite('resources/js/react/pilotak.jsx')
    </section>
</x-mainpage>
