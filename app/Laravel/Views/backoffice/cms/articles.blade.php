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
                <div
                    class="card-header bg-body-tertiary text-primary fw-medium py-3 px-3 d-flex align-items-center justify-content-between gap-3">
                    <span><i class="bi bi-journal-text me-2"></i>Article List</span>
                    <span class="text-body-secondary small">{{ $articles->total() }} total</span>
                </div>

                <div class="px-3 py-3 border-bottom">
                    <form action="{{ route('backoffice.cms.articles') }}" method="GET"
                        class="d-flex flex-wrap align-items-center gap-2">
                        <label for="article-filter" class="visually-hidden">Filter articles</label>
                        <select id="article-filter" name="filter" class="form-select article-filter-select">
                            <option value="all" @selected($filter === 'all')>All articles</option>
                            <option value="featured" @selected($filter === 'featured')>Featured</option>
                            <option value="active" @selected($filter === 'active')>Active</option>
                            <option value="inactive" @selected($filter === 'inactive')>Inactive</option>
                        </select>
                        <button type="submit" class="btn btn-primary">Apply filters</button>
                        @if ($filter !== 'all')
                            <a href="{{ route('backoffice.cms.articles') }}" class="btn btn-light border">
                                Clear filters
                            </a>
                        @endif
                    </form>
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
                                <col class="article-actions-column">
                            </colgroup>
                            <thead class="table-light">
                                <tr>
                                    <th scope="col" class="px-3 py-3">Article</th>
                                    <th scope="col" class="py-3">Author</th>
                                    <th scope="col" class="py-3 text-center">Active</th>
                                    <th scope="col" class="py-3 text-center">Featured</th>
                                    <th scope="col" class="py-3 pe-3 text-end">Created</th>
                                    <th scope="col" class="py-3 pe-3 text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($articles as $article)
                                    <tr class="position-relative">
                                        <td class="px-3 py-3">
                                            <a href="{{ route('backoffice.cms.articles.show', $article->id) }}"
                                                class="article-name fw-semibold link-body-emphasis text-decoration-none stretched-link"
                                                title="{{ $article->name }}">
                                                {{ $article->name }}
                                            </a>
                                        </td>
                                        <td class="py-3">
                                            <div class="article-author text-body-secondary text-truncate"
                                                title="{{ $article->user->name ?? 'Unknown' }}">
                                                {{ $article->user->name ?? 'Unknown' }}
                                            </div>
                                        </td>
                                        @foreach (['is_active' => 'Active', 'is_featured' => 'Featured'] as $field => $label)
                                            <td class="py-3 text-center position-relative z-2">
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
                                        <td class="py-3 pe-3 text-end">
                                            <a href="{{ route('backoffice.cms.articles.show', $article->id) }}"
                                                class="btn btn-primary btn-sm position-relative z-2">View</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-body-secondary">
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
        .article-table-responsive {
            overflow-x: auto;
        }

        .article-filter-select {
            width: auto;
            min-width: 12rem;
        }

        .article-management-table {
            width: 100%;
            min-width: 760px;
            table-layout: fixed;
        }

        .article-name-column {
            width: 34%;
        }

        .article-author-column {
            width: 19%;
        }

        .article-status-column {
            width: 10%;
        }

        .article-date-column {
            width: 13%;
        }

        .article-actions-column {
            width: 14%;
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
                min-width: 800px;
            }

            .article-name-column {
                width: 30%;
            }

            .article-author-column {
                width: 18%;
            }

            .article-status-column {
                width: 10%;
            }

            .article-date-column {
                width: 16%;
            }

            .article-actions-column {
                width: 16%;
            }
        }
    </style>
@endsection
