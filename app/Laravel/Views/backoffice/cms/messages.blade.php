@extends('backoffice._layouts.main')

@section('content')
    <div class="d-flex">
        <main class="app-main flex-grow-1 p-3 p-md-4 p-lg-5" style="min-width:0">
            <div class="app-page-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <p class="app-page-eyebrow">Website Management</p>
                    <h1 class="app-page-title">Contact Messages</h1>
                    <p class="app-page-description">Messages submitted through the website contact form.</p>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-body-tertiary text-primary fw-medium py-3 px-3">
                    <i class="bi bi-envelope me-2"></i>Message Inbox
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col" class="px-3 py-3">Name</th>
                                    <th scope="col" class="py-3">Email</th>
                                    <th scope="col" class="py-3">Subject</th>
                                    <th scope="col" class="py-3">Message</th>
                                    <th scope="col" class="py-3 pe-3 text-end">Received</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($messages as $message)
                                    <tr>
                                        <td class="px-3 py-3 fw-medium">{{ $message->name }}</td>
                                        <td class="py-3 text-body-secondary">{{ $message->email }}</td>
                                        <td class="py-3 fw-medium">{{ $message->subject }}</td>
                                        <td class="py-3 text-body-secondary text-break">{{ $message->message }}</td>
                                        <td class="py-3 pe-3 text-end text-body-secondary text-nowrap">
                                            {{ $message->created_at?->format('M j, Y g:i A') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-body-secondary">
                                            No contact messages yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if ($messages->hasPages())
                    <div class="card-footer bg-body-tertiary border-top py-3 px-3">
                        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
                            <small class="text-body-secondary">
                                Showing <span class="fw-medium">{{ $messages->firstItem() }}</span>
                                to <span class="fw-medium">{{ $messages->lastItem() }}</span>
                                of <span class="fw-medium">{{ $messages->total() }}</span> messages
                            </small>

                            <nav aria-label="Contact message pagination">
                                {{ $messages->onEachSide(1)->links('pagination::bootstrap-5') }}
                            </nav>
                        </div>
                    </div>
                @endif
            </div>
        </main>
    </div>
@endsection
