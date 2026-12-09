<style>
    :root {
        --app-radius: 0.75rem;
        --app-border: #dee2e6;
        --app-shadow: 0 1px 3px rgba(33, 37, 41, 0.08);
    }

    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
        background: #f4f6f8;
        color: #212529;
        font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        -webkit-font-smoothing: antialiased;
    }

    h1, h2, h3, h4, h5, h6 {
        color: #212529;
        letter-spacing: -0.015em;
    }

    .navbar {
        min-height: 64px;
    }

    .navbar-brand {
        font-size: 1rem;
        letter-spacing: -0.01em;
    }

    .navbar > .dropdown,
    .navbar > div:last-child {
        margin-left: auto;
    }

    .navbar .dropdown {
        position: relative;
    }

    .navbar .dropdown-menu {
        right: 0;
        left: auto;
        min-width: 200px;
        max-width: calc(100vw - 1.5rem);
    }

    main,
    main > .container {
        min-width: 0;
    }

    .app-main,
    main.app-main {
        width: 100%;
        max-width: none;
        margin-inline: 0;
        padding-inline: clamp(0.75rem, 1.5vw, 1.25rem) !important;
    }

    .app-page-header {
        margin-bottom: 1.5rem;
    }

    .app-page-eyebrow {
        margin-bottom: 0.25rem;
        color: var(--bs-primary);
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        line-height: 1.4;
        text-transform: uppercase;
    }

    .app-page-title {
        margin-bottom: 0.25rem;
        color: #212529;
        font-size: clamp(1.5rem, 2vw, 1.75rem);
        font-weight: 700;
        letter-spacing: -0.015em;
        line-height: 1.25;
    }

    .app-page-description {
        max-width: 720px;
        margin-bottom: 0;
        color: #6c757d;
        font-size: 0.9375rem;
        line-height: 1.5;
    }

    main > .container {
        width: 100%;
    }

    .card {
        border: 1px solid var(--app-border) !important;
        border-radius: var(--app-radius) !important;
        box-shadow: var(--app-shadow) !important;
        overflow: hidden;
    }

    .card-header,
    .card-footer {
        border-color: var(--app-border) !important;
    }

    .card-header {
        background: #fff !important;
    }

    .card-footer {
        background: #f8f9fa !important;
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
    }

    .btn-sm {
        min-height: 34px;
    }

    .table {
        --bs-table-bg: #fff;
        margin-bottom: 0;
    }

    .table thead th {
        border-bottom-width: 1px;
        color: #495057;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.02em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .table tbody td {
        border-color: #edf0f2;
    }

    .table-responsive {
        scrollbar-width: thin;
    }

    .alert {
        margin: 1rem;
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

    .ck-editor__editable_inline {
        min-height: 260px;
    }

    footer {
        .footer-img {
            height: 20px;
        }

        p {
            margin: 0 !important;
        }
    }

    aside {
        width: 225px;
    }

    #sidebarMobile {
        --bs-offcanvas-width: 225px;
    }

    @media (max-width: 767.98px) {
        #sidebar {
            display: none !important;
        }
    }
</style>
