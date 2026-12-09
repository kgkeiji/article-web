@extends('portal._layouts.main')

@section('content')
    <div class="app-main py-4 py-md-5">
        <div class="app-page-header d-flex justify-content-between align-items-start gap-3">
            <div>
                <p class="app-page-eyebrow">
                    Content Management
                </p>
                <h1 class="app-page-title">Article Details</h1>
                <p class="app-page-description">Review the title, image, and content of this article.</p>
            </div>
            <a href="{{ route('portal.articles.index') }}" class="btn btn-outline-secondary">Back to Articles</a>
        </div>

        <article class="card shadow-sm border-0">
            @if ($article->filename && $article->directory)
                <img src="{{ rtrim($article->directory, '/') . '/' . $article->filename }}" alt="{{ $article->name }}"
                    class="card-img-top"
                    onerror="this.onerror=null;this.src='{{ asset('assets/images/diorama.png') }}';">
            @else
                <img src="{{ asset('assets/images/diorama.png') }}" alt="Default article image" class="card-img-top">
            @endif
            <div class="card-body p-4">
                <h2 class="h4 fw-bold mb-3">{{ $article->name }}</h2>
                <div class="article-content">{!! $article->description !!}</div>
            </div>
            <div class="card-footer bg-white text-end">
                <a href="{{ route('portal.articles.edit', $article->id) }}" class="btn btn-primary">
                    Edit Article
                </a>
            </div>
        </article>
    </div>
@endsection
