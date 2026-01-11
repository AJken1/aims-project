<x-app-layout>
    <!-- Breadcrumb -->
    <x-breadcrumb :items="[
        ['label' => config('app.name', 'AIMS'), 'url' => route('dashboard')],
        ['label' => 'Inventory', 'url' => route('items.index')],
        ['label' => 'Categories']
    ]" />

    <!-- Page Header -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-1 text-thin" style="font-weight: 300; letter-spacing: -0.02em;">
                <i class="bi bi-tags me-2"></i>
                Categories
            </h1>
            <p class="small mb-0" style="color: var(--text-secondary); font-weight: 300;">Organize your inventory</p>
        </div>
        @can('inventory.create')
        <a href="{{ route('categories.create') }}" class="btn btn-primary d-flex align-items-center">
            <i class="bi bi-plus-lg me-2"></i>
            Create Category
        </a>
        @endcan
    </div>

    <!-- Categories List -->
    <div class="card">
        <div class="card-body">
            @forelse($categories as $category)
            <div class="d-flex align-items-center justify-content-between p-3 mb-3 rounded border" style="border-color: var(--border-color) !important;">
                <div class="flex-grow-1">
                    <h5 class="mb-1 fw-normal" style="color: var(--text-primary); font-weight: 300;">{{ $category->name }}</h5>
                    @if($category->description)
                    <p class="small mb-1" style="color: var(--text-secondary); font-weight: 300;">{{ $category->description }}</p>
                    @endif
                    <p class="small mb-0" style="color: var(--text-secondary); font-size: 0.75rem;">
                        {{ $category->items_count ?? $category->items->count() }} items
                    </p>
                </div>
                <div class="d-flex gap-2">
                    @can('inventory.edit')
                    <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                        <i class="bi bi-pencil"></i>
                    </a>
                    @endcan
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="dropdown">
                            <i class="bi bi-three-dots-vertical"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('categories.show', $category) }}"><i class="bi bi-eye me-2"></i>View</a></li>
                            @can('inventory.edit')
                            <li><a class="dropdown-item" href="{{ route('categories.edit', $category) }}"><i class="bi bi-pencil me-2"></i>Edit</a></li>
                            @endcan
                        </ul>
                    </div>
                </div>
            </div>
            @empty
            <div class="text-center py-5">
                <div class="empty-state">
                    <i class="bi bi-inbox" style="font-size: 3rem; opacity: 0.3;"></i>
                    <p class="mt-3 mb-0" style="color: var(--text-secondary);">No categories found</p>
                    @can('inventory.create')
                    <a href="{{ route('categories.create') }}" class="btn btn-primary btn-sm mt-2">Create your first category</a>
                    @endcan
                </div>
            </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
