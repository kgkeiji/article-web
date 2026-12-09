@extends('backoffice._layouts.main')

@section('content')
    <div class="d-flex">
        <main class="app-main flex-grow-1 p-3 p-md-4 p-xxl-5" style="min-width:0">

            {{-- PAGE HEADER --}}
            <div class="app-page-header d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <p class="app-page-eyebrow">Administration</p>
                    <h1 class="app-page-title">Dashboard</h1>
                    <p class="app-page-description">
                        {{ now()->format('l · F j, Y') }}
                    </p>
                </div>
            </div>

            {{-- WELCOME CARD --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-3 p-md-4">
                    <div class="row align-items-center g-3">
                        <div class="col-lg-8">
                            <h2 class="h5 text-primary fw-medium mb-2">
                                Manage your articles with ease.
                            </h2>

                            <p class="text-body-secondary mb-3">
                                Keep your content organized and up to date.
                                Manage your published and featured articles
                                all in one place.
                            </p>

                            <div class="d-grid d-sm-inline-block">
                                <a href="{{ route('backoffice.cms.articles') }}" class="btn btn-primary btn-sm px-3">
                                    Manage Articles
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-4 d-none d-lg-flex justify-content-end">
                            <div class="bg-body-tertiary rounded d-flex align-items-center justify-content-center text-primary"
                                style="width: 150px; height: 120px;">
                                <i class="bi bi-journal-richtext display-3"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- STATISTICS --}}
            <div class="row row-cols-2 row-cols-md-3 row-cols-xl-5 g-3 mb-4">

                {{-- PUBLISHED --}}
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-2 p-sm-3">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <span class="small text-body-secondary fw-medium">
                                    Published
                                </span>
                                <i class="bi bi-file-earmark-check text-success fs-5"></i>
                            </div>

                            <div class="stat-value fw-semibold">{{ number_format($published_articles) }}</div>
                            <div class="small text-body-secondary mt-1">
                                Published articles
                            </div>
                        </div>
                    </div>
                </div>

                {{-- FEATURED --}}
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-2 p-sm-3">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <span class="small text-body-secondary fw-medium">
                                    Featured
                                </span>
                                <i class="bi bi-star text-warning fs-5"></i>
                            </div>

                            <div class="stat-value fw-semibold">{{ number_format($featured_articles) }}</div>
                            <div class="small text-body-secondary mt-1">
                                Highlighted articles
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ACTIVE --}}
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-2 p-sm-3">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <span class="small text-body-secondary fw-medium">
                                    Active
                                </span>
                                <i class="bi bi-toggle-on text-success fs-5"></i>
                            </div>

                            <div class="stat-value fw-semibold">{{ number_format($active_articles) }}</div>
                            <div class="small text-body-secondary mt-1">
                                Visible on the site
                            </div>
                        </div>
                    </div>
                </div>

                {{-- INACTIVE --}}
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-2 p-sm-3">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <span class="small text-body-secondary fw-medium">
                                    Inactive
                                </span>
                                <i class="bi bi-toggle-off text-secondary fs-5"></i>
                            </div>

                            <div class="stat-value fw-semibold">{{ number_format($inactive_articles) }}</div>
                            <div class="small text-body-secondary mt-1">
                                Hidden from the site
                            </div>
                        </div>
                    </div>
                </div>

                {{-- TOTAL VIEWS --}}
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-2 p-sm-3">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <span class="small text-body-secondary fw-medium">
                                    Total Views
                                </span>
                                <i class="bi bi-eye text-info fs-5"></i>
                            </div>

                            <div class="stat-value fw-semibold">{{ number_format($total_views) }}</div>
                            <div class="small text-body-secondary mt-1">
                                All article views
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>
@endsection

@section('page-styles')
    <style>
        .stat-value {
            font-size: clamp(1.15rem, 4.5vw, 1.5rem);
        }

        @supports (height: 100dvh) {
            body {
                height: 100dvh !important;
            }
        }
    </style>
@endsection
