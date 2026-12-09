<header class="site-header">
    <nav class="navbar navbar-expand-lg py-0" aria-label="Primary navigation">
        <div class="container position-relative flex-nowrap gap-2">
            <a class="navbar-brand d-inline-flex align-items-center gap-2" href="{{ route('web.home') }}">
                <img src="{{ asset('assets/images/logo-dark.png') }}" alt="" class="brand-logo" width="28"
                    height="28">
                <span class="brand-wordmark fst-italic">TheArticle</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-lg-end" id="navbarSupportedContent">
                <ul class="navbar-nav mb-2 mb-lg-0 mt-2 mt-lg-0 position-lg-absolute start-50 translate-middle-x-lg">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('web.home') ? 'active' : '' }}"
                            @if (request()->routeIs('web.home')) aria-current="page" @endif
                            href="{{ route('web.home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('web.about') ? 'active' : '' }}"
                            @if (request()->routeIs('web.about')) aria-current="page" @endif
                            href="{{ route('web.about') }}">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('web.articles', 'web.article') ? 'active' : '' }}"
                            @if (request()->routeIs('web.articles', 'web.article')) aria-current="page" @endif
                            href="{{ route('web.articles') }}">Articles</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('web.contact') ? 'active' : '' }}"
                            @if (request()->routeIs('web.contact')) aria-current="page" @endif
                            href="{{ route('web.contact') }}">Contact</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2">
                    @auth('user')
                        <div class="dropdown">
                            <button class="account-toggle" type="button" id="navbarDropdown" data-bs-toggle="dropdown"
                                aria-expanded="false" aria-label="Account menu for {{ auth('user')->user()->name }}">
                                <span class="account-name d-none d-xl-inline">
                                    {{ auth('user')->user()->name }}
                                </span>
                                <i class="bi bi-chevron-down account-chevron" aria-hidden="true"></i>
                                <span class="account-avatar" aria-hidden="true">
                                    <i class="bi bi-person"></i>
                                </span>
                            </button>

                            <ul class="dropdown-menu dropdown-menu-end mt-2" aria-labelledby="navbarDropdown">
                                <li>
                                    <a href="{{ route('portal.profile.show') }}"
                                        class="dropdown-item d-flex align-items-center gap-2 py-2">
                                        <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
                                        Go to Portal
                                    </a>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('portal.auth.login') }}" class="btn btn-sm btn-outline-primary px-3">
                            <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i>
                            Sign In
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>
</header>
