<x-mainpage title="CRUD | Forma-1 Archívum">
    <section>
        <header class="main">
            <h1>CRUD</h1>
        </header>
        <p>Itt a pilóták adatait kezelheti. Új pilótát vehet fel, a meglévőket módosíthatja vagy törölheti, és a listában kereshet név szerint. Egy pilóta törlésekor a hozzá tartozó eredmények is törlődnek. A változások azonnal megjelennek az Adatbázis és a Diagram menüben is.</p>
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
                        <th>Műveletek</th>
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
                            <td>
                                <ul class="actions small" style="margin: 0;">
                                    <li><a href="{{ route('crud.edit', $pilota) }}" class="button small">Módosítás</a></li>
                                    <li>
                                        <form method="post" action="{{ route('crud.destroy', $pilota) }}" style="margin: 0;" onsubmit="return confirm('Biztosan törli ezt a pilótát? Az eredményei is törlődnek.')">
                                            @csrf
                                            @method('DELETE')
                                            <input type="submit" value="Törlés" class="small" />
                                        </form>
                                    </li>
                                </ul>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6">Nincs a keresésnek megfelelő pilóta.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $pilotak->onEachSide(1)->links('lapozo') }}
    </section>
</x-mainpage>
