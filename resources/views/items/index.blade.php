@php
    $appliedFilters = [];
    if(request('status') && request('status') !== 'all') {
        $appliedFilters['status'] = ucfirst(request('status'));
    }
    if(request('category_id')) {
        $appliedFilters['category'] = \App\Models\Category::find(request('category_id'))?->name ?? 'Unknown';
    }
    if(request('search')) {
        $appliedFilters['search'] = request('search');
    }
    if(request('low_stock')) {
        $appliedFilters['low_stock'] = 'Low Stock';
    }
    if(request('expiring_soon')) {
        $appliedFilters['expiring_soon'] = 'Expiring Soon';
    }
@endphp

<x-app-layout>
    <!-- Breadcrumb -->
    <x-breadcrumb :items="[
        ['label' => config('app.name', 'AIMS'), 'url' => route('dashboard')],
        ['label' => 'Inventory', 'url' => route('items.index')],
        ['label' => 'Items']
    ]" />

    <!-- Page Header -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-1 text-thin" style="font-weight: 300; letter-spacing: -0.02em;">
                <i class="bi bi-list-ul me-2"></i>
                Items
            </h1>
            <p class="small mb-0" style="color: var(--text-secondary); font-weight: 300;">Manage your ICT equipment inventory</p>
        </div>
        @can('inventory.create')
        <a href="{{ route('items.create') }}" class="btn btn-primary d-flex align-items-center">
            <i class="bi bi-plus-lg me-2"></i>
            Create Item
        </a>
        @endcan
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('items.index') }}" class="row g-3">
                <div class="col-md-4">
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ request('search') }}" 
                        placeholder="Search product name" 
                        class="form-control"
                    >
                </div>
                
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="all" {{ request('status') == 'all' || !request('status') ? 'selected' : '' }}>All statuses</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="stock" {{ request('status') == 'stock' ? 'selected' : '' }}>Stock</option>
                        <option value="expiring" {{ request('status') == 'expiring' ? 'selected' : '' }}>Expiring</option>
                        <option value="unserviceable" {{ request('status') == 'unserviceable' ? 'selected' : '' }}>Unserviceable</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <select name="category_id" class="form-select">
                        <option value="">All categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <button type="submit" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-funnel me-2"></i>Filter
                    </button>
                </div>
            </form>

            <!-- Applied Filters -->
            @if(count($appliedFilters) > 0)
            <div class="mt-3 d-flex flex-wrap gap-2">
                @foreach($appliedFilters as $key => $value)
                    <span class="filter-chip">
                        {{ $value }}
                        <a href="{{ request()->fullUrlWithQuery([$key => null]) }}" class="btn-close" style="font-size: 0.7rem;"></a>
                    </span>
                @endforeach
                <a href="{{ route('items.index') }}" class="small text-decoration-none" style="color: var(--text-secondary); align-self: center;">Clear all</a>
            </div>
            @endif
        </div>
    </div>

    <!-- Items Table -->
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th style="width: 25%;">
                                <a href="#" class="text-decoration-none d-flex align-items-center" style="color: var(--text-secondary);">
                                    <span>Name</span>
                                    <i class="bi bi-arrow-up-down ms-2" style="font-size: 0.75rem;"></i>
                                </a>
                            </th>
                            <th style="width: 15%;">
                                <a href="#" class="text-decoration-none d-flex align-items-center" style="color: var(--text-secondary);">
                                    <span>Category</span>
                                    <i class="bi bi-arrow-up-down ms-2" style="font-size: 0.75rem;"></i>
                                </a>
                            </th>
                            <th style="width: 10%;">
                                <a href="#" class="text-decoration-none d-flex align-items-center" style="color: var(--text-secondary);">
                                    <span>Stock</span>
                                    <i class="bi bi-arrow-up-down ms-2" style="font-size: 0.75rem;"></i>
                                </a>
                            </th>
                            <th style="width: 12%;">
                                <a href="#" class="text-decoration-none d-flex align-items-center" style="color: var(--text-secondary);">
                                    <span>Status</span>
                                    <i class="bi bi-arrow-up-down ms-2" style="font-size: 0.75rem;"></i>
                                </a>
                            </th>
                            <th style="width: 15%;">
                                <span style="color: var(--text-secondary);">Expiration Date</span>
                            </th>
                            <th style="width: 13%;" class="text-end">
                                <span style="color: var(--text-secondary);">Actions</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $item)
                        <tr>
                            <td>
                                <a href="{{ route('items.show', $item) }}" class="text-decoration-none" style="color: var(--text-primary); font-weight: 300;">
                                    {{ $item->name }}
                                </a>
                            </td>
                            <td style="color: var(--text-secondary); font-weight: 300;">
                                {{ $item->category?->name ?? 'Uncategorized' }}
                            </td>
                            <td style="color: var(--text-primary); font-weight: 300;">
                                {{ $item->stock_quantity }}
                                @if($item->stock_quantity < 10)
                                    <i class="bi bi-exclamation-triangle-fill text-warning ms-1" style="font-size: 0.75rem;"></i>
                                @endif
                            </td>
                            <td>
                                <x-status-badge :status="$item->status" />
                            </td>
                            <td style="color: var(--text-secondary); font-weight: 300;">
                                {{ $item->expiration_date?->format('M d, Y') ?? 'N/A' }}
                            </td>
                            <td class="text-end">
                                <div class="d-flex align-items-center justify-content-end gap-2">
                                    <a href="{{ route('items.show', $item) }}" class="btn btn-sm btn-outline-secondary" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @can('inventory.edit')
                                    <a href="{{ route('items.edit', $item) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    @endcan
                                    <div class="dropdown">
                                        <button class="btn btn-link p-0 text-decoration-none" type="button" data-bs-toggle="dropdown" style="color: var(--text-secondary);">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li>
                                                <a class="dropdown-item" href="{{ route('items.show', $item) }}">
                                                    <i class="bi bi-eye me-2"></i>View Details
                                                </a>
                                            </li>
                                            @can('inventory.edit')
                                            <li>
                                                <a class="dropdown-item" href="{{ route('items.edit', $item) }}">
                                                    <i class="bi bi-pencil me-2"></i>Edit
                                                </a>
                                            </li>
                                            @endcan
                                            @can('inventory.delete')
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <form action="{{ route('items.destroy', $item) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Are you sure you want to delete this item?');">
                                                        <i class="bi bi-trash me-2"></i>Delete
                                                    </button>
                                                </form>
                                            </li>
                                            @endcan
                                        </ul>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="empty-state">
                                    <i class="bi bi-inbox" style="font-size: 3rem; opacity: 0.3;"></i>
                                    <p class="mt-3 mb-0" style="color: var(--text-secondary);">No items found</p>
                                    @can('inventory.create')
                                    <a href="{{ route('items.create') }}" class="btn btn-primary btn-sm mt-2">Create your first item</a>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($items->hasPages())
            <div class="card-footer border-top bg-white">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="small" style="color: var(--text-secondary);">
                        Showing {{ $items->firstItem() }} to {{ $items->lastItem() }} of {{ $items->total() }} items
                    </div>
                    {{ $items->links() }}
                </div>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
