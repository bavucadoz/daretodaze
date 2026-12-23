@if ($paginator->hasPages())
    <nav class="pagination" aria-label="{{ __('paging.label') }}">
        <ul role="list">
            <li>
                @if ($paginator->onFirstPage())
                    <span class="pagination__step" aria-disabled="true">{{ __('paging.previous') }}</span>
                @else
                    <a class="pagination__step" href="{{ $paginator->previousPageUrl() }}" rel="prev">{{ __('paging.previous') }}</a>
                @endif
            </li>

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span class="pagination__gap">{{ $element }}</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <li>
                            @if ($page == $paginator->currentPage())
                                <span class="pagination__page" aria-current="page">{{ $page }}</span>
                            @else
                                <a class="pagination__page" href="{{ $url }}" aria-label="{{ __('paging.goto', ['page' => $page]) }}">{{ $page }}</a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach

            <li>
                @if ($paginator->hasMorePages())
                    <a class="pagination__step" href="{{ $paginator->nextPageUrl() }}" rel="next">{{ __('paging.next') }}</a>
                @else
                    <span class="pagination__step" aria-disabled="true">{{ __('paging.next') }}</span>
                @endif
            </li>
        </ul>
    </nav>
@endif