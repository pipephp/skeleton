<?php

it('serves the home page', function () {
    [$status, $headers, $body] = http('GET', '/');

    expect($status)->toBe(200)
        ->and($headers['content-type'][0])->toStartWith('text/html')
        ->and($body)->toContain('<h1>Hello PipePHP!</h1>')
        ->and($body)->toContain('<title>PipePHP</title>');
});

it('serves pages by file name', function () {
    [$status, , $body] = http('GET', '/about');

    expect($status)->toBe(200)->and($body)->toContain('<h1>About</h1>');
});

it('passes URL parameters to the page, escaped on output', function () {
    expect(http('GET', '/hello/world')[2])->toContain('<h1>Hello, world!</h1>')
        ->and(http('GET', '/hello/%3Cb%3E')[2])->toContain('<h1>Hello, &lt;b&gt;!</h1>');
});

it('answers JSON from pages/api/time.php', function () {
    [$status, $headers, $body] = http('GET', '/api/time');

    expect($status)->toBe(200)
        ->and($headers['content-type'][0])->toBe('application/json')
        ->and(json_decode($body, true))->toHaveKey('time');
});

it('shows pages/404.php for unknown URLs', function () {
    [$status, , $body] = http('GET', '/nope');

    expect($status)->toBe(404)->and($body)->toContain('Page not found');
});

it('serves files in public/ as they are', function () {
    [$status, $headers, $body] = http('GET', '/assets/app.css');

    expect($status)->toBe(200)
        ->and($headers['content-type'][0])->toStartWith('text/css')
        ->and($body)->toContain('font-family');
});

it('answers HEAD without a body', function () {
    [$status, , $body] = http('HEAD', '/');

    expect($status)->toBe(200)->and($body)->toBe('');
});
