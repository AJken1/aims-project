@props(['items'])

<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb mb-0">
        @foreach($items as $index => $item)
            @if(isset($item['url']) && !$loop->last)
                <li class="breadcrumb-item">
                    <a href="{{ $item['url'] }}" style="color: var(--text-secondary); text-decoration: none;">
                        {{ $item['label'] }}
                    </a>
                </li>
            @else
                <li class="breadcrumb-item {{ $loop->last ? 'active' : '' }}" aria-current="{{ $loop->last ? 'page' : '' }}">
                    {{ $item['label'] }}
                </li>
            @endif
        @endforeach
    </ol>
</nav>
