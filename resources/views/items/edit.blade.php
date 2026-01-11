<x-app-layout>
    <!-- Breadcrumb -->
    <x-breadcrumb :items="[
        ['label' => config('app.name', 'AIMS'), 'url' => route('dashboard')],
        ['label' => 'Inventory', 'url' => route('items.index')],
        ['label' => $item->name, 'url' => route('items.show', $item)],
        ['label' => 'Edit']
    ]" />

    <!-- Page Header -->
    <div class="mb-4">
        <a href="{{ route('items.show', $item) }}" class="text-decoration-none small mb-2 d-inline-flex align-items-center" style="color: var(--text-secondary);">
            <i class="bi bi-arrow-left me-1"></i> Back to Item
        </a>
        <h1 class="h3 mb-1 text-thin mt-2" style="font-weight: 300; letter-spacing: -0.02em;">
            <i class="bi bi-pencil me-2"></i>
            Edit Item
        </h1>
    </div>

    <!-- Display general errors -->
    @if ($errors->any())
        <div class="alert alert-danger mb-4" role="alert">
            <h6 class="alert-heading mb-2"><i class="bi bi-exclamation-triangle me-2"></i>Please fix the following errors:</h6>
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li class="small">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('items.update', $item) }}">
                @csrf
                @method('PUT')

                <div class="row g-3 mb-4">
                    <div class="col-md-12">
                        <x-input-label for="name" :value="__('Name')" />
                        <x-text-input id="name" name="name" type="text" class="form-control @error('name') is-invalid @enderror" :value="old('name', $item->name)" required autofocus />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div class="col-md-12">
                        <x-input-label for="description" :value="__('Description')" />
                        <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $item->description) }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <div class="col-md-6">
                        <x-input-label for="category_id" :value="__('Category')" />
                        <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $item->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                    </div>

                    <div class="col-md-6">
                        <x-input-label for="status" :value="__('Status')" />
                        <select id="status" name="status" required class="form-select @error('status') is-invalid @enderror">
                            <option value="stock" {{ old('status', $item->status) == 'stock' ? 'selected' : '' }}>Stock</option>
                            <option value="active" {{ old('status', $item->status) == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="expiring" {{ old('status', $item->status) == 'expiring' ? 'selected' : '' }}>Expiring</option>
                            <option value="unserviceable" {{ old('status', $item->status) == 'unserviceable' ? 'selected' : '' }}>Unserviceable</option>
                        </select>
                        <x-input-error :messages="$errors->get('status')" class="mt-2" />
                    </div>

                    <div class="col-md-6">
                        <x-input-label for="stock_quantity" :value="__('Stock Quantity')" />
                        <x-text-input id="stock_quantity" name="stock_quantity" type="number" class="form-control @error('stock_quantity') is-invalid @enderror" :value="old('stock_quantity', $item->stock_quantity)" min="0" required />
                        <x-input-error :messages="$errors->get('stock_quantity')" class="mt-2" />
                    </div>

                    <div class="col-md-6">
                        <x-input-label for="serial_number" :value="__('Serial Number')" />
                        <x-text-input id="serial_number" name="serial_number" type="text" class="form-control @error('serial_number') is-invalid @enderror" :value="old('serial_number', $item->serial_number)" />
                        <x-input-error :messages="$errors->get('serial_number')" class="mt-2" />
                    </div>

                    <div class="col-md-6">
                        <x-input-label for="acquisition_date" :value="__('Acquisition Date')" />
                        <x-text-input id="acquisition_date" name="acquisition_date" type="date" class="form-control @error('acquisition_date') is-invalid @enderror" :value="old('acquisition_date', $item->acquisition_date?->format('Y-m-d'))" />
                        <x-input-error :messages="$errors->get('acquisition_date')" class="mt-2" />
                    </div>

                    <div class="col-md-6">
                        <x-input-label for="expiration_date" :value="__('Expiration Date')" />
                        <x-text-input id="expiration_date" name="expiration_date" type="date" class="form-control @error('expiration_date') is-invalid @enderror" :value="old('expiration_date', $item->expiration_date?->format('Y-m-d'))" />
                        <x-input-error :messages="$errors->get('expiration_date')" class="mt-2" />
                    </div>
                </div>

                <div class="d-flex align-items-center justify-content-end gap-3 pt-3 border-top">
                    <a href="{{ route('items.show', $item) }}" class="btn btn-outline-secondary">Cancel</a>
                    <x-primary-button>
                        <i class="bi bi-check-lg me-2"></i>Update Item
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
