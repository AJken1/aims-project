@props(['class' => ''])

<div class="card {{ $class }}">
    <div class="card-body p-4">
        {{ $slot }}
    </div>
</div>

