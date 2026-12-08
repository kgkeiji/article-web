@extends('web._layouts.main')

@section('content')
    <main class="flex-fill">
        <div class="container py-5">
            <h1 class="display-4 fw-bold mb-3 text-center">Articles</h1>
            <p class="lead text-primary mb-4 text-center">
                Explore stories, ideas, and perspectives worth sharing.
            </p>

            @if ($featuredArticles->isNotEmpty())
                <section class="mb-5" aria-labelledby="featured-articles-heading">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="featured-heading-mark" aria-hidden="true"></span>
                        <h2 class="h3 fw-bold mb-0" id="featured-articles-heading">Featured Articles</h2>
                    </div>

                    <div id="featuredArticlesCarousel" class="carousel slide featured-carousel"
                        @if ($featuredArticles->count() > 1) data-bs-ride="carousel" data-bs-interval="7000" @endif>
                        <div class="carousel-inner rounded-4">
                            @foreach ($featuredArticles as $article)
                                <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                    <a href="{{ route('web.article', $article->id) }}"
                                        class="featured-card d-flex flex-column flex-md-row text-decoration-none">
                                        @if ($article->filename && $article->directory)
                                            <img src="{{ rtrim($article->directory, '/') . '/' . $article->filename }}"
                                                alt="{{ $article->name }}" class="featured-card-image"
                                                onerror="this.onerror=null;this.src='{{ asset('assets/images/diorama.png') }}';">
                                        @else
                                            <img src="{{ asset('assets/images/diorama.png') }}"
                                                alt="Creative digital landscape" class="featured-card-image">
                                        @endif
                                        <div class="featured-card-content d-flex flex-column justify-content-center">
                                            <span class="badge rounded-pill text-bg-primary align-self-start mb-3">
                                                Featured
                                            </span>
                                            <h3 class="display-6 fw-bold mb-3">{{ $article->name }}</h3>
                                            <p class="text-body-secondary mb-4">
                                                {{ Str::limit(strip_tags($article->description), 220) }}
                                            </p>
                                            <div class="d-flex flex-wrap align-items-center gap-3 text-body-secondary">
                                                @if ($article->user)
                                                    <span>By {{ $article->user->name }}</span>
                                                @endif
                                                <span>{{ $article->created_at->diffForHumans() }}</span>
                                                <span class="fw-semibold text-primary">Read article <span
                                                        aria-hidden="true">&rarr;</span></span>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>

                        @if ($featuredArticles->count() > 1)
                            <div class="carousel-indicators position-static mb-0 mt-3">
                                @foreach ($featuredArticles as $article)
                                    <button type="button" data-bs-target="#featuredArticlesCarousel"
                                        data-bs-slide-to="{{ $loop->index }}" class="{{ $loop->first ? 'active' : '' }}"
                                        @if ($loop->first) aria-current="true" @endif
                                        aria-label="Show featured article {{ $loop->iteration }}"></button>
                                @endforeach
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#featuredArticlesCarousel"
                                data-bs-slide="prev" aria-label="Previous featured article">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#featuredArticlesCarousel"
                                data-bs-slide="next" aria-label="Next featured article">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            </button>
                        @endif
                    </div>
                </section>
            @endif

            <section aria-labelledby="all-articles-heading">
                <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
                    <div>
                        <h2 class="h3 fw-bold mb-1" id="all-articles-heading">All Articles</h2>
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
                        <div class="btn-group" role="group">
                            @foreach (['all' => 'All', 'featured' => 'Featured', 'recent' => 'Recent'] as $filter => $label)
                                <a href="{{ route('web.articles', $filter === 'all' ? [] : ['filter' => $filter]) }}"
                                    class="btn {{ $articleFilter === $filter ? 'btn-primary' : 'btn-outline-primary' }}"
                                    data-article-filter="{{ $filter }}"
                                    @if ($articleFilter === $filter) aria-current="page" @endif>
                                    {{ $label }}
                                </a>
                            @endforeach
                        </div>
                    </nav>
                </div>

                @if ($articles->isNotEmpty())
                    <div class="list-group gap-3" id="article-results">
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
                    <p class="text-center text-body-secondary py-4">No published articles yet.</p>
                @else
                    <p class="text-center text-body-secondary py-4">No articles found for this filter.</p>
                @endif
            </section>
        </div>
    </main>
@endsection

@section('page-styles')
    <style>
        body {
            background: #FAFAFA;
        }

        .featured-heading-mark {
            width: 4px;
            height: 1.75rem;
            border-radius: 1rem;
            background: var(--bs-primary);
        }

        .featured-carousel {
            position: relative;
        }

        .featured-card {
            min-height: 360px;
            overflow: hidden;
            color: inherit;
            background: var(--bs-body-bg);
            border: 1px solid var(--bs-border-color);
            border-radius: 1rem;
            box-shadow: 0 1rem 2.5rem rgba(33, 37, 41, .08);
        }

        .featured-card:hover h3 {
            color: var(--bs-primary);
        }

        .featured-card-image {
            width: 100%;
            max-height: 240px;
            object-fit: cover;
        }

        .featured-card-content {
            flex: 1;
            padding: clamp(1.5rem, 4vw, 3.5rem);
        }

        .featured-carousel .carousel-control-prev,
        .featured-carousel .carousel-control-next {
            top: 50%;
            bottom: auto;
            width: 2.75rem;
            height: 2.75rem;
            border-radius: 50%;
            background: rgba(33, 37, 41, .72);
            transform: translateY(-50%);
        }

        .featured-carousel .carousel-control-prev {
            left: .75rem;
        }

        .featured-carousel .carousel-control-next {
            right: .75rem;
        }

        .featured-carousel .carousel-indicators button {
            width: .65rem;
            height: .65rem;
            border: 0;
            border-radius: 50%;
            background-color: var(--bs-primary);
        }

        .article-card-image {
            width: 112px;
            height: 112px;
            flex: 0 0 112px;
            object-fit: cover;
            border-radius: .75rem;
        }

        .article-card {
            color: inherit;
            border: 1px solid var(--bs-border-color);
            border-radius: .875rem !important;
            padding: 1rem;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .article-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 .75rem 1.75rem rgba(33, 37, 41, .12) !important;
        }

        @media (min-width: 768px) {
            .featured-card-image {
                width: 44%;
                min-height: 360px;
            }
        }

        @media (max-width: 575.98px) {
            .article-card-image {
                width: 100%;
                height: 180px;
                flex-basis: auto;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .article-card {
                transition: none;
            }

            .article-card:hover {
                transform: none;
            }
        }
    </style>
@endsection
