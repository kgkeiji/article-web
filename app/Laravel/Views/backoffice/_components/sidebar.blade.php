<div id="sidebar" class="collapse collapse-horizontal show">
    <aside class="bg-white border-end h-100 d-flex flex-column">

        {{-- BRAND HEADER --}}
        <div class="px-4 py-4 border-bottom">
            <div class="d-flex align-items-center gap-3">
                <img src="{{ asset('assets/images/logo-dark.png') }}" alt="TheArticle CMS Logo" class="sidebar-logo"
                    width="40" height="40">

                <div class="lh-sm">
                    <div class="fw-bold">Admin Portal</div>
                    <small class="text-body-secondary">TheArticle CMS</small>
                </div>
            </div>
        </div>

        {{-- NAVIGATION --}}
        <div class="flex-grow-1 overflow-y-auto px-3 py-4">

            {{-- BACKOFFICE --}}
            <div class="small fw-bold text-uppercase text-body-secondary px-3 mb-2">
                BackOffice
            </div>

            <ul class="nav flex-column gap-1">

                <li class="nav-item">
                    <a href="{{ route('backoffice.dashboard') }}"
                        class="nav-link d-flex align-items-center gap-3 rounded-3 px-3 py-2
                        {{ request()->routeIs('backoffice.dashboard') ? 'active' : '' }}"
                        @if (request()->routeIs('backoffice.dashboard')) aria-current="page" @endif>
                        <i class="bi bi-grid-1x2 fs-5"></i>
                        <span class="small fw-medium">Dashboard</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('backoffice.profile.show') }}"
                        class="nav-link d-flex align-items-center gap-3 rounded-3 px-3 py-2
                        {{ request()->routeIs('backoffice.profile.*') ? 'active' : '' }}"
                        @if (request()->routeIs('backoffice.profile.*')) aria-current="page" @endif>
                        <i class="bi bi-person-circle fs-5"></i>
                        <span class="small fw-medium">Profile</span>
                    </a>
                </li>

                {{-- ACCOUNT MANAGEMENT --}}
                <li class="nav-item mt-3">
                    <div class="small fw-bold text-uppercase text-body-secondary px-3 mb-2">
                        User Management
                    </div>

                    <ul class="nav flex-column gap-1">

                        <li>
                            <a href="{{ route('backoffice.admin_management.index') }}"
                                class="nav-link d-flex align-items-center gap-3 rounded-3 px-3 py-2
                                {{ request()->routeIs('backoffice.admin_management.*') ? 'active' : '' }}"
                                @if (request()->routeIs('backoffice.admin_management.*')) aria-current="page" @endif>
                                <i class="bi bi-person-gear fs-5"></i>
                                <span class="small fw-medium">Admin</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('backoffice.user-management.index') }}"
                                class="nav-link d-flex align-items-center gap-3 rounded-3 px-3 py-2
                                {{ request()->routeIs('backoffice.user-management.*') ? 'active' : '' }}"
                                @if (request()->routeIs('backoffice.user-management.*')) aria-current="page" @endif>
                                <i class="bi bi-people fs-5"></i>
                                <span class="small fw-medium">User</span>
                            </a>
                        </li>


                    </ul>
                </li>

                {{-- WEBSITE MANAGEMENT --}}
                <li class="mt-3">
                    <div class="small fw-bold text-uppercase text-body-secondary px-3 mb-2">
                        Website Management
                    </div>

                    <ul class="nav flex-column gap-1">
                        <li>
                            <a href="{{ route('backoffice.cms.articles') }}"
                                class="nav-link d-flex align-items-center gap-3 rounded-3 px-3 py-2
                                {{ request()->routeIs('backoffice.cms.articles*') ? 'active' : '' }}"
                                @if (request()->routeIs('backoffice.cms.articles*')) aria-current="page" @endif>
                                <i class="bi bi-newspaper fs-5"></i>
                                <span class="small fw-medium">Articles</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('backoffice.cms.messages') }}"
                                class="nav-link d-flex align-items-center gap-3 rounded-3 px-3 py-2
                                {{ request()->routeIs('backoffice.cms.messages*') ? 'active' : '' }}">
                                <i class="bi bi-envelope fs-5"></i>
                                <span class="small fw-medium">Messages</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('backoffice.cms.home.index') }}"
                                class="nav-link d-flex align-items-center gap-3 rounded-3 px-3 py-2
                                {{ request()->routeIs('backoffice.cms.home.*') ? 'active' : '' }}"
                                @if (request()->routeIs('backoffice.cms.home.*')) aria-current="page" @endif>
                                <i class="bi bi-house-door fs-5"></i>
                                <span class="small fw-medium">Home</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('backoffice.cms.about.index') }}"
                                class="nav-link d-flex align-items-center gap-3 rounded-3 px-3 py-2
                                {{ request()->routeIs('backoffice.cms.about.*') ? 'active' : '' }}"
                                @if (request()->routeIs('backoffice.cms.about.*')) aria-current="page" @endif>
                                <i class="bi bi-info-circle fs-5"></i>
                                <span class="small fw-medium">About</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('backoffice.cms.contact.index') }}"
                                class="nav-link d-flex align-items-center gap-3 rounded-3 px-3 py-2
                                {{ request()->routeIs('backoffice.cms.contact.*') ? 'active' : '' }}"
                                @if (request()->routeIs('backoffice.cms.contact.*')) aria-current="page" @endif>
                                <i class="bi bi-envelope fs-5"></i>
                                <span class="small fw-medium">Contact</span>
                            </a>
                        </li>
                    </ul>
                </li>

            </ul>
        </div>


    </aside>
</div>

<div id="sidebarMobile" class="offcanvas offcanvas-start d-md-none border-0" tabindex="-1"
    aria-labelledby="sidebarMobileLabel">

    <aside class="offcanvas-body bg-white h-100 p-0 d-flex flex-column">

        {{-- BRAND HEADER --}}
        <div class="px-4 py-4 border-bottom">
            <div class="d-flex align-items-center justify-content-between">

                <div class="d-flex align-items-center gap-3">
                    <img src="{{ asset('assets/images/logo-dark.png') }}" alt="TheArticle CMS Logo"
                        class="sidebar-logo" width="40" height="40">

                    <div class="lh-sm">
                        <div class="fw-bold" id="sidebarMobileLabel">
                            Admin Portal
                        </div>
                        <small class="text-body-secondary">
                            TheArticle CMS
                        </small>
                    </div>
                </div>

                <button type="button" class="btn btn-light btn-sm rounded-circle" data-bs-dismiss="offcanvas"
                    aria-label="Close sidebar">
                    <i class="bi bi-x-lg"></i>
                </button>

            </div>
        </div>

        {{-- NAVIGATION --}}
        <div class="flex-grow-1 overflow-y-auto px-3 py-4">

            <div class="small fw-bold text-uppercase text-body-secondary px-3 mb-2">
                BackOffice
            </div>

            <ul class="nav flex-column gap-1">

                <li>
                    <a href="{{ route('backoffice.dashboard') }}"
                        class="nav-link d-flex align-items-center gap-3 rounded-3 px-3 py-2
                        {{ request()->routeIs('backoffice.dashboard') ? 'active' : '' }}"
                        data-bs-dismiss="offcanvas"
                        @if (request()->routeIs('backoffice.dashboard')) aria-current="page" @endif>
                        <i class="bi bi-grid-1x2 fs-5"></i>
                        <span class="small fw-medium">Dashboard</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('backoffice.profile.show') }}"
                        class="nav-link d-flex align-items-center gap-3 rounded-3 px-3 py-2
                        {{ request()->routeIs('backoffice.profile.*') ? 'active' : '' }}"
                        data-bs-dismiss="offcanvas"
                        @if (request()->routeIs('backoffice.profile.*')) aria-current="page" @endif>
                        <i class="bi bi-person-circle fs-5"></i>
                        <span class="small fw-medium">Profile</span>
                    </a>
                </li>

                {{-- USER MANAGEMENT --}}
                <li class="mt-3">
                    <div class="small fw-bold text-uppercase text-body-secondary px-3 mb-2">
                        User Management
                    </div>

                    <ul class="nav flex-column gap-1">

                        <li>
                            <a href="{{ route('backoffice.user-management.index') }}"
                                class="nav-link d-flex align-items-center gap-3 rounded-3 px-3 py-2
                                {{ request()->routeIs('backoffice.user-management.*') ? 'active' : '' }}"
                                data-bs-dismiss="offcanvas"
                                @if (request()->routeIs('backoffice.user-management.*')) aria-current="page" @endif>
                                <i class="bi bi-people fs-5"></i>
                                <span class="small fw-medium">User Accounts</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('backoffice.admin_management.index') }}"
                                class="nav-link d-flex align-items-center gap-3 rounded-3 px-3 py-2
                                {{ request()->routeIs('backoffice.admin_management.*') ? 'active' : '' }}"
                                data-bs-dismiss="offcanvas"
                                @if (request()->routeIs('backoffice.admin_management.*')) aria-current="page" @endif>
                                <i class="bi bi-person-gear fs-5"></i>
                                <span class="small fw-medium">Admin Accounts</span>
                            </a>
                        </li>

                    </ul>
                </li>

                <li class="mt-3">
                    <div class="small fw-bold text-uppercase text-body-secondary px-3 mb-2">
                        Website Management
                    </div>

                    <ul class="nav flex-column gap-1">
                        <li>
                            <a href="{{ route('backoffice.cms.articles') }}"
                                class="nav-link d-flex align-items-center gap-3 rounded-3 px-3 py-2
                                {{ request()->routeIs('backoffice.cms.articles*') ? 'active' : '' }}"
                                data-bs-dismiss="offcanvas"
                                @if (request()->routeIs('backoffice.cms.articles*')) aria-current="page" @endif>
                                <i class="bi bi-newspaper fs-5"></i>
                                <span class="small fw-medium">Articles</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('backoffice.cms.messages') }}"
                                class="nav-link d-flex align-items-center gap-3 rounded-3 px-3 py-2
                                {{ request()->routeIs('backoffice.cms.messages*') ? 'active' : '' }}"
                                data-bs-dismiss="offcanvas"
                                @if (request()->routeIs('backoffice.cms.messages*')) aria-current="page" @endif>
                                <i class="bi bi-envelope fs-5"></i>
                                <span class="small fw-medium">Messages</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('backoffice.cms.home.index') }}"
                                class="nav-link d-flex align-items-center gap-3 rounded-3 px-3 py-2
                                {{ request()->routeIs('backoffice.cms.home.*') ? 'active' : '' }}"
                                data-bs-dismiss="offcanvas"
                                @if (request()->routeIs('backoffice.cms.home.*')) aria-current="page" @endif>
                                <i class="bi bi-house-door fs-5"></i>
                                <span class="small fw-medium">Home</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('backoffice.cms.about.index') }}"
                                class="nav-link d-flex align-items-center gap-3 rounded-3 px-3 py-2
                                {{ request()->routeIs('backoffice.cms.about.*') ? 'active' : '' }}"
                                data-bs-dismiss="offcanvas"
                                @if (request()->routeIs('backoffice.cms.about.*')) aria-current="page" @endif>
                                <i class="bi bi-info-circle fs-5"></i>
                                <span class="small fw-medium">About</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('backoffice.cms.contact.index') }}"
                                class="nav-link d-flex align-items-center gap-3 rounded-3 px-3 py-2
                                {{ request()->routeIs('backoffice.cms.contact.*') ? 'active' : '' }}"
                                data-bs-dismiss="offcanvas"
                                @if (request()->routeIs('backoffice.cms.contact.*')) aria-current="page" @endif>
                                <i class="bi bi-envelope fs-5"></i>
                                <span class="small fw-medium">Contact</span>
                            </a>
                        </li>
                    </ul>
                </li>

            </ul>
        </div>

    </aside>
</div>

@section('page-styles')
    <style>
        .sidebar-logo {
            width: 40px !important;
            height: 40px !important;
            object-fit: contain !important;
            flex-shrink: 0 !important;
        }

        /* SIDEBAR NAVIGATION */
        #sidebar .nav-link,
        #sidebarMobile .nav-link {
            color: var(--bs-secondary-color) !important;
            transition: all 0.2s ease-in-out;
        }

        #sidebar aside {
            width: 260px;
            min-width: 260px;
        }

        #sidebarMobile {
            width: 280px;
        }

        #sidebar .nav-link:hover,
        #sidebarMobile .nav-link:hover {
            background-color: var(--bs-primary-bg-subtle);
            color: var(--bs-primary) !important;
        }

        #sidebar .nav-link.active,
        #sidebarMobile .nav-link.active {
            background-color: var(--bs-primary);
            color: #fff !important;
        }

        #sidebar .nav-link.active i,
        #sidebarMobile .nav-link.active i {
            color: #fff;
        }

        /* NAVIGATION ICONS */
        #sidebar .nav-link i,
        #sidebarMobile .nav-link i {
            width: 22px;
            text-align: center;
        }

        /* SIDEBAR SCROLLBAR */
        #sidebar aside,
        #sidebarMobile aside {
            min-height: 100%;
        }

        /* MOBILE OFFCANVAS */
        #sidebarMobile {
            --bs-offcanvas-width: 280px;
        }

        #sidebarMobile .offcanvas-body {
            overflow-x: hidden;
        }
    </style>
@endsection

@section('page-scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const logoutBtn = document.getElementById('logoutBtn');

            logoutBtn.addEventListener('click', function(event) {
                event.preventDefault();

                Swal.fire({
                    title: 'Are you sure?',
                    text: 'Do you want to log out?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, log out!',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('logoutForm').submit();
                    }
                });
            });
        });
    </script>
@endsection
