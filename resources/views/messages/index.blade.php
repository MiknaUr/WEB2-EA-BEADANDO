<x-mainpage title="Üzenetek | Forma-1 Archívum">
    <section>
        <header class="main">
            <h1>Üzenetek</h1>
        </header>
        <p>A Kapcsolat űrlapon beérkezett üzenetek, a legfrissebbel kezdve.</p>
        @if ($messages->isEmpty())
            <p>Még nem érkezett üzenet.</p>
        @else
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Küldés ideje</th>
                            <th>Név</th>
                            <th>E-mail cím</th>
                            <th>Tárgy</th>
                            <th>Üzenet</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($messages as $message)
                            <tr>
                                <td class="nowrap">{{ $message->created_at->format('Y. m. d. H:i') }}</td>
                                <td>{{ $message->name }}</td>
                                <td>{{ $message->email }}</td>
                                <td>{{ $message->subject }}</td>
                                <td>{{ $message->message }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</x-mainpage>
