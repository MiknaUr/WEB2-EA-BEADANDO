<x-mainpage title="Pilóta módosítása | Forma-1 Archívum">
    <section>
        <header class="main">
            <h1>Pilóta módosítása</h1>
        </header>
        @if (session('hiba'))
            <div class="box"><p>{{ session('hiba') }}</p></div>
        @endif
        <form method="post" action="{{ route('crud.update', $pilota) }}">
            @csrf
            @method('PUT')
            @include('crud.urlap')
            <ul class="actions" style="margin-top: 2em;">
                <li><input type="submit" value="Mentés" class="primary" /></li>
                <li><a href="{{ route('crud.index') }}" class="button">Mégse</a></li>
            </ul>
        </form>
    </section>
</x-mainpage>
