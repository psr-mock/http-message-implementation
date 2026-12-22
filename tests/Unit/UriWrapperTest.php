<?php

declare(strict_types=1);

use PsrMock\Psr7\Uri;

it('delegates to a psr-components Uri', function (): void {
    $inner = (new ReflectionProperty(Uri::class, 'inner'))->getValue(new Uri('https://a.com'));

    expect($inner)->toBeInstanceOf(PsrComponents\Http\Message\Uri::class);
});

it('builds from named components', function (): void {
    $uri = new Uri(scheme: 'https', host: 'example.com', port: 8080, user: 'u', pass: 'p', path: '/a', query: 'q=1', fragment: 'f');

    expect((string) $uri)->toBe('https://u:p@example.com:8080/a?q=1#f');
});

it('writes through public properties', function (): void {
    $uri = new Uri('https://a.com/x');
    $uri->host = 'b.com';
    $uri->port = 81;
    $uri->pass = 'secret';
    $uri->user = 'me';

    expect($uri->getHost())->toBe('b.com')
        ->and((string) $uri)->toBe('https://me:secret@b.com:81/x')
        ->and($uri->pass)->toBe('secret');
});

it('rejects a non-http URL', function (): void {
    new Uri('ftp://a.com');
})->throws(InvalidArgumentException::class, 'Invalid URL');

it('accepts an empty URL', function (): void {
    expect((string) new Uri(''))->toBe('');
});

it('returns psr-mock Uris from with methods', function (): void {
    expect((new Uri('https://a.com'))->withPath('/b'))->toBeInstanceOf(Uri::class);
});
