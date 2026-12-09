@extends('backoffice._layouts.main')

@section('content')
    <div class="d-flex">
        <main class="app-main flex-grow-1 p-3 p-md-4 p-lg-5" style="min-width:0">

            <div class="app-page-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <p class="app-page-eyebrow">Account Management</p>
                    <h1 class="app-page-title">User Accounts</h1>
                    <p class="app-page-description">
                        Manage and organize user accounts
                    </p>
                </div>
                <a href="{{ route('backoffice.user-management.create') }}" class="btn btn-primary">
                    <i class="bi bi-person-plus me-1"></i>
                    Create Account
                </a>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-body-tertiary text-primary fw-medium py-3 px-3">
                    <i class="bi bi-people me-2"></i>User Accounts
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
                                            <a href="{{ route('backoffice.user-management.show', $record->id) }}"
                                                class="link-body-emphasis text-decoration-none stretched-link">
                                                {{ $record->name }}
                                            </a>
                                        </td>
                                        <td class="py-3 text-body-secondary">
                                            {{ $record->email }}
                                        </td>
                                        <td class="py-3 text-end pe-3">
                                            <div class="d-inline-flex gap-1 position-relative z-2">

                                                <a href="{{ route('backoffice.user-management.edit', $record->id) }}"
                                                    class="btn btn-primary btn-sm" title="Edit Account">
                                                    <i class="bi bi-pencil-square"></i>
                                                    <span class="d-none d-md-inline ms-1">Edit</span>
                                                </a>
                                                <form
                                                    action="{{ route('backoffice.user-management.delete', $record->id) }}"
                                                    method="POST" class="delete-form d-inline">

                                                    @csrf

                                                    <button type="submit" class="submit-btn btn btn-danger btn-sm"
                                                        title="Delete Account">
                                                        <i class="bi bi-trash"></i>
                                                        <span class="d-none d-md-inline ms-1">Delete</span>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-4 text-body-secondary">
                                            <i class="bi bi-person-x fs-4 d-block mb-2"></i>
                                            No accounts found.
                                        </td>
                                    </tr>
                                @endforelse

                            </tbody>
                        </table>
                    </div>
                </div>

                @if ($records instanceof \Illuminate\Pagination\AbstractPaginator && $records->hasPages())
                    <div class="card-footer bg-body-tertiary border-top py-3 px-3">
                        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
                            <small class="text-body-secondary">
                                Showing <span class="fw-medium">{{ $records->firstItem() }}</span>
                                to <span class="fw-medium">{{ $records->lastItem() }}</span>
                                of <span class="fw-medium">{{ $records->total() }}</span> accounts
                            </small>

                            <nav aria-label="Account pagination">
                                {{ $records->onEachSide(1)->links('pagination::bootstrap-5') }}
                            </nav>
                        </div>
                    </div>
                @endif
            </div>

            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-body-tertiary text-body-secondary fw-medium py-3 px-3">
                    <i class="bi bi-person-x me-2"></i>Deleted User Accounts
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
                                            <form action="{{ route('backoffice.user-management.restore', $record->id) }}"
                                                method="POST" class="restore-form d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-success btn-sm" title="Restore Account">
                                                    <i class="bi bi-arrow-counterclockwise"></i>
                                                    <span class="d-none d-md-inline ms-1">Restore</span>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-body-secondary">
                                            No deleted accounts.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if ($deleted_records instanceof \Illuminate\Pagination\AbstractPaginator && $deleted_records->hasPages())
                    <div class="card-footer bg-body-tertiary border-top py-3 px-3">
                        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
                            <small class="text-body-secondary">
                                Showing <span class="fw-medium">{{ $deleted_records->firstItem() }}</span>
                                to <span class="fw-medium">{{ $deleted_records->lastItem() }}</span>
                                of <span class="fw-medium">{{ $deleted_records->total() }}</span> deleted accounts
                            </small>
                            <nav aria-label="Deleted account pagination">
                                {{ $deleted_records->onEachSide(1)->links('pagination::bootstrap-5') }}
                            </nav>
                        </div>
                    </div>
                @endif
            </div>

        </main>
    </div>
@endsection
@section('page-scripts')
    <script>
        document.querySelectorAll('.delete-form').forEach((form) => {
            form.addEventListener('submit', function(event) {
                event.preventDefault();

                Swal.fire({
                    title: "Delete Account?",
                    text: "Are you sure you want to delete this account?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "red",
                    cancelButtonColor: "#6c757d",
                    confirmButtonText: "Yes, delete it!",
                    cancelButtonText: 'Cancel',
                    buttonsStyling: false,
                    customClass: {
                        confirmButton: 'btn btn-danger me-2',
                        cancelButton: 'btn btn-secondary'
                    }
                }).then((result) => {

                    if (result.isConfirmed) {
                        form.submit();
                        Swal.fire({
                            title: "Deleted!",
                            text: "Account has been deleted.",
                            icon: "success"
                        });
                    }
                });
            });
        });

        document.querySelectorAll('.restore-form').forEach((form) => {
            form.addEventListener('submit', function(event) {
                event.preventDefault();

                Swal.fire({
                    title: "Restore Account?",
                    text: "This account will be active again.",
                    icon: "question",
                    showCancelButton: true,
                    confirmButtonText: "Yes, restore it!",
                    cancelButtonText: "Cancel",
                    buttonsStyling: false,
                    customClass: {
                        confirmButton: 'btn btn-success me-2',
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
