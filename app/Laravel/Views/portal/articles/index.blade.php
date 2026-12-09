@extends('portal._layouts.main')

@section('content')
    <div class="container py-4 py-md-5" style="max-width: 1040px;">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
            <div>
                <p class="text-uppercase text-primary fw-semibold small mb-1" style="letter-spacing: 0.05em;">
                    Content Management
                </p>
                <h1 class="h3 fw-bold text-dark mb-1">Manage Your Articles</h1>
                <p class="text-secondary mb-0">Your articles are visible on the website only while you are logged in.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('portal.articles.create') }}" class="btn btn-primary">
                    Create Article
                </a>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-body-tertiary text-primary fw-medium py-3 px-3 d-flex justify-content-between">
                <span><i class="bi bi-journal-text me-2"></i>Your Articles</span>
                <span class="text-body-secondary small">{{ $articles->total() }} total</span>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col" class="px-3 py-3">Thumbnail</th>
                                <th scope="col" class="py-3">Article</th>
                                <th scope="col" class="py-3">Description</th>
                                <th scope="col" class="py-3 text-end pe-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($articles as $article)
                                <tr class="position-relative">
                                    <td class="px-3 py-2">
                                        @if ($article->filename && $article->directory)
                                            <img src="{{ rtrim($article->directory, '/') . '/thumbnails/' . $article->filename }}"
                                                alt="{{ $article->name }}" class="rounded object-fit-cover" width="56"
                                                height="56"
                                                onerror="this.onerror=null;this.src='{{ asset('assets/images/diorama.png') }}';">
                                        @else
                                            <img src="{{ asset('assets/images/diorama.png') }}"
                                                alt="Default article image" class="rounded object-fit-cover" width="56"
                                                height="56">
                                        @endif
                                    </td>
                                    <td class="py-3 fw-medium">
                                        <a href="{{ route('portal.articles.show', $article->id) }}"
                                            class="link-body-emphasis text-decoration-none stretched-link">
                                            {{ $article->name }}
                                        </a>
                                    </td>
                                    <td class="py-3 text-body-secondary">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($article->description), 160) }}
                                    </td>
                                    <td class="py-3 text-end pe-3">
                                        <div class="d-inline-flex gap-1 position-relative z-2">
                                            <a href="{{ route('portal.articles.edit', $article->id) }}"
                                                class="btn btn-primary btn-sm" title="Edit Article"
                                                aria-label="Edit Article">
                                                <i class="bi bi-pencil-square"></i>
                                                <span class="d-none d-md-inline ms-1">Edit</span>
                                            </a>
                                            <form action="{{ route('portal.articles.delete', $article->id) }}"
                                                method="POST" class="delete-form">
                                                @csrf
                                                <button type="submit" class="btn btn-outline-danger btn-sm"
                                                    title="Delete Article" aria-label="Delete Article">
                                                    <i class="bi bi-trash"></i>
                                                    <span class="d-none d-md-inline ms-1">Delete</span>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-body-secondary">
                                        <i class="bi bi-journal-x fs-4 d-block mb-2"></i>
                                        No articles found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($articles->hasPages())
                <div class="card-footer bg-body-tertiary border-top py-3 px-3">
                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
                        <small class="text-body-secondary">
                            Showing <span class="fw-medium">{{ $articles->firstItem() }}</span>
                            to <span class="fw-medium">{{ $articles->lastItem() }}</span>
                            of <span class="fw-medium">{{ $articles->total() }}</span> articles
                        </small>
                        <nav aria-label="Article pagination">
                            {{ $articles->links('pagination::bootstrap-5') }}
                        </nav>
                    </div>
                </div>
            @endif
        </div>

        <div class="card border-0 shadow-sm mt-4">
            <div class="card-header bg-body-tertiary text-body-secondary fw-medium py-3 px-3 d-flex justify-content-between">
                <span><i class="bi bi-trash me-2"></i>Deleted Articles</span>
                <span class="small">{{ $deleted_articles->total() }} total</span>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col" class="px-3 py-3">Thumbnail</th>
                                <th scope="col" class="py-3">Article</th>
                                <th scope="col" class="py-3">Description</th>
                                <th scope="col" class="py-3">Deleted At</th>
                                <th scope="col" class="py-3 text-end pe-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($deleted_articles as $article)
                                <tr>
                                    <td class="px-3 py-2">
                                        @if ($article->filename && $article->directory)
                                            <img src="{{ rtrim($article->directory, '/') . '/thumbnails/' . $article->filename }}"
                                                alt="{{ $article->name }}" class="rounded object-fit-cover" width="56"
                                                height="56"
                                                onerror="this.onerror=null;this.src='{{ asset('assets/images/diorama.png') }}';">
                                        @else
                                            <img src="{{ asset('assets/images/diorama.png') }}"
                                                alt="Default article image" class="rounded object-fit-cover" width="56"
                                                height="56">
                                        @endif
                                    </td>
                                    <td class="py-3 fw-medium">{{ $article->name }}</td>
                                    <td class="py-3 text-body-secondary">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($article->description), 160) }}
                                    </td>
                                    <td class="py-3 text-body-secondary">
                                        {{ $article->deleted_at->format('M j, Y') }}
                                    </td>
                                    <td class="py-3 text-end pe-3">
                                        <form action="{{ route('portal.articles.restore', $article->id) }}" method="POST"
                                            class="restore-form d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm" title="Restore Article"
                                                aria-label="Restore Article">
                                                <i class="bi bi-arrow-counterclockwise"></i>
                                                <span class="d-none d-md-inline ms-1">Restore</span>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-body-secondary">
                                        <i class="bi bi-trash fs-4 d-block mb-2"></i>
                                        No deleted articles.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($deleted_articles->hasPages())
                <div class="card-footer bg-body-tertiary border-top py-3 px-3">
                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
                        <small class="text-body-secondary">
                            Showing <span class="fw-medium">{{ $deleted_articles->firstItem() }}</span>
                            to <span class="fw-medium">{{ $deleted_articles->lastItem() }}</span>
                            of <span class="fw-medium">{{ $deleted_articles->total() }}</span> deleted articles
                        </small>
                        <nav aria-label="Deleted article pagination">
                            {{ $deleted_articles->links('pagination::bootstrap-5') }}
                        </nav>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

@section('page-scripts')
    <script>
        document.querySelectorAll('.delete-form').forEach((form) => {
            form.addEventListener('submit', function(event) {
                event.preventDefault();

                Swal.fire({
                    title: 'Delete Article?',
                    text: 'Are you sure you want to delete this article?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: 'red',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel',
                    buttonsStyling: false,
                    customClass: {
                        confirmButton: 'btn btn-danger me-2',
                        cancelButton: 'btn btn-secondary'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });

        document.querySelectorAll('.restore-form').forEach((form) => {
            form.addEventListener('submit', function(event) {
                event.preventDefault();

                Swal.fire({
                    title: 'Restore Article?',
                    text: 'This article will be active again.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, restore it!',
                    cancelButtonText: 'Cancel',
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
