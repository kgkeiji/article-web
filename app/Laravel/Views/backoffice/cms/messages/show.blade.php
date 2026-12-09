@extends('backoffice._layouts.main')

@section('content')
    <main class="app-main flex-grow-1 p-3 p-md-4 p-lg-5" style="min-width:0">
        <div class="app-page-header">
            <p class="app-page-eyebrow">Website Management</p>
            <h1 class="app-page-title">Message Details</h1>
            <p class="app-page-description">Message submitted through the website contact form.</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-12 col-lg-9 col-xl-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-body-tertiary text-primary fw-medium py-3 px-3">
                        <i class="bi bi-envelope me-2"></i>{{ $message->subject }}
                    </div>

                    <div class="card-body p-3 p-md-4">
                        <div class="row g-3 mb-4">
                            <div class="col-12 col-md-6">
                                <label class="form-label text-body-secondary small mb-1">Name</label>
                                <p class="fw-medium mb-0">{{ $message->name }}</p>
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label text-body-secondary small mb-1">Email</label>
                                <p class="fw-medium mb-0">{{ $message->email }}</p>
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label text-body-secondary small mb-1">Subject</label>
                                <p class="fw-medium mb-0">{{ $message->subject }}</p>
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label text-body-secondary small mb-1">Received</label>
                                <p class="fw-medium mb-0">{{ $message->created_at?->format('M j, Y g:i A') }}</p>
                            </div>
                        </div>

                        <label class="form-label text-body-secondary small mb-1">Message</label>
                        <div class="border rounded-3 bg-body-tertiary p-3 text-break" style="white-space: pre-line;">{{ $message->message }}</div>
                    </div>

                    <div class="card-footer bg-white border-top py-3 px-3 px-md-4 d-flex justify-content-end">
                        <a href="{{ route('backoffice.cms.messages') }}" class="btn btn-light border btn-sm">
                            <i class="bi bi-arrow-left me-1"></i>Back
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
