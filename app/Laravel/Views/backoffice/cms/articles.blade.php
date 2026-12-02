@extends('backoffice._layouts.main')

@section('content')
    <div class="d-flex">
        <main class="flex-grow-1 p-3 p-md-4 p-lg-5" style="min-width:0">

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <div>
                    <h3 class="fw-medium mb-1">Articles</h3>
                    <p class="text-primary small mb-0">
                        Manage article visibility and featured status.
                    </p>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-body-tertiary text-primary fw-medium py-3 px-3">
                    <i class="bi bi-file-text me-2"></i>Article List
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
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
                                        <td class="px-3 py-3 fw-medium">{{ $article->name }}</td>
                                        <td class="py-3 text-body-secondary">{{ $article->user->name ?? 'Unknown' }}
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
