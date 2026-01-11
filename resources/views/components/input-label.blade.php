@props(['value'])

<label {{ $attributes->merge(['class' => 'form-label small fw-normal mb-1']) }} style="color: var(--text-primary);">
    {{ $value ?? $slot }}
</label>
