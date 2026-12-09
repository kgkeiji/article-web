<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="icon" type="image/png" href="{{ asset('assets/images/logo.png') }}">
@php
    $metaTitle = match (true) {
        request()->routeIs('web.home') => 'TheArticle — Stories worth sharing',
        request()->routeIs('web.about') => 'About — TheArticle',
        request()->routeIs('web.articles') => 'Articles — TheArticle',
        request()->routeIs('web.contact') => 'Contact — TheArticle',
        request()->routeIs('web.article') => (isset($article) && $article ? $article->name : 'Article') . ' — TheArticle',
        default => ($page_title ?? 'TheArticle') . ' — TheArticle',
    };
@endphp
<title>{{ $metaTitle }}</title>
<meta name="description" content="TheArticle brings stories, ideas, and perspectives worth sharing together in one considered reading experience.">
<meta name="theme-color" content="#ffffff">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
{{-- bootstrap icons --}}
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
