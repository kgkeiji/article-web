<a href="{{ route('web.article', $article->id) }}"
    class="list-group-item list-group-item-action article-card d-flex flex-column flex-sm-row gap-3 shadow-sm text-decoration-none">
    @if ($article->filename && $article->directory)
        <img src="{{ rtrim($article->directory, '/') . '/thumbnails/' . $article->filename }}"
            alt="{{ $article->name }}" class="article-card-image"
            onerror="this.onerror=null;this.src='{{ asset('assets/images/diorama.png') }}';">
    @else
        <img src="{{ asset('assets/images/diorama.png') }}" alt="Creative digital landscape"
            class="article-card-image">
    @endif

    <div class="d-flex flex-column flex-grow-1">
        <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
            @if ($article->is_featured)
                <span class="badge rounded-pill text-bg-primary">Featured</span>
            @else
                <span class="badge rounded-pill text-bg-light border text-body-secondary">Article</span>
            @endif
            <small class="text-body-secondary text-nowrap">{{ $article->created_at->diffForHumans() }}</small>
        </div>
        <h3 class="h5 fw-bold mb-2">{{ $article->name }}</h3>
        <p class="text-body-secondary mb-3">{{ Str::limit(strip_tags($article->description), 180) }}</p>
        <div class="d-flex justify-content-between align-items-center gap-2 mt-auto">
            @if ($article->user)
                <small class="text-body-secondary">By {{ $article->user->name }}</small>
            @else
                <span></span>
            @endif
            <span class="small fw-semibold text-primary">Read more <span aria-hidden="true">&rarr;</span></span>
        </div>
    </div>
</a>
