@if ($featuredArticles->isNotEmpty())
    <section class="featured-section" aria-labelledby="featured-articles-heading">
        <div class="section-head">
            <div>
                <p class="eyebrow mb-2">Editors' picks</p>
                <h2 class="section-title mb-0" id="featured-articles-heading">Featured Articles</h2>
            </div>
            <a href="{{ route('web.articles', ['filter' => 'featured']) }}"
                class="btn btn-sm btn-outline-primary">
                View all featured
                <i class="bi bi-arrow-right" aria-hidden="true"></i>
            </a>
        </div>

        <div id="featuredArticlesCarousel" class="carousel slide featured-carousel">
            <div class="carousel-inner">
                @foreach ($featuredArticles as $article)
                    <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                        <article class="featured-card">
                            <a href="{{ route('web.article', $article->id) }}" class="featured-card-link">
                                <div class="featured-card-media">
                                    @if ($article->filename && $article->directory)
                                        <img src="{{ rtrim($article->directory, '/') . '/' . $article->filename }}"
                                            alt="" loading="lazy"
                                            onerror="this.onerror=null;this.src='{{ asset('assets/images/diorama.png') }}';">
                                    @else
                                        <img src="{{ asset('assets/images/diorama.png') }}" alt="" loading="lazy">
                                    @endif
                                </div>

                                <div class="featured-card-content">
                                    <div class="featured-card-meta">
                                        <span class="badge badge-featured">Featured</span>
                                        <time datetime="{{ $article->created_at->toIso8601String() }}">
                                            {{ $article->created_at->diffForHumans() }}
                                        </time>
                                    </div>

                                    <h3 class="featured-card-title">{{ $article->name }}</h3>
                                    <p class="featured-card-excerpt">
                                        {{ Str::limit(strip_tags($article->description), 220) }}
                                    </p>

                                    <div class="featured-card-footer">
                                        @if ($article->user)
                                            <span>By {{ $article->user->name }}</span>
                                        @else
                                            <span>TheArticle editorial</span>
                                        @endif
                                        <span class="featured-card-cta">
                                            Read article
                                            <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                        </span>
                                    </div>
                                </div>
                            </a>
                        </article>
                    </div>
                @endforeach
            </div>

            @if ($featuredArticles->count() > 1)
                <div class="carousel-indicators">
                    @foreach ($featuredArticles as $article)
                        <button type="button" data-bs-target="#featuredArticlesCarousel"
                            data-bs-slide-to="{{ $loop->index }}" class="{{ $loop->first ? 'active' : '' }}"
                            @if ($loop->first) aria-current="true" @endif
                            aria-label="Show featured article {{ $loop->iteration }}"></button>
                    @endforeach
                </div>

                <button class="carousel-control-prev" type="button" data-bs-target="#featuredArticlesCarousel"
                    data-bs-slide="prev">
                    <i class="bi bi-chevron-left" aria-hidden="true"></i>
                    <span class="visually-hidden">Previous featured article</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#featuredArticlesCarousel"
                    data-bs-slide="next">
                    <i class="bi bi-chevron-right" aria-hidden="true"></i>
                    <span class="visually-hidden">Next featured article</span>
                </button>
            @endif
        </div>
    </section>
@endif
