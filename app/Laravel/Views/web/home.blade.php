@extends('web._layouts.main')

@section('content')
    <div class="container">
        @include('web._components.featured-articles')

        <section class="hero" aria-labelledby="hero-heading">
            <div class="row gy-5 align-items-center">
                <div class="col-lg-6">
                    <p class="eyebrow">Editorial publishing</p>
                    <h1 class="hero-title" id="hero-heading">Articles, managed with care.</h1>
                    <p class="hero-lead">
                        Write, organize, and publish stories in one place — from the first draft to the front page.
                    </p>
                    <div class="hero-actions">
                        <a href="{{ route('web.articles') }}" class="btn btn-primary btn-lg">
                            Explore articles
                            <i class="bi bi-arrow-right" aria-hidden="true"></i>
                        </a>
                        <a href="{{ route('web.about') }}" class="btn btn-outline-primary btn-lg">
                            About TheArticle
                        </a>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div id="homeHeroCarousel" class="carousel slide hero-carousel" data-bs-touch="true">
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <img src="{{ asset('assets/images/background 1.jpg') }}"
                                    alt="A writer working at a laptop with notes and coffee" width="693" height="442"
                                    fetchpriority="high">
                            </div>
                            <div class="carousel-item">
                                <img src="{{ asset('assets/images/diorama.png') }}"
                                    alt="A desk arranged with a tablet, notebook, and creative tools" width="740"
                                    height="476" loading="lazy">
                            </div>
                        </div>

                        <div class="carousel-indicators">
                            <button type="button" data-bs-target="#homeHeroCarousel" data-bs-slide-to="0"
                                class="active" aria-current="true" aria-label="Show first image"></button>
                            <button type="button" data-bs-target="#homeHeroCarousel" data-bs-slide-to="1"
                                aria-label="Show second image"></button>
                        </div>

                        <button class="carousel-control-prev" type="button" data-bs-target="#homeHeroCarousel"
                            data-bs-slide="prev">
                            <i class="bi bi-chevron-left" aria-hidden="true"></i>
                            <span class="visually-hidden">Previous image</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#homeHeroCarousel"
                            data-bs-slide="next">
                            <i class="bi bi-chevron-right" aria-hidden="true"></i>
                            <span class="visually-hidden">Next image</span>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <section class="platform-section" aria-labelledby="platform-heading">
            <div class="row g-4 g-lg-5">
                <div class="col-lg-4">
                    <div class="platform-intro">
                        <p class="eyebrow">The platform</p>
                        <h2 id="platform-heading">Everything you need to publish with confidence.</h2>
                        <p class="platform-copy mb-0">
                            A focused workspace for writing, organizing, and sharing stories — designed to keep the
                            attention on the work that matters.
                        </p>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="row row-cols-1 row-cols-sm-2 g-3">
                        <div class="col">
                            <div class="feature-card">
                                <img src="{{ asset('assets/images/1 content creation.png') }}" alt=""
                                    class="feature-icon" width="48" height="48" loading="lazy">
                                <h3>{{ $homeSections->get('card_1')?->title ?? 'Content Creation' }}</h3>
                                <p>{!! $homeSections->get('card_1')?->content ??
                                    'Create, edit, and publish articles effortlessly with an organized content management system.' !!}</p>
                            </div>
                        </div>
                        <div class="col">
                            <div class="feature-card">
                                <img src="{{ asset('assets/images/2 fresh experience.png') }}" alt=""
                                    class="feature-icon" width="48" height="48" loading="lazy">
                                <h3>{{ $homeSections->get('card_2')?->title ?? 'Fresh Experience' }}</h3>
                                <p>{!! $homeSections->get('card_2')?->content ??
                                    'Keep your website engaging with regularly updated articles and fresh content.' !!}</p>
                            </div>
                        </div>
                        <div class="col">
                            <div class="feature-card">
                                <img src="{{ asset('assets/images/3 great community.png') }}" alt=""
                                    class="feature-icon" width="48" height="48" loading="lazy">
                                <h3>{{ $homeSections->get('card_3')?->title ?? 'Great Community' }}</h3>
                                <p>{!! $homeSections->get('card_3')?->content ??
                                    'Build stronger connections with your audience through informative and engaging articles.' !!}</p>
                            </div>
                        </div>
                        <div class="col">
                            <div class="feature-card">
                                <img src="{{ asset('assets/images/4 modern design.png') }}" alt=""
                                    class="feature-icon" width="48" height="48" loading="lazy">
                                <h3>{{ $homeSections->get('card_4')?->title ?? 'Modern Design' }}</h3>
                                <p>{!! $homeSections->get('card_4')?->content ??
                                    'Enjoy a clean, user-friendly, and responsive interface designed for seamless content management' !!}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
