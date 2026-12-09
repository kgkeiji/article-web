@extends('backoffice._layouts.main')

@section('content')
    <main class="app-main flex-grow-1 p-3 p-md-4 p-lg-5" style="min-width:0">
        <div class="app-page-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <p class="app-page-eyebrow">Account Management</p>
                <h1 class="app-page-title">Admin Accounts</h1>
                <p class="app-page-description">Manage administrator accounts and access.</p>
            </div>
            <a href="{{ route('backoffice.admin_management.create') }}" class="btn btn-primary">
                <i class="bi bi-person-plus me-1"></i>Create Admin
            </a>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-body-tertiary text-primary fw-medium py-3 px-3">
                <i class="bi bi-person-gear me-2"></i>Admin Accounts
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col" class="px-3 py-3">Name</th>
                                <th scope="col" class="py-3">Email Address</th>
                                <th scope="col" class="py-3 text-end pe-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($records as $record)
                                <tr class="position-relative">
                                    <td class="px-3 py-3 fw-medium">
                                        <a href="{{ route('backoffice.admin_management.show', $record->id) }}"
                                            class="link-body-emphasis text-decoration-none stretched-link">
                                            {{ $record->name }}
                                        </a>
                                    </td>
                                    <td class="py-3 text-body-secondary">{{ $record->email }}</td>
                                    <td class="py-3 text-end pe-3">
                                        <div class="d-inline-flex gap-1 position-relative z-2">
                                            <a href="{{ route('backoffice.admin_management.edit', $record->id) }}"
                                                class="btn btn-primary btn-sm">Edit</a>
                                            <form action="{{ route('backoffice.admin_management.delete', $record->id) }}"
                                                method="POST" class="delete-form d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-body-secondary">No admin accounts found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if ($records->hasPages())
                <div class="card-footer bg-body-tertiary border-top py-3 px-3">
                    {{ $records->onEachSide(1)->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>

        <div class="card border-0 shadow-sm mt-4">
            <div class="card-header bg-body-tertiary text-body-secondary fw-medium py-3 px-3">
                <i class="bi bi-person-x me-2"></i>Deleted Admin Accounts
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col" class="px-3 py-3">Name</th>
                                <th scope="col" class="py-3">Email Address</th>
                                <th scope="col" class="py-3">Deleted At</th>
                                <th scope="col" class="py-3 text-end pe-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($deleted_records as $record)
                                <tr>
                                    <td class="px-3 py-3 fw-medium">{{ $record->name }}</td>
                                    <td class="py-3 text-body-secondary">{{ $record->email }}</td>
                                    <td class="py-3 text-body-secondary">{{ $record->deleted_at->format('M j, Y') }}</td>
                                    <td class="py-3 text-end pe-3">
                                        <form action="{{ route('backoffice.admin_management.restore', $record->id) }}"
                                            method="POST" class="restore-form d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm">Restore</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-body-secondary">No deleted admin
                                        accounts.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if ($deleted_records->hasPages())
                <div class="card-footer bg-body-tertiary border-top py-3 px-3">
                    {{ $deleted_records->onEachSide(1)->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </main>
@endsection

@section('page-scripts')
    <script>
        document.querySelectorAll('.delete-form, .restore-form').forEach((form) => {
            form.addEventListener('submit', function(event) {
                event.preventDefault();
                const isRestore = form.classList.contains('restore-form');

                Swal.fire({
                    title: isRestore ? 'Restore Admin?' : 'Delete Admin?',
                    text: isRestore ? 'This account will be active again.' :
                        'Are you sure you want to delete this admin?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: isRestore ? 'Yes, restore it!' : 'Yes, delete it!',
                    cancelButtonText: 'Cancel',
                    buttonsStyling: false,
                    customClass: {
                        confirmButton: `btn ${isRestore ? 'btn-success' : 'btn-danger'} me-2`,
                        cancelButton: 'btn btn-secondary'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>
@endsection
