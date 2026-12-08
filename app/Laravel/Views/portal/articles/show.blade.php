@extends('portal._layouts.main')

@section('content')
    <div class="container py-4 py-md-5" style="max-width: 1040px;">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <p class="text-uppercase text-primary fw-semibold small mb-1" style="letter-spacing: 0.05em;">
                    Content Management
                </p>
                <h1 class="h3 fw-bold text-dark mb-0">Article Details</h1>
            </div>
            <a href="{{ route('portal.articles.index') }}" class="btn btn-outline-secondary">Back to Articles</a>
        </div>

        <article class="card shadow-sm border-0">
            @if ($article->filename && $article->directory)
                <img src="{{ rtrim($article->directory, '/') . '/' . $article->filename }}" alt="{{ $article->name }}"
                    class="card-img-top">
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
