<?php

use App\Laravel\Middlewares\TrustProxies;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

test('trusted local proxy headers set the forwarded host and scheme', function () {
    $request = Request::create('http://article-web.test/', 'GET', server: [
        'REMOTE_ADDR' => '127.0.0.1',
        'HTTP_X_FORWARDED_HOST' => 'highland-currency-linking-out.trycloudflare.com',
        'HTTP_X_FORWARDED_PROTO' => 'https',
    ]);

    try {
        (new TrustProxies)->handle($request, fn() => new Response);

        expect($request->getHost())->toBe('highland-currency-linking-out.trycloudflare.com')
            ->and($request->getScheme())->toBe('https');
    } finally {
        Request::setTrustedProxies([], Request::HEADER_X_FORWARDED_FOR);
    }
});

test('untrusted clients cannot override the request host with forwarded headers', function () {
    $request = Request::create('http://article-web.test/', 'GET', server: [
        'REMOTE_ADDR' => '203.0.113.10',
        'HTTP_X_FORWARDED_HOST' => 'highland-currency-linking-out.trycloudflare.com',
        'HTTP_X_FORWARDED_PROTO' => 'https',
    ]);

    try {
        (new TrustProxies)->handle($request, fn() => new Response);

        expect($request->getHost())->toBe('article-web.test')
            ->and($request->getScheme())->toBe('http');
    } finally {
        Request::setTrustedProxies([], Request::HEADER_X_FORWARDED_FOR);
    }
});
