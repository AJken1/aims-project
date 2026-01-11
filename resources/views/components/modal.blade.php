@props([
    'name',
    'show' => false,
    'maxWidth' => 'lg'
])

@php
$maxWidthClasses = [
    'sm' => 'modal-sm',
    'md' => '',
    'lg' => 'modal-lg',
    'xl' => 'modal-xl',
    '2xl' => 'modal-xl',
][$maxWidth];
@endphp

<div 
    x-data="{ show: @js($show) }"
    x-show="show"
    @open-modal.window="$event.detail == '{{ $name }}' ? show = true : null"
    @close-modal.window="$event.detail == '{{ $name }}' ? show = false : null"
    @keydown.escape.window="show = false"
    x-cloak
    class="modal fade"
    :class="{ 'show d-block': show }"
    tabindex="-1"
    role="dialog"
    style="background-color: rgba(0,0,0,0.5);"
>
    <div class="modal-dialog {{ $maxWidthClasses }} modal-dialog-centered" role="document">
        <div class="modal-content">
            {{ $slot }}
        </div>
    </div>
</div>

<div x-show="show" x-cloak class="modal-backdrop fade show" @click="show = false"></div>
