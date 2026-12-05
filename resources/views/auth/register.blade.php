<x-mainpage title="Regisztráció | Forma-1 Archívum">
    <section>
        <header class="main">
            <h1>Regisztráció</h1>
        </header>
        <form method="post" action="/register">
            @csrf
            <div class="row gtr-uniform">
                <div class="col-6 col-12-small">
                    <label for="name">Név</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus autocomplete="name" />
                    @error('name')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="col-6 col-12-small">
                    <label for="email">E-mail cím</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required autocomplete="email" />
                    @error('email')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="col-6 col-12-small">
                    <label for="password">Jelszó</label>
                    <input type="password" name="password" id="password" required autocomplete="new-password" />
                    @error('password')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="col-6 col-12-small">
                    <label for="password_confirmation">Jelszó megerősítése</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required autocomplete="new-password" />
                </div>
                <div class="col-12">
                    <ul class="actions">
                        <li><input type="submit" value="Regisztráció" class="primary" /></li>
                    </ul>
                </div>
            </div>
        </form>
        <p>Már van fiókja? <a href="/login">Jelentkezzen be.</a></p>
    </section>
</x-mainpage>
