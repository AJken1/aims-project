<x-app-layout>
    <!-- Breadcrumb -->
    <x-breadcrumb :items="[
        ['label' => config('app.name', 'AIMS'), 'url' => route('dashboard')],
        ['label' => 'Inventory', 'url' => route('items.index')],
        ['label' => 'Items', 'url' => route('items.index')],
        ['label' => $item->name]
    ]" />

    <!-- Page Header -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <a href="{{ route('items.index') }}" class="text-decoration-none small mb-2 d-inline-flex align-items-center" style="color: var(--text-secondary);">
                <i class="bi bi-arrow-left me-1"></i> Back to Inventory
            </a>
            <h1 class="h3 mb-1 text-thin mt-2" style="font-weight: 300; letter-spacing: -0.02em;">
                {{ $item->name }}
            </h1>
        </div>
        <div class="d-flex gap-2">
            @can('inventory.edit')
            <a href="{{ route('items.edit', $item) }}" class="btn btn-primary d-flex align-items-center">
                <i class="bi bi-pencil me-2"></i>Edit
            </a>
            @endcan
        </div>
    </div>

    <div class="row g-4">
        <!-- Main Info -->
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-body">
                    <h3 class="h6 mb-3 text-thin" style="font-weight: 300;">Details</h3>
                    <dl class="row mb-0">
                        <dt class="col-sm-3 small" style="color: var(--text-secondary); font-weight: 300;">Description</dt>
                        <dd class="col-sm-9 mb-2" style="color: var(--text-primary); font-weight: 300;">{{ $item->description ?? 'No description' }}</dd>

                        <dt class="col-sm-3 small" style="color: var(--text-secondary); font-weight: 300;">Category</dt>
                        <dd class="col-sm-9 mb-2" style="color: var(--text-primary); font-weight: 300;">{{ $item->category?->name ?? 'Uncategorized' }}</dd>

                        <dt class="col-sm-3 small" style="color: var(--text-secondary); font-weight: 300;">Status</dt>
                        <dd class="col-sm-9 mb-2">
                            <x-status-badge :status="$item->status" />
                        </dd>

                        <dt class="col-sm-3 small" style="color: var(--text-secondary); font-weight: 300;">Stock Quantity</dt>
                        <dd class="col-sm-9 mb-2" style="color: var(--text-primary); font-weight: 300;">{{ $item->stock_quantity }}</dd>

                        <dt class="col-sm-3 small" style="color: var(--text-secondary); font-weight: 300;">Serial Number</dt>
                        <dd class="col-sm-9 mb-2" style="color: var(--text-primary); font-weight: 300;">{{ $item->serial_number ?? 'N/A' }}</dd>

                        <dt class="col-sm-3 small" style="color: var(--text-secondary); font-weight: 300;">Acquisition Date</dt>
                        <dd class="col-sm-9 mb-2" style="color: var(--text-primary); font-weight: 300;">{{ $item->acquisition_date?->format('M d, Y') ?? 'N/A' }}</dd>

                        <dt class="col-sm-3 small" style="color: var(--text-secondary); font-weight: 300;">Expiration Date</dt>
                        <dd class="col-sm-9 mb-2" style="color: var(--text-primary); font-weight: 300;">{{ $item->expiration_date?->format('M d, Y') ?? 'N/A' }}</dd>
                    </dl>
                </div>
            </div>

            <!-- Stock History -->
            <div class="card">
                <div class="card-body">
                    <h3 class="h6 mb-3 text-thin" style="font-weight: 300;">Stock History</h3>
                    <div class="list-group list-group-flush">
                        @forelse($item->stockLogs as $log)
                        <div class="list-group-item d-flex align-items-start justify-content-between border-0 px-0 py-3" style="border-bottom: 1px solid var(--border-color) !important;">
                            <div class="flex-grow-1">
                                <p class="mb-1 fw-normal" style="color: var(--text-primary); font-weight: 300;">
                                    {{ $log->change_amount > 0 ? '+' : '' }}{{ $log->change_amount }}
                                </p>
                                <p class="small mb-1" style="color: var(--text-secondary); font-weight: 300;">
                                    {{ $log->user->name }} • {{ $log->created_at->format('M d, Y H:i') }}
                                </p>
                                @if($log->reason)
                                <p class="small mb-0" style="color: var(--text-secondary); font-size: 0.75rem; font-weight: 300;">{{ $log->reason }}</p>
                                @endif
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-4">
                            <p class="small mb-0" style="color: var(--text-secondary); font-weight: 300;">No stock history</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            @can('inventory.manage-stock')
            <div class="card">
                <div class="card-body">
                    <h3 class="h6 mb-3 text-thin" style="font-weight: 300;">Adjust Stock</h3>
                    <form id="stockAdjustForm">
                        @csrf
                        <div class="mb-3">
                            <x-input-label for="change_amount" :value="__('Change Amount')" />
                            <x-text-input id="change_amount" name="change_amount" type="number" class="form-control" required />
                        </div>
                        <div class="mb-3">
                            <x-input-label for="reason" :value="__('Reason')" />
                            <textarea id="reason" name="reason" rows="3" class="form-control"></textarea>
                        </div>
                        <x-primary-button type="submit" class="w-100">
                            <i class="bi bi-arrow-repeat me-2"></i>Adjust Stock
                        </x-primary-button>
                    </form>
                </div>
            </div>
            @endcan
        </div>
    </div>

    @push('scripts')
    <script>
        document.getElementById('stockAdjustForm')?.addEventListener('submit', async function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const response = await fetch(`/items/{{ $item->id }}/adjust-stock`, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });
            
            if (response.ok) {
                const data = await response.json();
                document.dispatchEvent(new CustomEvent('confetti'));
                location.reload();
            }
        });
    </script>
    @endpush
</x-app-layout>
