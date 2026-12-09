@extends('web._layouts.main')

@section('content')
    <main class="d-flex flex-column">
        <!-- row 1 hero section -->
        <div class="row row-align gy-4 py-5 align-items-center justify-content-center">
            <!-- first col -->
            <div class="col-md-6 py-5">
                <h1 class="display-4 fw-bold mb-3">Article Management</h1>
                <p class="lead mb-4">
                    Manage, organize, and publish articles with ease.
                </p>
                <div class="d-flex gap-2">
                    <a href="{{ route('web.about') }}" class="btn btn-primary btn-lg">
                        See More
                    </a>
                    <a href="{{ route('web.contact') }}" class="btn btn-secondary btn-lg">
                        Know More
                    </a>
                </div>
            </div>
            <!-- second col -->
            <div class="col-md-6 text-center">
                <div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="{{ 'assets/images/diorama.png' }}" class="img-fluid d-block w-100" alt="...">
                        </div>
                        <div class="carousel-item">
                            <img src="{{ 'assets/images/background 1.jpg' }}" class="img-fluid d-block w-100"
                                alt="...">
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying"
                        data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying"
                        data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>
        </div>
        <!-- row 2 cards -->
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 g-4 py-5 text-center">
            <div class="col">
                <div class="card h-100 d-flex flex-column justify-content-center align-items-center py-5">
                    <img src="{{ 'assets/images/1 content creation.png' }}" class="card-img-top w-50 h-auto opacity-75"
                        alt="Content Creation">
                    <div class="card-body">
                        <h5 class="card-title">{{ $homeSections->get('card_1')->title ?? 'Content Creation' }}
                        </h5>
                        <p class="card-text">{!! $homeSections->get('card_1')->content ??
                            'Create, edit, and publish articles effortlessly with an organized content management system.' !!}</p>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 d-flex flex-column justify-content-center align-items-center py-5 ">
                    <img src="{{ 'assets/images/2 fresh experience.png' }}" class="card-img-top w-50 h-auto opacity-75"
                        alt="Fresh Experience">
                    <div class="card-body">
                        <h5 class="card-title">{{ $homeSections->get('card_2')->title ?? 'Fresh Experience' }}
                        </h5>
                        <p class="card-text">{!! $homeSections->get('card_2')->content ??
                            'Keep your website engaging with regularly updated articles and fresh content.' !!}</p>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 d-flex flex-column justify-content-center align-items-center py-5">
                    <img src="{{ 'assets/images/3 great community.png' }}" class="card-img-top w-50 h-auto opacity-75"
                        alt="Great Community">
                    <div class="card-body">
                        <h5 class="card-title">{{ $homeSections->get('card_3')->title ?? 'Great Community' }}</h5>
                        <p class="card-text">{!! $homeSections->get('card_3')->content ??
                            'Build stronger connections with your audience through informative and engaging articles.' !!}</p>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 d-flex flex-column justify-content-center align-items-center py-5">
                    <img src="{{ 'assets/images/4 modern design.png' }}" class="card-img-top w-50 h-auto opacity-75"
                        alt="Modern Design">
                    <div class="card-body">
                        <h5 class="card-title">{{ $homeSections->get('card_4')->title ?? 'Modern Design' }}</h5>
                        <p class="card-text">{!! $homeSections->get('card_4')->content ??
                            'Enjoy a clean, user-friendly, and responsive interface designed for seamless content management' !!}</p>
                    </div>
                </div>
            </div>
        </div>

        @if ($featuredArticles->isNotEmpty())
            <section class="py-5" aria-labelledby="featured-articles-heading">
                <div class="d-flex align-items-center gap-3 mb-4">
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

    </main>
@endsection

@section('page-styles')
    <style>
        body {
            background: #FAFAFA;
        }

        #hero-img {
            transition: all 0.3s ease;
        }

        #hero-img:hover {
            transform: scale(1.01);
        }

        .card {
            transition: all 0.3s ease;
            box-shadow: 1px 1px 4px rgba(0, 0, 0, 0.1);

        }

        .card:hover {
            transform: translateY(-5px) !important;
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
            min-height: 240px;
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

        @media (min-width: 768px) {
            .featured-card-image {
                width: 44%;
                min-height: 360px;
            }
        }

        @media (max-width: 425px) {

            .carousel-item img {
                height: 320px;
            }
        }

        @media (min-width: 1440px) {

            .carousel-item img {
                height: 520px;
            }
        }
    </style>
@endsection
