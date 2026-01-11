@php
    $user = auth()->user();
@endphp

<x-app-layout>
    <!-- Breadcrumb -->
    <x-breadcrumb :items="[
        ['label' => config('app.name', 'AIMS'), 'url' => route('dashboard')],
        ['label' => 'Settings']
    ]" />

    <!-- Page Header -->
    <div class="mb-4">
        <h1 class="h3 mb-1 text-thin" style="font-weight: 300; letter-spacing: -0.02em;">
            <i class="bi bi-gear me-2"></i>
            Settings
        </h1>
        <p class="small mb-0" style="color: var(--text-secondary); font-weight: 300;">Manage your account information and security</p>
    </div>

    <!-- Success Message -->
    @if (session('status') === 'password-updated')
        <div class="alert alert-success mb-4" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            Password updated successfully!
        </div>
    @endif

    <!-- Admin Information Card -->
    <div class="card mb-4">
        <div class="card-body">
            <h3 class="h6 mb-3 text-thin" style="font-weight: 300;">Admin Information</h3>
            <p class="small mb-4" style="color: var(--text-secondary); font-weight: 300;">View your account details</p>

            <div class="row g-3">
                <div class="col-md-6">
                    <x-input-label for="name" :value="__('Name')" />
                    <x-text-input id="name" name="name" type="text" class="form-control" :value="$user->name" disabled />
                </div>

                <div class="col-md-6">
                    <x-input-label for="email" :value="__('Email')" />
                    <x-text-input id="email" name="email" type="email" class="form-control" :value="$user->email" disabled />
                </div>

                <div class="col-md-6">
                    <x-input-label for="role" :value="__('Role')" />
                    <div class="d-flex align-items-center mt-1">
                        <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-30 px-3 py-2">
                            <i class="bi bi-shield-check me-2"></i>Super Admin
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Change Password Card -->
    <div class="card">
        <div class="card-body">
            <h3 class="h6 mb-3 text-thin" style="font-weight: 300;">Change Password</h3>
            <p class="small mb-4" style="color: var(--text-secondary); font-weight: 300;">Update your password to keep your account secure</p>

            <form method="POST" action="{{ route('settings.password.update') }}">
                @csrf
                @method('PUT')

                <div class="row g-3 mb-4">
                    <div class="col-md-12">
                        <x-input-label for="current_password" :value="__('Current Password')" />
                        <x-text-input id="current_password" name="current_password" type="password" class="form-control @error('current_password') is-invalid @enderror" required autocomplete="current-password" />
                        <x-input-error :messages="$errors->get('current_password')" class="mt-2" />
                    </div>

                    <div class="col-md-6">
                        <x-input-label for="password" :value="__('New Password')" />
                        <x-text-input id="password" name="password" type="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="new-password" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div class="col-md-6">
                        <x-input-label for="password_confirmation" :value="__('Confirm New Password')" />
                        <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="form-control @error('password_confirmation') is-invalid @enderror" required autocomplete="new-password" />
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>
                </div>

                <div class="d-flex align-items-center justify-content-end pt-3 border-top">
                    <x-primary-button>
                        <i class="bi bi-check-lg me-2"></i>Update Password
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
