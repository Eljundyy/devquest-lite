@extends('layouts.devquest')

@section('title', 'Profile')

@section('content')
    <div class="dq-narrow">

        <div class="mb-4">
            <h1 class="h3 mb-1">Profile</h1>
            <p class="text-secondary mb-0">Manage your account details and password.</p>
        </div>

        {{-- ===== Profile information ===== --}}
        <div class="card mb-4">
            <div class="card-body p-4">
                <h2 class="h5 mb-3">Profile information</h2>

                @if (session('status') === 'profile-updated')
                    <div class="alert alert-success">Profile updated.</div>
                @endif

                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PATCH')

                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input id="name" type="text" name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', auth()->user()->name) }}" autocomplete="name">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input id="email" type="email" name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', auth()->user()->email) }}" autocomplete="username">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Save</button>
                </form>
            </div>
        </div>

        {{-- ===== Change password ===== --}}
        <div class="card mb-4">
            <div class="card-body p-4">
                <h2 class="h5 mb-3">Change password</h2>

                @if (session('status') === 'password-updated')
                    <div class="alert alert-success">Password updated.</div>
                @endif

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="current_password" class="form-label">Current password</label>
                        <input id="current_password" type="password" name="current_password"
                               class="form-control @error('current_password', 'updatePassword') is-invalid @enderror"
                               autocomplete="current-password">
                        @error('current_password', 'updatePassword')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="new_password" class="form-label">New password</label>
                        <input id="new_password" type="password" name="password"
                               class="form-control @error('password', 'updatePassword') is-invalid @enderror"
                               autocomplete="new-password">
                        @error('password', 'updatePassword')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="new_password_confirmation" class="form-label">Confirm new password</label>
                        <input id="new_password_confirmation" type="password" name="password_confirmation"
                               class="form-control" autocomplete="new-password">
                    </div>

                    <button type="submit" class="btn btn-primary">Update password</button>
                </form>
            </div>
        </div>

        {{-- ===== Delete account (students only) ===== --}}
        @unless (auth()->user()->isAdmin())
            <div class="card border-danger">
                <div class="card-body p-4">
                    <h2 class="h5 text-danger mb-2">Delete account</h2>
                    <p class="text-secondary small">
                        This permanently deletes your account, your submissions, and your points.
                        Enter your password to confirm.
                    </p>

                    <form method="POST" action="{{ route('profile.destroy') }}"
                          onsubmit="return confirm('Permanently delete your account? This cannot be undone.')">
                        @csrf
                        @method('DELETE')

                        <div class="mb-3">
                            <input type="password" name="password" placeholder="Your password"
                                   class="form-control @error('password', 'userDeletion') is-invalid @enderror"
                                   autocomplete="current-password">
                            @error('password', 'userDeletion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-danger">Delete my account</button>
                    </form>
                </div>
            </div>
        @endunless

    </div>
@endsection