<x-mainpage title="Bejelentkezés | Forma-1 Archívum">
    <section>
        <header class="main">
            <h1>Bejelentkezés</h1>
        </header>
        @if ($status)
            <p class="status">{{ $status }}</p>
        @endif
        <form method="post" action="/login">
            @csrf
            <div class="row gtr-uniform">
                <div class="col-6 col-12-small">
                    <label for="email">E-mail cím</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus autocomplete="email" />
                    @error('email')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="col-6 col-12-small">
                    <label for="password">Jelszó</label>
                    <input type="password" name="password" id="password" required autocomplete="current-password" />
                    @error('password')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="col-12">
                    <input type="checkbox" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }} />
                    <label for="remember">Emlékezzen rám</label>
                </div>
                <div class="col-12">
                    <ul class="actions">
                        <li><input type="submit" value="Bejelentkezés" class="primary" /></li>
                    </ul>
                </div>
            </div>
        </form>
        <p>Még nincs fiókja? <a href="/register">Regisztráljon itt.</a></p>
    </section>
</x-mainpage>
