@if ($paginator->hasPages())
    <ul class="pagination">
        @if ($paginator->onFirstPage())
            <li><span class="button disabled">Előző</span></li>
        @else
            <li><a href="{{ $paginator->previousPageUrl() }}" class="button">Előző</a></li>
        @endif
        @foreach ($elements as $element)
            @if (is_string($element))
                <li><span>&hellip;</span></li>
            @endif
            @if (is_array($element))
                @foreach ($element as $oldal => $url)
                    <li><a href="{{ $url }}" class="page {{ $oldal == $paginator->currentPage() ? 'active' : '' }}">{{ $oldal }}</a></li>
                @endforeach
            @endif
        @endforeach
        @if ($paginator->hasMorePages())
            <li><a href="{{ $paginator->nextPageUrl() }}" class="button">Következő</a></li>
        @else
            <li><span class="button disabled">Következő</span></li>
        @endif
    </ul>
@endif
