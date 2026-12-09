@extends('backoffice._layouts.main')

@section('content')
    <div class="d-flex">
        <main class="app-main flex-grow-1 p-3 p-md-4 p-lg-5" style="min-width:0">
            <div class="app-page-header">
                <p class="app-page-eyebrow">Account Management</p>
                <h1 class="app-page-title">Create Account</h1>
                <p class="app-page-description">
                    Enter the user's information and set their account password.
                </p>
            </div>

            <div class="row justify-content-center">
                <div class="col-12 col-lg-8 col-xl-7">
                    <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
                        <form action="" method="POST">
                            @csrf
                            <div class="card-body p-3 p-md-4">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label for="name" class="form-label fw-semibold">
                                            Name <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" class="form-control" id="name" name="name"
                                            value="{{ old('name') }}" placeholder="Enter your full name"
                                            required minlength="2" maxlength="255">
                                        @if ($errors->first('name'))
                                            <div class="text-left">
                                                <small class="text-danger">
                                                    {{ $errors->first('name') }}
                                                </small>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="col-12">
                                        <label for="email" class="form-label fw-semibold">
                                            Email Address <span class="text-danger">*</span>
                                        </label>
                                        <input type="email" class="form-control" id="email" name="email"
                                            value="{{ old('email') }}" placeholder="Enter your email address"
                                            required maxlength="255">
                                        @if ($errors->first('email'))
                                            <div class="text-left">
                                                <small class="text-danger">
                                                    {{ $errors->first('email') }}
                                                </small>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <hr class="my-4 text-body-secondary opacity-25">

                                <div class="row g-3">
                                    <div class="col-12">
                                        <label for="password" class="form-label fw-semibold">
                                            Password <span class="text-danger">*</span>
                                        </label>
                                        <div class="password-input-wrapper position-relative">
                                            <input type="password" class="form-control" id="password" name="password"
                                                placeholder="Enter a password"
                                                required minlength="8" maxlength="255"
                                                pattern="(?=.*\p{L})(?=.*\p{N}).{8,255}"
                                                title="At least 8 characters, including a letter and a number.">
                                            <button class="password-toggle" type="button" data-password-toggle
                                                aria-label="Show password"
                                                aria-controls="password" aria-pressed="false">
                                                <i class="bi bi-eye" aria-hidden="true"></i>
                                            </button>
                                        </div>
                                        @if ($errors->first('password'))
                                            <div class="text-left">
                                                <small class="text-danger">
                                                    {{ $errors->first('password') }}
                                                </small>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="col-12">
                                        <label for="password_confirmation" class="form-label fw-semibold">
                                            Confirm Password <span class="text-danger">*</span>
                                        </label>
                                        <div class="password-input-wrapper position-relative">
                                            <input type="password" class="form-control" id="password_confirmation"
                                                name="password_confirmation" placeholder="Confirm the password"
                                                required minlength="8" maxlength="255">
                                            <button class="password-toggle" type="button" data-password-toggle
                                                aria-label="Show password"
                                                aria-controls="password_confirmation" aria-pressed="false">
                                                <i class="bi bi-eye" aria-hidden="true"></i>
                                            </button>
                                        </div>
                                        @if ($errors->first('password'))
                                            <div class="text-left">
                                                <small class="text-danger">
                                                    {{ $errors->first('password') }}
                                                </small>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="card-footer bg-white border-top p-3 p-md-4">
                                <div class="d-flex flex-column flex-sm-row justify-content-end gap-2">
                                    <a href="{{ route('backoffice.user-management.index') }}"
                                        class="btn btn-light border px-4">
                                        Cancel
                                    </a>
                                    <button type="submit" class="btn btn-primary px-4">
                                        <i class="bi bi-person-plus me-1"></i>
                                        Create Account
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>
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
