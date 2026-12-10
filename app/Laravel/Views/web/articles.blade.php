@extends('web._layouts.main')

@section('content')
    <div class="container articles-page">


        <header class="page-header">
            @if (session('notification-status'))
                <div class="alert alert-danger mb-4" role="alert">
                    <i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i>
                    <span>{{ session('notification-msg') }}</span>
                </div>
            @endif
            <p class="eyebrow">The collection</p>
            <h1 class="page-title">Articles</h1>
            <p class="page-lead">
                Explore stories, ideas, and perspectives worth sharing.
            </p>
        </header>

        @include('web._components.featured-articles')

        <section class="pt-4 pt-lg-5" aria-labelledby="all-articles-heading">
            <div class="section-head">
                <div>
                    <p class="eyebrow">Browse</p>
                    <h2 class="section-title mb-1" id="all-articles-heading">All Articles</h2>
                    <p class="text-body-secondary mb-0">
                        @if ($articles->total() > 0)
                            Showing {{ $articles->firstItem() }}–{{ $articles->lastItem() }} of
                            {{ $articles->total() }} articles
                        @else
                            Browse published stories and ideas.
                        @endif
                    </p>
                </div>

                <nav class="article-filters" aria-label="Filter articles">
                    @foreach (['all' => 'All', 'featured' => 'Featured', 'recent' => 'Recent'] as $filter => $label)
                        <a href="{{ route('web.articles', $filter === 'all' ? [] : ['filter' => $filter]) }}"
                            class="btn {{ $articleFilter === $filter ? 'is-active' : '' }}"
                            data-article-filter="{{ $filter }}"
                            @if ($articleFilter === $filter) aria-current="page" @endif>
                            {{ $label }}
                        </a>
                    @endforeach
                </nav>
            </div>

            @if ($articles->isNotEmpty())
                <div class="article-list" id="article-results">
                    @foreach ($articles as $article)
                        @include('web._components.article-card', ['article' => $article])
                    @endforeach
                </div>

                @if ($articles->hasPages())
                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3 mt-4">
                        <small class="text-body-secondary">
                            Page {{ $articles->currentPage() }} of {{ $articles->lastPage() }}
                        </small>
                        <nav aria-label="Article pagination">
                            {{ $articles->onEachSide(1)->links('pagination::bootstrap-5') }}
                        </nav>
                    </div>
                @endif
            @elseif ($articles->total() === 0 && $articleFilter === 'all')
                <div class="empty-state" id="article-results">
                    <i class="bi bi-journal-x" aria-hidden="true"></i>
                    <p>No published articles yet.</p>
                </div>
            @else
                <div class="empty-state" id="article-results">
                    <i class="bi bi-funnel" aria-hidden="true"></i>
                    <p>No articles found for this filter.</p>
                    <a href="{{ route('web.articles') }}" class="btn btn-sm btn-outline-primary">
                        View all articles
                    </a>
                </div>
            @endif
        </section>
    </div>
@endsection
