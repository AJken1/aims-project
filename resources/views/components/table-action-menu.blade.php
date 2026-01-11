@props(['actions' => []])

<div class="dropdown">
    <button class="btn btn-link p-0 text-decoration-none" type="button" data-bs-toggle="dropdown" style="color: var(--text-secondary);">
        <i class="bi bi-three-dots-vertical"></i>
    </button>
    <ul class="dropdown-menu dropdown-menu-end">
        @foreach($actions as $action)
            <li>
                @if(isset($action['route']))
                    <a class="dropdown-item" href="{{ $action['route'] }}">
                        @if(isset($action['icon']))
                            <i class="bi bi-{{ $action['icon'] }} me-2"></i>
                        @endif
                        {{ $action['label'] }}
                    </a>
                @elseif(isset($action['onclick']))
                    <button class="dropdown-item" onclick="{{ $action['onclick'] }}">
                        @if(isset($action['icon']))
                            <i class="bi bi-{{ $action['icon'] }} me-2"></i>
                        @endif
                        {{ $action['label'] }}
                    </button>
                @elseif(isset($action['form']))
                    <form action="{{ $action['form']['action'] }}" method="{{ $action['form']['method'] ?? 'POST' }}" class="d-inline">
                        @csrf
                        @if(($action['form']['method'] ?? 'POST') !== 'GET')
                            @method($action['form']['method'])
                        @endif
                        <button type="submit" class="dropdown-item {{ isset($action['form']['class']) ? $action['form']['class'] : '' }}">
                            @if(isset($action['icon']))
                                <i class="bi bi-{{ $action['icon'] }} me-2"></i>
                            @endif
                            {{ $action['label'] }}
                        </button>
                    </form>
                @endif
            </li>
            @if(!$loop->last && isset($action['divider']))
                <li><hr class="dropdown-divider"></li>
            @endif
        @endforeach
    </ul>
</div>
