<footer class="site-footer">
    <div class="container py-4 py-md-5">
        <div class="row g-4 align-items-start">
            <div class="col-lg-5">
                <a href="{{ route('web.home') }}" class="d-inline-flex align-items-center gap-2 footer-brand">
                    <img src="{{ asset('assets/images/logo-dark.png') }}" alt="" width="24" height="24">
                    <span class="fst-italic">TheArticle</span>
                </a>
                <p class="footer-tagline mb-0">Stories, ideas, and perspectives worth sharing.</p>
            </div>

            <div class="col-lg-7">
                <nav class="footer-nav" aria-label="Footer navigation">
                    <a href="{{ route('web.home') }}">Home</a>
                    <a href="{{ route('web.about') }}">About</a>
                    <a href="{{ route('web.articles') }}">Articles</a>
                    <a href="{{ route('web.contact') }}">Contact</a>
                </nav>
            </div>
        </div>

        <hr class="footer-rule my-4">

        <div class="d-flex flex-column flex-sm-row justify-content-between gap-2 footer-meta">
            <p class="mb-0">&copy; {{ date('Y') }} TheArticle. All rights reserved.</p>
            <p class="mb-0">A considered home for thoughtful reading.</p>
        </div>
    </div>
</footer>
