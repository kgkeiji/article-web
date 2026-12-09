@extends('portal._layouts.main')

@section('content')
    <div class="app-main py-4 py-md-5">
        <div class="app-page-header">
            <p class="app-page-eyebrow">Content Management</p>
            <h1 class="app-page-title">Article Details</h1>
            <p class="app-page-description">Review the title, image, and content of this article.</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-12 col-lg-9 col-xl-8">
                <article class="card border-0 shadow-sm">
                    @if ($article->filename && $article->directory)
                        <img src="{{ rtrim($article->directory, '/') . '/' . $article->filename }}"
                            alt="{{ $article->name }}" class="card-img-top"
                            onerror="this.onerror=null;this.src='{{ asset('assets/images/diorama.png') }}';">
                    @else
                        <img src="{{ asset('assets/images/diorama.png') }}" alt="Default article image"
                            class="card-img-top">
                    @endif

                    <div class="card-body p-3 p-md-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                            <h2 class="h4 fw-bold mb-0">{{ $article->name }}</h2>
                            <div class="d-flex gap-2">
                                <span class="badge {{ $article->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                                    {{ $article->is_active ? 'Active' : 'Inactive' }}
                                </span>
                                @if ($article->is_featured)
                                    <span class="badge text-bg-primary">Featured</span>
                                @endif
                            </div>
                        </div>

                        <p class="small text-body-secondary mb-4">
                            By {{ $article->user->name ?? 'Unknown' }}
                            @if ($article->created_at)
                                &middot; {{ $article->created_at->format('M j, Y') }}
                            @endif
                        </p>

                        <div class="article-content">{!! $article->description !!}</div>
                    </div>

                    <div class="card-footer bg-white border-top py-3 px-3 px-md-4 d-flex justify-content-end gap-2">
                        <a href="{{ route('portal.articles.index') }}" class="btn btn-light border btn-sm">
                            <i class="bi bi-arrow-left me-1"></i>Back to Articles
                        </a>
                        <a href="{{ route('portal.articles.edit', $article->id) }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-pencil-square me-1"></i>Edit Article
                        </a>
                    </div>
                </article>
            </div>
        </div>
    </div>
@endsection
