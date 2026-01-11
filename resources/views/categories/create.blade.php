<x-app-layout>
    <!-- Breadcrumb -->
    <x-breadcrumb :items="[
        ['label' => config('app.name', 'AIMS'), 'url' => route('dashboard')],
        ['label' => 'Inventory', 'url' => route('items.index')],
        ['label' => 'Categories', 'url' => route('categories.index')],
        ['label' => 'Create Category']
    ]" />

    <!-- Page Header -->
    <div class="mb-4">
        <a href="{{ route('categories.index') }}" class="text-decoration-none small mb-2 d-inline-flex align-items-center" style="color: var(--text-secondary);">
            <i class="bi bi-arrow-left me-1"></i> Back to Categories
        </a>
        <h1 class="h3 mb-1 text-thin mt-2" style="font-weight: 300; letter-spacing: -0.02em;">
            <i class="bi bi-plus-circle me-2"></i>
            Create Category
        </h1>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('categories.store') }}">
                @csrf

                <div class="row g-3 mb-4">
                    <div class="col-md-12">
                        <x-input-label for="name" :value="__('Name')" />
                        <x-text-input id="name" name="name" type="text" class="form-control @error('name') is-invalid @enderror" :value="old('name')" required autofocus />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div class="col-md-12">
                        <x-input-label for="description" :value="__('Description')" />
                        <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <div class="col-md-12">
                        <x-input-label for="parent_id" :value="__('Parent Category')" />
                        <select id="parent_id" name="parent_id" class="form-select @error('parent_id') is-invalid @enderror">
                            <option value="">None (Top Level)</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('parent_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('parent_id')" class="mt-2" />
                    </div>
                </div>

                <div class="d-flex align-items-center justify-content-end gap-3 pt-3 border-top">
                    <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    <x-primary-button>
                        <i class="bi bi-check-lg me-2"></i>Create Category
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
