@extends('web._layouts.main')

@section('content')
    @php
        $articleTitle = $article?->name ?? 'The Art of Building Creative Worlds';
        $authorName = $article ? (optional($article->user)->name ?? 'TheArticle editorial') : 'John Doe';
        $authorInitial = Str::upper(Str::substr($authorName, 0, 1));
        $readingTime = $article
            ? max(1, (int) ceil(str_word_count(strip_tags($article->description ?? '')) / 200))
            : 5;
    @endphp

    <div class="container article-detail">
        <a href="{{ route('web.articles') }}" class="back-link">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
            All articles
        </a>

        <article aria-labelledby="article-heading">
            <header class="article-header">
                @if ($article)
                    <span class="badge {{ $article->is_featured ? 'badge-featured' : 'badge-article' }}">
                        {{ $article->is_featured ? 'Featured' : 'Article' }}
                    </span>
                @else
                    <span class="badge badge-article">Article</span>
                @endif

                <h1 class="article-title" id="article-heading">{{ $articleTitle }}</h1>

                <div class="article-meta">
                    <span>
                        <i class="bi bi-person" aria-hidden="true"></i>
                        By {{ $authorName }}
                    </span>
                    <span>
                        <i class="bi bi-clock" aria-hidden="true"></i>
                        {{ $readingTime }} min read
                    </span>
                    @if ($article)
                        <span>
                            <i class="bi bi-calendar3" aria-hidden="true"></i>
                            <time datetime="{{ $article->created_at->toIso8601String() }}">
                                {{ $article->created_at->format('F j, Y') }}
                            </time>
                        </span>
                        <span>
                            <i class="bi bi-eye" aria-hidden="true"></i>
                            {{ number_format((int) ($article->view ?? 0)) }} views
                        </span>
                    @else
                        <span>
                            <i class="bi bi-collection" aria-hidden="true"></i>
                            Creativity &amp; Technology
                        </span>
                        <span>
                            <i class="bi bi-calendar3" aria-hidden="true"></i>
                            <time datetime="2026-11-09">November 9, 2026</time>
                        </span>
                    @endif
                </div>
            </header>

            <figure class="article-hero">
                @if ($article && $article->filename && $article->directory)
                    <img src="{{ rtrim($article->directory, '/') . '/' . $article->filename }}"
                        alt="{{ $article->name }}"
                        onerror="this.onerror=null;this.src='{{ asset('assets/images/diorama.png') }}';">
                @else
                    <img src="{{ asset('assets/images/diorama.png') }}"
                        alt="A creative digital landscape">
                @endif
            </figure>

            <div class="article-prose">
                @if ($article)
                    {!! $article->description !!}
                @else
                    <p>
                        Creativity has always been an essential part of how we express ourselves and understand the
                        world around us. From traditional forms of art to modern digital creations, people continue to
                        find new ways to turn their ideas into something meaningful.
                    </p>

                    <p>
                        With the advancement of technology, creating immersive digital environments has become more
                        accessible than ever. Digital tools allow creators to experiment with different concepts,
                        explore unique perspectives, and bring their imagination into reality. What once existed only
                        as an idea can now become an interactive experience that others can explore and appreciate.
                    </p>

                    <p>
                        Building a creative world takes more than simply putting things together. It requires planning,
                        patience, and attention to detail. Every element contributes to the overall experience, whether
                        it is the environment, the atmosphere, or the small details that make a creation feel alive.
                    </p>

                    <p>
                        More importantly, creativity is not limited by experience or resources. Everyone starts
                        somewhere, and every project presents an opportunity to learn something new. Sometimes, the
                        simplest ideas can lead to the most remarkable creations.
                    </p>

                    <p>
                        As technology continues to evolve, the possibilities for digital creativity will only continue
                        to grow. The best creations are those that reflect the imagination of their creators and inspire
                        others to explore their own ideas.
                    </p>
                @endif
            </div>

            <footer class="article-author">
                <div class="article-author-info">
                    <span class="article-avatar" aria-hidden="true">{{ $authorInitial }}</span>
                    <div>
                        <p class="article-author-name">{{ $authorName }}</p>
                        <p class="article-author-label">
                            {{ $article ? 'Published in TheArticle' : 'Creativity & Technology' }}
                        </p>
                    </div>
                </div>

                <a href="{{ route('web.articles') }}" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-arrow-left" aria-hidden="true"></i>
                    Back to Articles
                </a>
            </footer>
        </article>
    </div>
@endsection
