@extends('backoffice._layouts.main')

@section('content')
    <div class="d-flex">
        <main class="app-main flex-grow-1 p-3 p-md-4 p-lg-5" style="min-width:0">

            <div class="app-page-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <p class="app-page-eyebrow">Website Management</p>
                    <h1 class="app-page-title">Articles</h1>
                    <p class="app-page-description">
                        Manage article visibility and featured status.
                    </p>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex align-items-center justify-content-between gap-3 px-3 py-3">
                    <div class="d-flex align-items-center fw-semibold">
                        <span class="article-list-icon d-inline-flex align-items-center justify-content-center me-2">
                            <i class="bi bi-file-text"></i>
                        </span>
                        Article List
                    </div>
                    <span class="article-count-badge">{{ $articles->total() }} total</span>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive article-table-responsive">
                        <table class="table table-hover align-middle mb-0 article-management-table">
                            <colgroup>
                                <col class="article-name-column">
                                <col class="article-author-column">
                                <col class="article-status-column">
                                <col class="article-status-column">
                                <col class="article-date-column">
                            </colgroup>
                            <thead class="table-light">
                                <tr>
                                    <th scope="col" class="px-3 py-3">Article</th>
                                    <th scope="col" class="py-3">Author</th>
                                    <th scope="col" class="py-3 text-center">Active</th>
                                    <th scope="col" class="py-3 text-center">Featured</th>
                                    <th scope="col" class="py-3 pe-3 text-end">Created</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($articles as $article)
                                    <tr>
                                        <td class="px-3 py-3">
                                            <div class="article-name fw-semibold" title="{{ $article->name }}">
                                                {{ $article->name }}
                                            </div>
                                        </td>
                                        <td class="py-3">
                                            <div class="article-author text-body-secondary text-truncate"
                                                title="{{ $article->user->name ?? 'Unknown' }}">
                                                {{ $article->user->name ?? 'Unknown' }}
                                            </div>
                                        </td>
                                        @foreach (['is_active' => 'Active', 'is_featured' => 'Featured'] as $field => $label)
                                            <td class="py-3 text-center">
                                                <form action="{{ route('backoffice.cms.articles.toggle', $article->id) }}"
                                                    method="POST" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="field" value="{{ $field }}">
                                                    <input type="hidden" name="value" value="0">
                                                    <div class="form-check form-switch d-inline-flex mb-0">
                                                        <input class="form-check-input" type="checkbox" role="switch"
                                                            value="1" @checked($article->{$field})
                                                            aria-label="{{ $label }} status for {{ $article->name }}"
                                                            onchange="this.form.querySelector('[name=value]').value = this.checked ? '1' : '0'; this.form.submit();">
                                                    </div>
                                                </form>
                                            </td>
                                        @endforeach
                                        <td class="py-3 pe-3 text-end text-body-secondary">
                                            {{ $article->created_at?->format('M j, Y') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-body-secondary">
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
                                {{ $articles->onEachSide(1)->links('pagination::bootstrap-5') }}
                            </nav>
                        </div>
                    </div>
                @endif
            </div>
        </main>
    </div>
@endsection

@section('page-styles')
    <style>
        .article-list-icon {
            width: 2.25rem;
            height: 2.25rem;
            border-radius: 0.5rem;
            background: var(--bs-primary-bg-subtle);
            color: var(--bs-primary);
        }

        .article-count-badge {
            display: inline-flex;
            align-items: center;
            min-height: 28px;
            padding: 0.25rem 0.65rem;
            border: 1px solid var(--app-border);
            border-radius: 999px;
            background: #fff;
            color: #6c757d;
            font-size: 0.75rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .article-table-responsive {
            overflow-x: auto;
        }

        .article-management-table {
            width: 100%;
            min-width: 760px;
            table-layout: fixed;
        }

        .article-name-column {
            width: 42%;
        }

        .article-author-column {
            width: 23%;
        }

        .article-status-column {
            width: 12%;
        }

        .article-date-column {
            width: 11%;
        }

        .article-management-table tbody td {
            height: 72px;
        }

        .article-management-table tbody tr {
            transition: background-color 0.15s ease;
        }

        .article-management-table tbody tr:hover {
            background: #f8fafc;
        }

        .article-name {
            display: -webkit-box;
            overflow: hidden;
            color: #212529;
            line-height: 1.35;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
        }

        .article-author {
            max-width: 100%;
        }

        .article-management-table .form-switch {
            min-width: 42px;
            justify-content: center;
        }

        .article-management-table .form-check-input {
            width: 2.25rem;
            height: 1.25rem;
            margin: 0;
            cursor: pointer;
        }

        @media (max-width: 575.98px) {
            .article-management-table {
                min-width: 700px;
            }

            .article-name-column {
                width: 38%;
            }

            .article-author-column {
                width: 22%;
            }

            .article-status-column {
                width: 13%;
            }

            .article-date-column {
                width: 14%;
            }
        }
    </style>
@endsection
