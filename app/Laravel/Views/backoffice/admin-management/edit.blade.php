@extends('backoffice._layouts.main')

@section('content')
    <main class="app-main flex-grow-1 p-3 p-md-4 p-lg-5" style="min-width:0">
        <div class="app-page-header">
            <p class="app-page-eyebrow">Account Management</p>
            <h1 class="app-page-title">Edit Admin</h1>
            <p class="app-page-description">Update the administrator's information.</p>
        </div>
        <div class="row justify-content-center">
            <div class="col-12 col-lg-8 col-xl-7">
                <div class="card border-0 shadow-sm">
                    <form action="" method="POST">
                        @csrf
                        <div class="card-body p-3 p-md-4">
                            <div class="mb-3">
                                <label for="name" class="form-label fw-semibold">Name <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="name" name="name"
                                    value="{{ old('name', $record->name) }}" required minlength="2" maxlength="255">
                                @error('name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">Email Address <span
                                        class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="email" name="email"
                                    value="{{ old('email', $record->email) }}" required maxlength="255">
                                @error('email')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold">New Password</label>
                                <div class="password-input-wrapper position-relative">
                                    <input type="password" class="form-control" id="password" name="password"
                                        autocomplete="new-password"
                                        placeholder="Leave blank to keep the current password"
                                        minlength="8" maxlength="255"
                                        pattern="(?=.*\p{L})(?=.*\p{N}).{8,255}"
                                        title="At least 8 characters, including a letter and a number.">
                                    <button class="password-toggle" type="button" data-password-toggle
                                        aria-label="Show password" aria-controls="password" aria-pressed="false">
                                        <i class="bi bi-eye" aria-hidden="true"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="password_confirmation" class="form-label fw-semibold">Confirm New
                                    Password</label>
                                <div class="password-input-wrapper position-relative">
                                    <input type="password" class="form-control" id="password_confirmation"
                                        name="password_confirmation" autocomplete="new-password"
                                        placeholder="Confirm the new password"
                                        minlength="8" maxlength="255">
                                    <button class="password-toggle" type="button" data-password-toggle
                                        aria-label="Show password" aria-controls="password_confirmation"
                                        aria-pressed="false">
                                        <i class="bi bi-eye" aria-hidden="true"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="card-footer bg-white border-top p-3 p-md-4 d-flex justify-content-end gap-2">
                            <a href="{{ route('backoffice.admin_management.index') }}"
                                class="btn btn-light border">Cancel</a>
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
@endsection

@section('page-styles')
    <style>
        .password-input-wrapper .form-control {
            padding-right: 3rem;
        }

        .password-toggle {
            position: absolute;
            inset-block: 0;
            right: 0.5rem;
            display: flex;
            align-items: center;
            padding: 0 0.5rem;
            border: 0;
            background: transparent;
            color: var(--bs-secondary-color);
        }

        .password-toggle:hover {
            color: var(--bs-primary);
        }

        .password-toggle:focus-visible {
            border-radius: var(--bs-border-radius);
            outline: 2px solid var(--bs-primary);
            outline-offset: -4px;
        }
    </style>
@endsection

@section('page-scripts')
    <script>
        document.querySelectorAll('[data-password-toggle]').forEach(function(toggle) {
            toggle.addEventListener('click', function() {
                const passwordInput = document.getElementById(toggle.getAttribute('aria-controls'));
                const icon = toggle.querySelector('i');
                const isPasswordVisible = passwordInput.type === 'password';

                passwordInput.type = isPasswordVisible ? 'text' : 'password';
                icon.classList.toggle('bi-eye', !isPasswordVisible);
                icon.classList.toggle('bi-eye-slash', isPasswordVisible);
                toggle.setAttribute('aria-label', isPasswordVisible ? 'Hide password' : 'Show password');
                toggle.setAttribute('aria-pressed', String(isPasswordVisible));
            });
        });
    </script>
@endsection
