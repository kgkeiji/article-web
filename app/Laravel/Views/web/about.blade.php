@extends('web._layouts.main')

@section('content')
    <div class="container about-page">
        <header class="page-header">
            <p class="eyebrow">Our story</p>
            <h1 class="page-title">{{ $aboutSections->get('heading')?->title ?? 'About Us' }}</h1>
            <div class="page-lead">
                {!! $aboutSections->get('heading')?->content ?? 'Manage, organize, and publish articles with ease.' !!}
            </div>
        </header>

        <section class="about-section" aria-labelledby="about-intro-heading">
            <div class="row g-4 g-lg-5 align-items-center">
                <div class="col-lg-7">
                    <p class="eyebrow">Who we are</p>
                    <h2 class="visually-hidden" id="about-intro-heading">Who we are</h2>
                    <div class="prose">
                        {!! $aboutSections->get('intro')?->content ??
                            'We are a team of passionate developers dedicated to creating amazing web applications with Laravel.' !!}
                    </div>
                </div>
                <div class="col-lg-5">
                    <figure class="about-figure">
                        <img src="{{ asset('assets/images/diorama.png') }}"
                            alt="A flat lay of an editorial workspace with a tablet, notebook, and creative tools"
                            width="740" height="476" loading="lazy">
                    </figure>
                </div>
            </div>
        </section>

        <section class="about-section" aria-labelledby="about-approach-heading">
            <div class="row g-4 g-lg-5 align-items-center">
                <div class="col-lg-5 order-lg-2">
                    <figure class="about-figure">
                        <img src="{{ asset('assets/images/background 1.jpg') }}"
                            alt="A writer working at a laptop with notes and coffee" width="693" height="442"
                            loading="lazy">
                    </figure>
                </div>
                <div class="col-lg-7 order-lg-1">
                    <p class="eyebrow">Our approach</p>
                    <h2 class="visually-hidden" id="about-approach-heading">Our approach</h2>
                    <div class="prose">
                        {!! $aboutSections->get('body')?->content ??
                            'TheArticle is a platform dedicated to sharing knowledge, exploring ideas, and bringing meaningful stories to readers. We believe that every article has the power to inform, inspire, and spark conversations. Our goal is to make discovering and sharing valuable content a simple and enjoyable experience. Whether you are looking for fresh perspectives, informative reads, or interesting topics, TheArticle brings stories together in one place.' !!}
                    </div>
                </div>
            </div>
        </section>

        <section class="about-section" aria-labelledby="mission-heading">
            <div class="mission-panel">
                <div class="row g-4 align-items-start">
                    <div class="col-lg-4">
                        <p class="eyebrow">Our purpose</p>
                        <h2 class="h3 fw-bold mb-0" id="mission-heading">Our mission</h2>
                    </div>
                    <div class="col-lg-8">
                        <div class="prose">
                            {!! $aboutSections->get('mission')?->content ??
                                'We aim to create a space where information is accessible, ideas are celebrated, and stories can reach the people who need them. Through thoughtful content and a seamless reading experience, we strive to make every visit worthwhile.' !!}
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
