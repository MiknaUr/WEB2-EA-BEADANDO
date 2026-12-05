<x-mainpage title="Kapcsolat | Forma-1 Archívum">
    <section>
        <header class="main">
            <h1>Kapcsolat</h1>
        </header>
        <span class="image main"><img src="/images/kapcsolat.webp" alt="Kapcsolat" /></span>
        <p>Kérdése vagy észrevétele van az oldallal kapcsolatban? Írjon nekünk az alábbi űrlapon, és hamarosan válaszolunk.</p>
        @if (session('status'))
            <p class="status">{{ session('status') }}</p>
        @endif
        <form method="post" action="/kapcsolat">
            @csrf
            <div class="row gtr-uniform">
                <div class="col-6 col-12-small">
                    <label for="name">Név</label>
                    <input type="text" name="name" id="name" autocomplete="name" />
                </div>
                <div class="col-6 col-12-small">
                    <label for="email">E-mail cím</label>
                    <input type="email" name="email" id="email" autocomplete="email" />
                </div>
                <div class="col-12">
                    <label for="subject">Tárgy</label>
                    <input type="text" name="subject" id="subject" />
                </div>
                <div class="col-12">
                    <label for="message">Üzenet</label>
                    <textarea name="message" id="message" rows="6"></textarea>
                </div>
                <div class="col-12">
                    <ul class="actions">
                        <li><input type="submit" value="Üzenet küldése" class="primary" /></li>
                        <li><input type="reset" value="Törlés" /></li>
                    </ul>
                </div>
            </div>
        </form>
    </section>
</x-mainpage>
