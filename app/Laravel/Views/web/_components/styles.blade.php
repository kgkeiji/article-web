<style>
    :root {
        --app-primary: #0d6efd;
        --app-primary-dark: #0a58ca;
        --app-primary-tint: #e7f1ff;
        --app-ink: #212529;
        --app-body: #495057;
        --app-muted: #6c757d;
        --app-canvas: #fafafa;
        --app-surface: #ffffff;
        --app-border: #dee2e6;
        --app-border-soft: #e9ecef;
        --app-radius-sm: 0.375rem;
        --app-radius: 0.75rem;
        --app-radius-lg: 1rem;
        --app-shadow: 0 1px 3px rgba(33, 37, 41, 0.06);
        --app-shadow-hover: 0 14px 40px rgba(33, 37, 41, 0.1);
    }

    body {
        display: flex !important;
        flex-direction: column !important;
        min-height: 100vh !important;
        background: var(--app-canvas);
        color: var(--app-ink);
        font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        -webkit-font-smoothing: antialiased;
    }

    .site-main {
        flex: 1 0 auto;
    }

    h1,
    h2,
    h3,
    h4,
    h5,
    h6 {
        color: var(--app-ink);
        line-height: 1.2;
        letter-spacing: -0.02em;
    }

    .container {
        max-width: 1140px;
    }

    [id] {
        scroll-margin-top: 90px;
    }

    .skip-link {
        position: fixed;
        top: -100px;
        left: 1rem;
        z-index: 2000;
        padding: 0.75rem 1rem;
        color: #fff;
        background: var(--app-primary);
        border-radius: 0.5rem;
        font-weight: 600;
        text-decoration: none;
    }

    .skip-link:focus {
        top: 1rem;
    }

    a:focus-visible,
    button:focus-visible,
    .btn:focus-visible,
    .form-control:focus-visible,
    .form-select:focus-visible {
        outline: 3px solid rgba(13, 110, 253, 0.28);
        outline-offset: 2px;
    }

    .eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 0.75rem;
        color: var(--app-primary-dark);
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.12em;
        line-height: 1.2;
        text-transform: uppercase;
    }

    .eyebrow::before {
        width: 1.5rem;
        height: 2px;
        background: var(--app-primary);
        border-radius: 2px;
        content: "";
    }

    .page-header {
        padding: clamp(2.75rem, 6vw, 4.5rem) 0 clamp(1.75rem, 3vw, 2.75rem);
    }

    .page-title {
        max-width: 18ch;
        margin-bottom: 1rem;
        font-size: clamp(2.5rem, 5vw, 3.75rem);
        font-weight: 700;
        letter-spacing: -0.04em;
        line-height: 1.05;
        text-wrap: balance;
    }

    .page-lead {
        max-width: 42rem;
        margin-bottom: 0;
        color: var(--app-body);
        font-size: clamp(1.05rem, 2vw, 1.2rem);
        line-height: 1.7;
    }

    .section-title {
        font-size: clamp(1.5rem, 3vw, 2rem);
        font-weight: 700;
        letter-spacing: -0.03em;
        line-height: 1.2;
    }

    .section-head {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    /* Site header */
    .site-header {
        position: sticky;
        top: 0;
        z-index: 1030;
        background: var(--app-surface);
        border-bottom: 1px solid rgba(33, 37, 41, 0.08);
    }

    .site-header .navbar {
        min-height: 72px;
    }

    .navbar-brand {
        color: var(--app-ink);
        font-weight: 700;
        letter-spacing: -0.025em;
        text-decoration: none;
    }

    .navbar-brand:hover {
        color: var(--app-ink);
    }

    .brand-logo {
        width: 28px;
        height: 28px;
        object-fit: contain;
    }

    .brand-wordmark {
        font-size: 1.25rem;
        line-height: 1;
    }

    .navbar .nav-link {
        padding: 0.5rem 0.8rem !important;
        color: var(--app-body);
        border-radius: 0.5rem;
        font-size: 0.9375rem;
        font-weight: 500;
    }

    .navbar .nav-link:hover,
    .navbar .nav-link:focus {
        color: var(--app-primary-dark);
        background: #f8f9fa;
    }

    .navbar .nav-link.active {
        color: var(--app-primary-dark) !important;
        background: var(--app-primary-tint);
    }

    .navbar-toggler {
        padding: 0.45rem 0.55rem;
        color: var(--app-ink);
        border: 1px solid var(--app-border);
        border-radius: 0.5rem;
    }

    .navbar-toggler:focus {
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.12);
    }

    .account-toggle {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        min-height: 40px;
        padding: 0.25rem 0.35rem 0.25rem 0.85rem;
        color: var(--app-ink);
        background: var(--app-surface);
        border: 1px solid var(--app-border);
        border-radius: 999px;
        font-size: 0.9rem;
        font-weight: 500;
    }

    .account-toggle:hover,
    .account-toggle:focus {
        border-color: #adb5bd;
        background: #f8f9fa;
    }

    .account-name {
        max-width: 9rem;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .account-chevron {
        color: var(--app-muted);
        font-size: 0.7rem;
    }

    .account-avatar {
        display: grid;
        place-items: center;
        width: 30px;
        height: 30px;
        color: var(--app-primary-dark);
        background: var(--app-primary-tint);
        border-radius: 50%;
        font-size: 1rem;
    }

    @media (max-width: 991.98px) {
        #navbarSupportedContent {
            position: absolute;
            top: calc(100% + 0.5rem);
            right: 0;
            left: 0;
            z-index: 1025;
            max-height: calc(100vh - 90px);
            padding: 0.75rem;
            overflow-y: auto;
            background: var(--app-surface);
            border: 1px solid var(--app-border);
            border-radius: var(--app-radius);
            box-shadow: 0 0.5rem 1.25rem rgba(33, 37, 41, 0.12);
        }

        #navbarSupportedContent .navbar-nav {
            width: 100%;
        }

        #navbarSupportedContent .nav-link {
            padding: 0.65rem 0.75rem !important;
        }

        #navbarSupportedContent > div {
            margin-top: 0.75rem;
            padding-top: 0.75rem;
            border-top: 1px solid var(--app-border);
        }

        #navbarSupportedContent .dropdown-menu {
            position: static;
            width: 100%;
            margin-top: 0.5rem;
        }

        #navbarSupportedContent .dropdown {
            width: 100%;
        }

        .account-toggle {
            width: 100%;
            justify-content: space-between;
            padding-left: 1rem;
        }

        .account-name {
            display: inline !important;
            max-width: none;
        }
    }

    /* Buttons, badges, alerts */
    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        min-height: 40px;
        border-radius: 0.5rem;
        font-weight: 600;
    }

    .btn-sm {
        min-height: 34px;
        font-size: 0.875rem;
    }

    .btn-lg {
        min-height: 48px;
        padding-inline: 1.25rem;
    }

    .badge {
        padding: 0.42em 0.7em;
        border-radius: 999px;
        font-size: 0.6875rem;
        font-weight: 700;
        letter-spacing: 0.035em;
        line-height: 1.2;
        text-transform: uppercase;
    }

    .badge-featured {
        color: var(--app-primary-dark);
        background: var(--app-primary-tint);
        border: 1px solid #cfe2ff;
    }

    .badge-article {
        color: var(--app-muted);
        background: var(--app-surface);
        border: 1px solid var(--app-border);
    }

    .alert {
        display: flex;
        align-items: flex-start;
        gap: 0.65rem;
        padding: 0.9rem 1rem;
        border: 1px solid transparent;
        border-radius: 0.625rem;
    }

    .alert i {
        margin-top: 0.1rem;
        font-size: 1.05rem;
    }

    .dropdown-menu {
        padding: 0.35rem;
        border: 1px solid var(--app-border);
        border-radius: 0.625rem;
        box-shadow: 0 0.5rem 1.25rem rgba(33, 37, 41, 0.12);
    }

    .dropdown-item {
        border-radius: 0.375rem;
    }

    /* Forms */
    .form-label {
        margin-bottom: 0.45rem;
        color: #343a40;
        font-size: 0.875rem;
        font-weight: 600;
    }

    .form-control,
    .form-select {
        min-height: 44px;
        padding: 0.625rem 0.875rem;
        color: var(--app-ink);
        background-color: var(--app-surface);
        border-color: #ced4da;
        border-radius: 0.5rem;
    }

    .form-control::placeholder {
        color: #adb5bd;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: var(--app-primary);
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.12);
    }

    textarea.form-control {
        min-height: 140px;
        resize: vertical;
    }

    .invalid-feedback {
        font-size: 0.8125rem;
    }

    .form-control.is-invalid,
    .form-select.is-invalid {
        border-color: #dc3545;
    }

    .required-mark {
        margin-left: 0.15rem;
        color: #dc3545;
    }

    /* Home hero */
    .hero {
        padding: clamp(3rem, 6vw, 5.5rem) 0 clamp(3rem, 6vw, 4.75rem);
    }

    .hero-title {
        max-width: 11ch;
        margin-bottom: 1.25rem;
        font-size: clamp(2.6rem, 5.6vw, 4.4rem);
        font-weight: 700;
        letter-spacing: -0.045em;
        line-height: 1.02;
        text-wrap: balance;
    }

    .hero-lead {
        max-width: 34rem;
        margin-bottom: 1.75rem;
        color: var(--app-body);
        font-size: clamp(1.05rem, 2vw, 1.25rem);
        line-height: 1.7;
    }

    .hero-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
    }

    .hero-carousel .carousel-inner {
        overflow: hidden;
        background: var(--app-surface);
        border: 1px solid var(--app-border);
        border-radius: var(--app-radius-lg);
        box-shadow: var(--app-shadow);
    }

    .hero-carousel .carousel-item img {
        display: block;
        width: 100%;
        height: auto;
        aspect-ratio: 4 / 3;
        object-fit: cover;
    }

    .hero-carousel .carousel-control-prev,
    .hero-carousel .carousel-control-next {
        top: 50%;
        bottom: auto;
        width: 2.5rem;
        height: 2.5rem;
        opacity: 1;
        color: var(--app-ink);
        background: var(--app-surface);
        border: 1px solid var(--app-border);
        border-radius: 50%;
        box-shadow: 0 0.25rem 0.75rem rgba(33, 37, 41, 0.14);
        transform: translateY(-50%);
    }

    .hero-carousel .carousel-control-prev {
        left: 0.85rem;
    }

    .hero-carousel .carousel-control-next {
        right: 0.85rem;
    }

    .hero-carousel .carousel-control-prev:hover,
    .hero-carousel .carousel-control-next:hover {
        color: var(--app-primary-dark);
        background: var(--app-primary-tint);
        border-color: #b6d4fe;
    }

    .hero-carousel .carousel-control-prev i,
    .hero-carousel .carousel-control-next i {
        font-size: 1.05rem;
    }

    .hero-carousel .carousel-indicators {
        position: static;
        gap: 0.15rem;
        margin: 1rem 0 0;
    }

    .hero-carousel .carousel-indicators [data-bs-target] {
        width: 0.5rem;
        height: 0.5rem;
        margin: 0 0.2rem;
        background-color: var(--app-primary);
        border: 0;
        border-radius: 50%;
        opacity: 0.25;
        transition: opacity 0.15s ease;
    }

    .hero-carousel .carousel-indicators .active {
        opacity: 1;
    }

    /* Home platform features */
    .platform-section {
        padding: clamp(3rem, 6vw, 5rem) 0;
        border-top: 1px solid var(--app-border-soft);
    }

    .platform-intro {
        max-width: 24rem;
    }

    .platform-intro h2 {
        margin-bottom: 1rem;
        font-size: clamp(1.75rem, 3vw, 2.25rem);
        letter-spacing: -0.035em;
    }

    .platform-copy {
        color: var(--app-body);
        line-height: 1.7;
    }

    .feature-card {
        height: 100%;
        padding: 1.5rem;
        background: var(--app-surface);
        border: 1px solid var(--app-border);
        border-radius: var(--app-radius);
        box-shadow: var(--app-shadow);
    }

    .feature-icon {
        width: 48px;
        height: 48px;
        margin-bottom: 1rem;
        padding: 0.35rem;
        object-fit: contain;
        background: #f8f9fa;
        border-radius: 0.5rem;
    }

    .feature-card h3 {
        margin-bottom: 0.5rem;
        font-size: 1rem;
        font-weight: 700;
        letter-spacing: -0.015em;
    }

    .feature-card p {
        margin: 0;
        color: var(--app-body);
        font-size: 0.9rem;
        line-height: 1.65;
    }

    /* Featured articles */
    .featured-section {
        padding: clamp(3rem, 6vw, 5rem) 0;
        border-top: 1px solid var(--app-border-soft);
    }

    .container > .featured-section:first-child {
        padding-top: clamp(2rem, 4vw, 3rem);
        border-top: 0;
    }

    .featured-carousel {
        position: relative;
    }

    .featured-carousel .carousel-inner {
        border-radius: var(--app-radius-lg);
    }

    .featured-card {
        height: 100%;
        overflow: hidden;
        background: var(--app-surface);
        border: 1px solid var(--app-border);
        border-radius: var(--app-radius-lg);
        box-shadow: var(--app-shadow);
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .featured-card:hover {
        border-color: #adb5bd;
        box-shadow: var(--app-shadow-hover);
    }

    .featured-card-link {
        display: flex;
        flex-direction: column;
        height: 100%;
        color: inherit;
        text-decoration: none;
    }

    .featured-card-media {
        overflow: hidden;
        flex-shrink: 0;
        background: #f1f3f5;
    }

    .featured-card-media img {
        display: block;
        width: 100%;
        height: auto;
        aspect-ratio: 16 / 10;
        object-fit: cover;
    }

    .featured-card-content {
        display: flex;
        flex: 1;
        flex-direction: column;
        padding: clamp(1.5rem, 4vw, 2.75rem);
    }

    .featured-card-meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1rem;
        color: var(--app-muted);
        font-size: 0.8125rem;
    }

    .featured-card-title {
        margin-bottom: 0.9rem;
        font-size: clamp(1.5rem, 3vw, 2.25rem);
        font-weight: 700;
        letter-spacing: -0.03em;
        line-height: 1.18;
    }

    .featured-card:hover .featured-card-title {
        color: var(--app-primary-dark);
    }

    .featured-card-excerpt {
        display: -webkit-box;
        margin-bottom: 1.5rem;
        overflow: hidden;
        color: var(--app-body);
        line-height: 1.7;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 3;
    }

    .featured-card-footer {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-top: auto;
        color: var(--app-muted);
        font-size: 0.875rem;
    }

    .featured-card-cta {
        color: var(--app-primary);
        font-weight: 600;
        white-space: nowrap;
    }

    .featured-carousel .carousel-control-prev,
    .featured-carousel .carousel-control-next {
        top: 50%;
        bottom: auto;
        width: 2.5rem;
        height: 2.5rem;
        opacity: 1;
        color: var(--app-ink);
        background: var(--app-surface);
        border: 1px solid var(--app-border);
        border-radius: 50%;
        box-shadow: 0 0.25rem 0.75rem rgba(33, 37, 41, 0.14);
        transform: translateY(-50%);
    }

    .featured-carousel .carousel-control-prev {
        left: 0.85rem;
    }

    .featured-carousel .carousel-control-next {
        right: 0.85rem;
    }

    .featured-carousel .carousel-control-prev:hover,
    .featured-carousel .carousel-control-next:hover {
        color: var(--app-primary-dark);
        background: var(--app-primary-tint);
        border-color: #b6d4fe;
    }

    .featured-carousel .carousel-control-prev i,
    .featured-carousel .carousel-control-next i {
        font-size: 1.05rem;
    }

    .featured-carousel .carousel-indicators {
        position: static;
        gap: 0.15rem;
        margin: 1rem 0 0;
    }

    .featured-carousel .carousel-indicators [data-bs-target] {
        width: 0.5rem;
        height: 0.5rem;
        margin: 0 0.2rem;
        background-color: var(--app-primary);
        border: 0;
        border-radius: 50%;
        opacity: 0.25;
        transition: opacity 0.15s ease;
    }

    .featured-carousel .carousel-indicators .active {
        opacity: 1;
    }

    /* Article discovery */
    .articles-page {
        padding-bottom: clamp(3rem, 6vw, 5rem);
    }

    .article-filters {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .article-filters .btn {
        min-height: 38px;
        padding: 0.45rem 1rem;
        color: var(--app-body);
        background: var(--app-surface);
        border: 1px solid var(--app-border);
        border-radius: 999px;
        font-size: 0.875rem;
        font-weight: 600;
    }

    .article-filters .btn:hover {
        color: var(--app-ink);
        background: #f8f9fa;
        border-color: #adb5bd;
    }

    .article-filters .btn.is-active {
        color: #fff;
        background: var(--app-primary);
        border-color: var(--app-primary);
    }

    .article-list {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .article-card {
        overflow: hidden;
        background: var(--app-surface);
        border: 1px solid var(--app-border);
        border-radius: var(--app-radius);
        box-shadow: var(--app-shadow);
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .article-card:hover {
        border-color: #adb5bd;
        box-shadow: var(--app-shadow-hover);
    }

    .article-card-link {
        display: flex;
        flex-direction: row;
        align-items: flex-start;
        gap: 0.9rem;
        height: 100%;
        padding: 1rem;
        color: inherit;
        text-decoration: none;
    }

    .article-card-media {
        flex: 0 0 128px;
        width: 128px;
        overflow: hidden;
        background: #f1f3f5;
        border-radius: 0.5rem;
    }

    .article-card-media img {
        display: block;
        width: 100%;
        height: auto;
        aspect-ratio: 4 / 3;
        object-fit: cover;
    }

    .article-card-body {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }

    .article-card-meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 0.6rem;
        color: var(--app-muted);
        font-size: 0.8125rem;
    }

    .article-card-title {
        margin-bottom: 0.5rem;
        font-size: 1.25rem;
        font-weight: 700;
        letter-spacing: -0.02em;
        line-height: 1.3;
    }

    .article-card:hover .article-card-title {
        color: var(--app-primary-dark);
    }

    .article-card-excerpt {
        display: -webkit-box;
        margin-bottom: 1rem;
        overflow: hidden;
        color: var(--app-body);
        line-height: 1.65;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
    }

    .article-card-footer {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-top: auto;
        color: var(--app-muted);
        font-size: 0.875rem;
    }

    .article-card-cta {
        color: var(--app-primary);
        font-weight: 600;
        white-space: nowrap;
    }

    .empty-state {
        padding: clamp(2.5rem, 6vw, 4rem) 1.5rem;
        text-align: center;
        background: var(--app-surface);
        border: 1px dashed #ced4da;
        border-radius: var(--app-radius);
    }

    .empty-state i {
        display: block;
        margin-bottom: 0.9rem;
        color: var(--app-muted);
        font-size: 2rem;
    }

    .empty-state p {
        margin-bottom: 1rem;
        color: var(--app-muted);
    }

    .empty-state p:last-child {
        margin-bottom: 0;
    }

    .pagination {
        --bs-pagination-color: var(--app-body);
        --bs-pagination-border-color: var(--app-border);
        --bs-pagination-hover-bg: #f8f9fa;
        --bs-pagination-focus-box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.12);
        --bs-pagination-active-bg: var(--app-primary);
        --bs-pagination-active-border-color: var(--app-primary);
        gap: 0.25rem;
        margin-bottom: 0;
    }

    .page-link {
        margin: 0;
        border-radius: var(--app-radius-sm) !important;
        font-weight: 500;
    }

    /* Article detail */
    .article-detail {
        padding-bottom: clamp(3rem, 6vw, 5rem);
    }

    .article-header {
        max-width: 900px;
        margin: 0 auto;
        padding-top: clamp(2rem, 4vw, 3rem);
    }

    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        margin-bottom: 1.25rem;
        color: var(--app-muted);
        font-size: 0.9rem;
        font-weight: 600;
        text-decoration: none;
    }

    .back-link:hover {
        color: var(--app-primary-dark);
    }

    .article-title {
        max-width: 900px;
        margin: 0.75rem 0 1rem;
        font-size: clamp(2rem, 5vw, 3.4rem);
        font-weight: 700;
        letter-spacing: -0.035em;
        line-height: 1.1;
        text-wrap: balance;
    }

    .article-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem 1.25rem;
        color: var(--app-muted);
        font-size: 0.875rem;
    }

    .article-meta span {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
    }

    .article-hero {
        max-width: 1000px;
        margin: 2rem auto 0;
    }

    .article-hero img {
        display: block;
        width: 100%;
        height: auto;
        aspect-ratio: 21 / 9;
        object-fit: cover;
        border: 1px solid var(--app-border);
        border-radius: var(--app-radius);
    }

    .article-prose {
        max-width: 760px;
        margin: 0 auto;
        padding: clamp(2.5rem, 5vw, 4rem) 0;
    }

    .article-prose p,
    .article-prose ul,
    .article-prose ol {
        margin-bottom: 1.35rem;
        color: #343a40;
        font-size: 1.0625rem;
        line-height: 1.8;
    }

    .article-prose h2,
    .article-prose h3,
    .article-prose h4 {
        margin: 2rem 0 0.75rem;
        font-weight: 700;
        letter-spacing: -0.025em;
    }

    .article-prose h2 {
        font-size: 1.75rem;
    }

    .article-prose h3 {
        font-size: 1.4rem;
    }

    .article-prose ul,
    .article-prose ol {
        padding-left: 1.35rem;
    }

    .article-prose li {
        margin-bottom: 0.45rem;
    }

    .article-prose a {
        color: var(--app-primary-dark);
        text-decoration: underline;
        text-underline-offset: 0.15em;
    }

    .article-prose img {
        height: auto;
        margin: 1.5rem 0;
        border-radius: 0.5rem;
    }

    .article-prose blockquote {
        margin: 2rem 0;
        padding-left: 1.25rem;
        color: var(--app-body);
        border-left: 3px solid var(--app-primary);
        font-style: italic;
    }

    .article-prose hr {
        margin: 2rem 0;
        border-color: var(--app-border);
    }

    .article-author {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        max-width: 760px;
        margin: 0 auto clamp(2.5rem, 5vw, 4rem);
        padding: 1.25rem 1.5rem;
        background: var(--app-surface);
        border: 1px solid var(--app-border);
        border-radius: var(--app-radius);
    }

    .article-author-info {
        display: flex;
        align-items: center;
        gap: 0.85rem;
    }

    .article-avatar {
        display: grid;
        place-items: center;
        width: 46px;
        height: 46px;
        color: var(--app-primary-dark);
        background: var(--app-primary-tint);
        border-radius: 50%;
        font-weight: 700;
    }

    .article-author-name {
        margin: 0;
        font-size: 0.95rem;
        font-weight: 700;
    }

    .article-author-label {
        margin: 0;
        color: var(--app-muted);
        font-size: 0.8125rem;
    }

    /* About */
    .about-page {
        padding-bottom: clamp(3rem, 6vw, 5rem);
    }

    .about-section {
        padding: clamp(2.5rem, 5vw, 4rem) 0;
        border-top: 1px solid var(--app-border-soft);
    }

    .about-figure {
        margin: 0;
    }

    .about-figure img {
        display: block;
        width: 100%;
        height: auto;
        aspect-ratio: 4 / 3;
        object-fit: cover;
        border: 1px solid var(--app-border);
        border-radius: var(--app-radius);
    }

    .prose {
        max-width: 68ch;
        color: var(--app-body);
        line-height: 1.75;
    }

    .prose > :last-child {
        margin-bottom: 0;
    }

    .prose a {
        color: var(--app-primary-dark);
    }

    .mission-panel {
        padding: clamp(2rem, 4vw, 3rem);
        background: var(--app-primary-tint);
        border-left: 4px solid var(--app-primary);
        border-radius: 0 var(--app-radius) var(--app-radius) 0;
    }

    .mission-panel .prose {
        color: #29425f;
    }

    /* Contact */
    .contact-page {
        padding-bottom: clamp(3rem, 6vw, 5rem);
    }

    .contact-aside h2 {
        margin-bottom: 1rem;
        font-size: clamp(1.5rem, 3vw, 1.9rem);
        letter-spacing: -0.025em;
    }

    .contact-aside h3 {
        margin-bottom: 0.75rem;
        font-size: 1rem;
        font-weight: 700;
    }

    .contact-aside ul {
        padding-left: 0;
        list-style: none;
    }

    .contact-aside li {
        position: relative;
        margin-bottom: 0.6rem;
        padding-left: 1.5rem;
    }

    .contact-aside li::before {
        position: absolute;
        top: 0.6em;
        left: 0;
        width: 0.4rem;
        height: 0.4rem;
        background: var(--app-primary);
        border-radius: 50%;
        content: "";
    }

    .contact-note {
        margin-top: 1.5rem;
        padding-left: 1rem;
        color: var(--app-body);
        border-left: 3px solid var(--app-primary);
        line-height: 1.7;
    }

    .contact-form-card {
        padding: clamp(1.5rem, 4vw, 2.5rem);
        background: var(--app-surface);
        border: 1px solid var(--app-border);
        border-radius: var(--app-radius);
        box-shadow: var(--app-shadow);
    }

    .contact-form-card h2 {
        margin-bottom: 0.5rem;
        font-size: clamp(1.4rem, 3vw, 1.75rem);
        letter-spacing: -0.025em;
    }

    .contact-form-intro {
        margin-bottom: 1.5rem;
        color: var(--app-muted);
        font-size: 0.9rem;
    }

    .contact-required-note {
        margin-bottom: 1.25rem;
        color: var(--app-muted);
        font-size: 0.8125rem;
    }

    /* Footer */
    .site-footer {
        background: var(--app-surface);
        border-top: 1px solid var(--app-border);
    }

    .footer-brand {
        color: var(--app-ink);
        font-size: 1.1rem;
        font-weight: 700;
        letter-spacing: -0.02em;
        text-decoration: none;
    }

    .footer-brand:hover {
        color: var(--app-primary-dark);
    }

    .footer-tagline {
        max-width: 24rem;
        margin-top: 0.75rem;
        color: var(--app-muted);
        font-size: 0.9rem;
        line-height: 1.6;
    }

    .footer-nav {
        display: flex;
        flex-wrap: wrap;
        gap: 0.65rem 1.5rem;
        justify-content: flex-start;
    }

    .footer-nav a {
        color: var(--app-body);
        font-size: 0.9rem;
        font-weight: 500;
        text-decoration: none;
    }

    .footer-nav a:hover {
        color: var(--app-primary-dark);
    }

    .footer-rule {
        border-color: var(--app-border-soft);
        opacity: 1;
    }

    .footer-meta {
        color: var(--app-muted);
        font-size: 0.8125rem;
    }

    @media (min-width: 576px) {
        .article-card-link {
            align-items: stretch;
        }

        .article-card-media {
            flex-basis: 160px;
            width: 160px;
        }

        .article-card-media img {
            height: 100%;
            aspect-ratio: auto;
        }
    }

    @media (min-width: 768px) {
        .featured-card-link {
            flex-direction: row;
        }

        .featured-card-media {
            flex: 0 0 44%;
        }

        .featured-card-media img {
            height: 100%;
            min-height: 360px;
            aspect-ratio: auto;
        }

        .footer-nav {
            justify-content: flex-end;
        }
    }

    @media (min-width: 992px) {
        .article-card-media {
            flex-basis: 180px;
            width: 180px;
        }

        .position-lg-absolute {
            position: absolute !important;
        }

        .translate-middle-x-lg {
            transform: translateX(-50%) !important;
        }
    }

    @media (max-width: 991.98px) {
        .hero {
            padding-top: 2.5rem;
        }

        .hero-title {
            max-width: 14ch;
        }

        .featured-carousel .carousel-control-prev,
        .featured-carousel .carousel-control-next {
            display: none;
        }
    }

    @media (max-width: 575.98px) {
        .page-title {
            font-size: 2.35rem;
        }

        .hero-title {
            font-size: 2.55rem;
        }

        .article-title {
            font-size: 2rem;
        }

        .article-hero img {
            aspect-ratio: 16 / 10;
        }

        .article-author {
            align-items: flex-start;
            flex-direction: column;
        }

        .hero-carousel .carousel-control-prev,
        .hero-carousel .carousel-control-next {
            width: 2.25rem;
            height: 2.25rem;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        html {
            scroll-behavior: auto;
        }

        *,
        *::before,
        *::after {
            animation-duration: 0.01ms !important;
            animation-iteration-count: 1 !important;
            scroll-behavior: auto !important;
            transition-duration: 0.01ms !important;
        }
    }
</style>
