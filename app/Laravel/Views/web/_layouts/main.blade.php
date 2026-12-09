<!DOCTYPE html>
<html lang="en">

<head>
    @include('web._components.metas')
    @include('web._components.styles')
    @yield('page-styles')
</head>

<body>
    <a class="skip-link" href="#main-content">Skip to content</a>

    @include('web._components.topbar')

    <main id="main-content" class="site-main">
        @yield('content')
    </main>

    @include('web._components.footer')
    @include('web._components.scripts')
    @yield('page-scripts')
</body>

</html>
