<x-mainpage title="Adatbázis | Forma-1 Archívum">
    <section>
        <header class="main">
            <h1>Adatbázis</h1>
        </header>
        <span class="image main"><img src="/images/adatbazis.webp" alt="Forma-1-es autók a pályán" /></span>
        <p>Az oldal a Forma-1 adatbázis három tábláját mutatja be. Az eredmények táblája a nagydíjak és a pilóták adataival együtt jelenik meg, így egy sorban látható, ki hol és mikor indult, és hogyan végzett. Az eredmények az 1950 és 1960 közötti futamokról állnak rendelkezésre.</p>
        <ul class="actions">
            <li><a href="/adatbazis?tabla=eredmenyek" class="button small {{ $tabla === 'eredmenyek' ? 'primary' : '' }}">Eredmények</a></li>
            <li><a href="/adatbazis?tabla=pilotak" class="button small {{ $tabla === 'pilotak' ? 'primary' : '' }}">Pilóták</a></li>
            <li><a href="/adatbazis?tabla=nagydijak" class="button small {{ $tabla === 'nagydijak' ? 'primary' : '' }}">Nagydíjak</a></li>
        </ul>
    </section>

    @if ($tabla === 'eredmenyek')
        <section>
            <h2>Eredmények</h2>
            <form method="get" action="/adatbazis">
                <input type="hidden" name="tabla" value="eredmenyek" />
                <div class="row gtr-uniform">
                    <div class="col-4 col-12-small">
                        <select name="ev">
                            <option value="">Minden év</option>
                            @foreach ($evek as $ev)
                                <option value="{{ $ev }}" @selected(request('ev') == $ev)>{{ $ev }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-4 col-12-small">
                        <input type="text" name="pilota" value="{{ request('pilota') }}" placeholder="Pilóta neve" />
                    </div>
                    <div class="col-4 col-12-small">
                        <ul class="actions">
                            <li><input type="submit" value="Szűrés" class="primary" /></li>
                            <li><a href="/adatbazis?tabla=eredmenyek" class="button">Törlés</a></li>
                        </ul>
                    </div>
                </div>
            </form>
            <p>Találatok száma: {{ $eredmenyek->total() }}</p>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Dátum</th>
                            <th>Nagydíj</th>
                            <th>Helyszín</th>
                            <th>Pilóta</th>
                            <th>Nemzetiség</th>
                            <th>Helyezés</th>
                            <th>Csapat</th>
                            <th>Autó</th>
                            <th>Motor</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($eredmenyek as $eredmeny)
                            <tr>
                                <td>{{ str_replace('-', '.', $eredmeny->datum) }}</td>
                                <td>{{ $eredmeny->gp->nev }}</td>
                                <td>{{ $eredmeny->gp->helyszin }}</td>
                                <td>{{ $eredmeny->pilota->nev }}</td>
                                <td>{{ $eredmeny->pilota->nemzet }}</td>
                                <td>{{ $eredmeny->helyezes ? $eredmeny->helyezes.'.' : $eredmeny->hiba }}</td>
                                <td>{{ $eredmeny->csapat }}</td>
                                <td>{{ $eredmeny->tipus }}</td>
                                <td>{{ $eredmeny->motor }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="9">Nincs a szűrésnek megfelelő eredmény.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $eredmenyek->onEachSide(1)->links('lapozo') }}
        </section>
    @endif

    @if ($tabla === 'pilotak')
        <section>
            <h2>Pilóták</h2>
            <form method="get" action="/adatbazis">
                <input type="hidden" name="tabla" value="pilotak" />
                <div class="row gtr-uniform">
                    <div class="col-4 col-12-small">
                        <input type="text" name="nev" value="{{ request('nev') }}" placeholder="Név" />
                    </div>
                    <div class="col-4 col-12-small">
                        <select name="nemzet">
                            <option value="">Minden nemzetiség</option>
                            @foreach ($nemzetek as $nemzet)
                                <option value="{{ $nemzet }}" @selected(request('nemzet') === $nemzet)>{{ $nemzet }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-4 col-12-small">
                        <ul class="actions">
                            <li><input type="submit" value="Szűrés" class="primary" /></li>
                            <li><a href="/adatbazis?tabla=pilotak" class="button">Törlés</a></li>
                        </ul>
                    </div>
                </div>
            </form>
            <p>Találatok száma: {{ $pilotak->total() }}</p>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Név</th>
                            <th>Nem</th>
                            <th>Születési dátum</th>
                            <th>Nemzetiség</th>
                            <th>Indulások (1950–1960)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pilotak as $pilota)
                            <tr>
                                <td>{{ $pilota->nev }}</td>
                                <td>{{ $pilota->nem === 'N' ? 'nő' : 'férfi' }}</td>
                                <td>{{ $pilota->szuldat ? str_replace('-', '.', $pilota->szuldat) : 'ismeretlen' }}</td>
                                <td>{{ $pilota->nemzet }}</td>
                                <td>{{ $pilota->eredmenyek_count }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5">Nincs a szűrésnek megfelelő pilóta.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $pilotak->onEachSide(1)->links('lapozo') }}
        </section>
    @endif

    @if ($tabla === 'nagydijak')
        <section>
            <h2>Nagydíjak</h2>
            <form method="get" action="/adatbazis">
                <input type="hidden" name="tabla" value="nagydijak" />
                <div class="row gtr-uniform">
                    <div class="col-4 col-12-small">
                        <select name="helyszin">
                            <option value="">Minden helyszín</option>
                            @foreach ($helyszinek as $helyszin)
                                <option value="{{ $helyszin }}" @selected(request('helyszin') === $helyszin)>{{ $helyszin }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-4 col-12-small">
                        <ul class="actions">
                            <li><input type="submit" value="Szűrés" class="primary" /></li>
                            <li><a href="/adatbazis?tabla=nagydijak" class="button">Törlés</a></li>
                        </ul>
                    </div>
                </div>
            </form>
            <p>Találatok száma: {{ $nagydijak->total() }}</p>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Dátum</th>
                            <th>Nagydíj</th>
                            <th>Helyszín</th>
                            <th>Rögzített eredmények</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($nagydijak as $nagydij)
                            <tr>
                                <td>{{ str_replace('-', '.', $nagydij->datum) }}</td>
                                <td>{{ $nagydij->nev }}</td>
                                <td>{{ $nagydij->helyszin }}</td>
                                <td>{{ $nagydij->eredmenyek_count }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4">Nincs a szűrésnek megfelelő nagydíj.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $nagydijak->onEachSide(1)->links('lapozo') }}
        </section>
    @endif
</x-mainpage>
