@extends('backoffice._layouts.main')

@section('content')
    <main class="container-fluid py-4 py-md-5">
        <div class="mb-4">
            <p class="text-uppercase text-primary fw-semibold small mb-1" style="letter-spacing: 0.05em;">
                Website Management
            </p>
            <h1 class="h3 fw-bold text-dark mb-1">Articles</h1>
            <p class="text-secondary mb-0">Manage article visibility and featured status.</p>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h2 class="h6 fw-semibold mb-0">Article List</h2>
            </div>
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
                                <td class="py-3 text-body-secondary">{{ $article->user->name ?? 'Unknown' }}</td>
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

            @if ($articles->hasPages())
                <div class="card-footer bg-white py-3">
                    {{ $articles->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </main>
@endsection