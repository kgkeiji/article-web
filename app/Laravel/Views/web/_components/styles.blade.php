<style>
    :root {
        --app-primary: #0d6efd;
        --app-radius: 0.75rem;
        --app-border: #dee2e6;
        --app-muted: #6c757d;
        --app-shadow: 0 1px 3px rgba(33, 37, 41, 0.08);
    }

    body {
        display: flex !important;
        flex-direction: column !important;
        min-height: 100vh !important;
        background: #f8f9fa;
        color: #212529;
        font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        -webkit-font-smoothing: antialiased;
    }

    h1, h2, h3, h4, h5, h6 {
        color: #212529;
        letter-spacing: -0.015em;
    }

    .container {
        max-width: 1140px;
    }

    .navbar {
        min-height: 64px;
        border-bottom: 1px solid rgba(33, 37, 41, 0.08);
    }

    .navbar-brand {
        font-weight: 700;
        letter-spacing: -0.02em;
    }

    .navbar .nav-link {
        padding: 0.5rem 0.75rem !important;
        color: #495057;
        border-radius: 0.5rem;
        font-weight: 500;
    }

    .navbar .nav-link.active {
        color: var(--bs-primary) !important;
        background: var(--bs-primary-bg-subtle);
    }

    @media (max-width: 991.98px) {
        #navbarSupportedContent {
            position: absolute;
            top: 100%;
            right: 0.75rem;
            left: 0.75rem;
            z-index: 1025;
            padding: 0.75rem;
            background: #fff;
            border: 1px solid var(--app-border);
            border-radius: 0.75rem;
            box-shadow: 0 0.5rem 1.25rem rgba(33, 37, 41, 0.12);
        }

        #navbarSupportedContent .navbar-nav {
            width: 100%;
        }

        #navbarSupportedContent > div {
            padding-top: 0.5rem;
            border-top: 1px solid var(--app-border);
        }

        #navbarSupportedContent .dropdown-menu {
            position: static;
            width: 100%;
            margin-top: 0.5rem;
        }
    }

    .card,
    .contact-card {
        border: 1px solid var(--app-border) !important;
        border-radius: var(--app-radius) !important;
        box-shadow: var(--app-shadow) !important;
    }

    .card-header,
    .card-footer {
        border-color: var(--app-border) !important;
    }

    .form-label {
        margin-bottom: 0.45rem;
        color: #343a40;
        font-size: 0.875rem;
        font-weight: 600;
    }

    .form-control,
    .form-select {
        min-height: 44px;
        border-color: #ced4da;
        border-radius: 0.5rem;
    }

    textarea.form-control {
        min-height: 120px;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: var(--bs-primary);
        box-shadow: 0 0 0 0.2rem rgba(var(--bs-primary-rgb), 0.12);
    }

    .btn {
        min-height: 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 0.5rem;
        font-weight: 600;
        transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    }

    .btn-sm {
        min-height: 34px;
    }

    .btn-lg {
        min-height: 48px;
    }

    .alert {
        border: 0;
        border-radius: 0.625rem;
    }

    .dropdown-menu {
        border: 1px solid var(--app-border);
        border-radius: 0.625rem;
        box-shadow: 0 0.5rem 1.25rem rgba(33, 37, 41, 0.12);
    }

    .pagination {
        margin-bottom: 0;
    }

    .page-link {
        border-radius: 0.375rem !important;
        margin-inline: 0.125rem;
    }

    footer {
        .footer-img {
            height: 20px;
        }

        p {
            margin: 0 !important;
        }
    }

    .nav-link,
    .btn {
        border-radius: 0.5rem;
    }

    @media (min-width: 992px) {
        .position-lg-absolute {
            position: absolute !important;
        }

        .translate-middle-x-lg {
            transform: translateX(-50%) !important;
        }
    }
</style>
