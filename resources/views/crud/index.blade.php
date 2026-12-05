<x-mainpage title="CRUD">
    <section>
        <header class="main">
            <h1>CRUD</h1>
        </header>
        <p>Itt a pilóták adatait kezelheti. Új pilótát vehet fel, és a listában kereshet név szerint. A változások azonnal megjelennek az Adatbázis és a Diagram menüben is.</p>
        @if (session('siker'))
            <div class="box"><p>{{ session('siker') }}</p></div>
        @endif
        @if (session('hiba'))
            <div class="box"><p>{{ session('hiba') }}</p></div>
        @endif
        <form method="get" action="{{ route('crud.index') }}">
            <div class="row gtr-uniform">
                <div class="col-6 col-12-small">
                    <input type="text" name="nev" value="{{ request('nev') }}" placeholder="Keresés név szerint" />
                </div>
                <div class="col-6 col-12-small">
                    <ul class="actions">
                        <li><input type="submit" value="Keresés" /></li>
                        <li><a href="{{ route('crud.create') }}" class="button primary">Új pilóta</a></li>
                    </ul>
                </div>
            </div>
        </form>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Azonosító</th>
                        <th>Név</th>
                        <th>Nem</th>
                        <th>Születési dátum</th>
                        <th>Nemzetiség</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pilotak as $pilota)
                        <tr>
                            <td>{{ $pilota->az }}</td>
                            <td>{{ $pilota->nev }}</td>
                            <td>{{ $pilota->nem === 'N' ? 'nő' : 'férfi' }}</td>
                            <td>{{ $pilota->szuldat ? str_replace('-', '.', $pilota->szuldat) : 'ismeretlen' }}</td>
                            <td>{{ $pilota->nemzet }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5">Nincs a keresésnek megfelelő pilóta.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $pilotak->onEachSide(1)->links('lapozo') }}
    </section>
</x-mainpage>
