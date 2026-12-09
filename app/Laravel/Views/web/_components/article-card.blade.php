<article class="article-card">
    <a href="{{ route('web.article', $article->id) }}" class="article-card-link">
        <div class="article-card-media">
            @if ($article->filename && $article->directory)
                <img src="{{ rtrim($article->directory, '/') . '/thumbnails/' . $article->filename }}"
                    alt="" loading="lazy"
                    onerror="this.onerror=null;this.src='{{ asset('assets/images/diorama.png') }}';">
            @else
                <img src="{{ asset('assets/images/diorama.png') }}" alt="" loading="lazy">
            @endif
        </div>

        <div class="article-card-body">
            <div class="article-card-meta">
                @if ($article->is_featured)
                    <span class="badge badge-featured">Featured</span>
                @else
                    <span class="badge badge-article">Article</span>
                @endif
                <time datetime="{{ $article->created_at->toIso8601String() }}">
                    {{ $article->created_at->diffForHumans() }}
                </time>
            </div>

            <h3 class="article-card-title">{{ $article->name }}</h3>
            <p class="article-card-excerpt">{{ Str::limit(strip_tags($article->description), 180) }}</p>

            <div class="article-card-footer">
                @if ($article->user)
                    <span>By {{ $article->user->name }}</span>
                @else
                    <span>TheArticle editorial</span>
                @endif
                <span class="article-card-cta">
                    Read article
                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </span>
            </div>
        </div>
    </a>
</article>
