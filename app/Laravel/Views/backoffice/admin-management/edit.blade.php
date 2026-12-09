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
                    <form action="" method="POST" novalidate>
                        @csrf
                        <div class="card-body p-3 p-md-4">
                            <div class="mb-3">
                                <label for="name" class="form-label fw-semibold">Name <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="name" name="name"
                                    value="{{ old('name', $record->name) }}">
                                @error('name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">Email Address <span
                                        class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="email" name="email"
                                    value="{{ old('email', $record->email) }}">
                                @error('email')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold">New Password</label>
                                <input type="password" class="form-control" id="password" name="password"
                                    autocomplete="new-password"
                                    placeholder="Leave blank to keep the current password">
                                @error('password')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="password_confirmation" class="form-label fw-semibold">Confirm New
                                    Password</label>
                                <input type="password" class="form-control" id="password_confirmation"
                                    name="password_confirmation" autocomplete="new-password"
                                    placeholder="Confirm the new password">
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
