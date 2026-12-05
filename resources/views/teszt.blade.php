<x-mainpage title="Teszt | Forma-1 Archívum">
    <section>
        <header class="main">
            <h1>Forma-1 kalkulátor</h1>
        </header>
        <span class="image main"><img src="/images/teszt.webp" alt="Forma-1 kalkulátor" /></span>
        <p>Válassza ki a számítást, adja meg a két értéket, majd kattintson a Számítás gombra. Tizedes értékeket is megadhat.</p>
        @if ($result !== null)
            <div class="box" data-testid="result">
                <h3>{{ $result['label'] }}</h3>
                <p>{{ $result['expression'] }} = <strong>{{ $result['value'] }}</strong></p>
            </div>
        @endif
        @if ($error !== null)
            <div class="box" data-testid="error">
                <h3>Hiba</h3>
                <p class="error">{{ $error }}</p>
            </div>
        @endif
        <form method="post" action="/teszt">
            @csrf
            <div class="row gtr-uniform">
                <div class="col-12">
                    <label for="op">Számítás</label>
                    <select name="op" id="op">
                        <option value="speed" @selected($op === 'speed')>Átlagsebesség: táv (km) ÷ idő (óra)</option>
                        <option value="distance" @selected($op === 'distance')>Versenytáv: körhossz (km) × körszám</option>
                        <option value="fuel" @selected($op === 'fuel')>Üzemanyag-szükséglet: körszám × fogyasztás körönként (kg)</option>
                        <option value="laptime" @selected($op === 'laptime')>Átlagos köridő: teljes idő (mp) ÷ körszám</option>
                    </select>
                </div>
                <div class="col-6 col-12-small">
                    <label for="a">Első érték</label>
                    <input type="number" name="a" id="a" value="{{ $a }}" min="0" step="any" required />
                </div>
                <div class="col-6 col-12-small">
                    <label for="b">Második érték</label>
                    <input type="number" name="b" id="b" value="{{ $b }}" min="0" step="any" required />
                </div>
                <div class="col-12">
                    <ul class="actions">
                        <li><input type="submit" value="Számítás" class="primary" /></li>
                    </ul>
                </div>
            </div>
        </form>
    </section>
</x-mainpage>
