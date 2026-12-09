@extends('backoffice._layouts.main')

@section('content')
    <main class="app-main flex-grow-1 p-3 p-md-4 p-lg-5" style="min-width:0">
        <div class="app-page-header">
            <p class="app-page-eyebrow">Website Management</p>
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
                            <div class="d-flex flex-wrap gap-3">
                                @foreach (['is_active' => 'Active', 'is_featured' => 'Featured'] as $field => $label)
                                    <form action="{{ route('backoffice.cms.articles.toggle', $article->id) }}"
                                        method="POST" class="d-inline-flex align-items-center">
                                        @csrf
                                        <input type="hidden" name="field" value="{{ $field }}">
                                        <input type="hidden" name="value" value="0">
                                        <input type="hidden" name="return_to" value="show">
                                        <div class="form-check form-switch d-inline-flex align-items-center gap-2 mb-0">
                                            <input class="form-check-input m-0" type="checkbox" role="switch"
                                                id="{{ $field }}-{{ $article->id }}" value="1"
                                                @checked($article->{$field})
                                                aria-label="{{ $label }} status for {{ $article->name }}"
                                                onchange="this.form.querySelector('[name=value]').value = this.checked ? '1' : '0'; this.form.submit();">
                                            <label class="form-check-label" for="{{ $field }}-{{ $article->id }}">
                                                {{ $label }}
                                            </label>
                                        </div>
                                    </form>
                                @endforeach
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

                    <div class="card-footer bg-white border-top py-3 px-3 px-md-4 d-flex justify-content-end">
                        <a href="{{ route('backoffice.cms.articles') }}" class="btn btn-light border btn-sm">
                            <i class="bi bi-arrow-left me-1"></i>Back to Articles
                        </a>
                    </div>
                </article>
            </div>
        </div>
    </main>
@endsection
