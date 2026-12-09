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
                        <form action="" method="POST" novalidate>
                            @csrf
                            <div class="card-body p-3 p-md-4">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label for="name" class="form-label fw-semibold">
                                            Name <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" class="form-control" id="name" name="name"
                                            value="{{ old('name') }}" placeholder="Enter your full name">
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
                                            value="{{ old('email') }}" placeholder="Enter your email address">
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
                                        <input type="password" class="form-control" id="password" name="password"
                                            placeholder="Enter a password">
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
                                        <input type="password" class="form-control" id="password_confirmation"
                                            name="password_confirmation" placeholder="Confirm the password">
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
