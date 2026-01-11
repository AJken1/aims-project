@props(['status'])

@php
    $classes = match($status) {
        'active' => 'bg-success bg-opacity-10 text-success border border-success border-opacity-30',
        'stock' => 'bg-info bg-opacity-10 text-info border border-info border-opacity-30',
        'expiring' => 'bg-warning bg-opacity-10 text-warning border border-warning border-opacity-30',
        'unserviceable' => 'bg-danger bg-opacity-10 text-danger border border-danger border-opacity-30',
        'pending' => 'bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-30',
        'rejected' => 'bg-danger bg-opacity-10 text-danger border border-danger border-opacity-30',
        'canceled' => 'bg-dark bg-opacity-10 text-dark border border-dark border-opacity-30',
        'waiting for approval' => 'bg-warning bg-opacity-10 text-warning border border-warning border-opacity-30',
        'received' => 'bg-success bg-opacity-10 text-success border border-success border-opacity-30',
        default => 'bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-30',
    };
@endphp

<span class="status-badge {{ $classes }}">
    {{ ucfirst($status) }}
</span>

