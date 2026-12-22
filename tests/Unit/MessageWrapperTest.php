<?php

declare(strict_types=1);

use PsrMock\Psr7\Collections\Headers;
use PsrMock\Psr7\{Message, Request, Response, Stream, Uri};

it('delegates to psr-components messages', function (): void {
    $inner = new ReflectionProperty(Message::class, 'inner');

    expect($inner->getValue(new Request()))->toBeInstanceOf(PsrComponents\Http\Message\Request::class)
        ->and($inner->getValue(new Response()))->toBeInstanceOf(PsrComponents\Http\Message\Response::class);
});

it('hides a Host header it did not set', function (): void {
    $request = new Request('GET', 'https://a.com/x');

    expect($request->getHeaders())->toBe([])
        ->and($request->hasHeader('Host'))->toBeFalse()
        ->and($request->getHeader('host'))->toBe([])
        ->and($request->getHeaderLine('Host'))->toBe('')
        ->and($request->withUri(new Uri('https://b.com'))->getHeaders())->toBe([]);
});

it('keeps an explicit Host across withUri', function (): void {
    $request = (new Request('GET', 'https://a.com'))->withHeader('Host', 'c.com')->withUri(new Uri('https://b.com'));

    expect($request->getHeaders())->toBe(['Host' => ['c.com']]);
});

it('does not leak headers into the original', function (): void {
    $original = (new Request())->withHeader('X-B', '2');
    $original->withHeader('X-A', '1');

    expect($original->hasHeader('X-A'))->toBeFalse();
});

it('removes a header given no string values', function (): void {
    expect((new Response())->withHeader('X', 'a')->withHeader('X', [])->getHeaders())->toBe([]);
});

it('seeds headers from the collection', function (): void {
    $headers = new Headers();
    $headers->add('X-A', '1');

    expect((new Response(headers: $headers))->getHeaders())->toBe(['X-A' => ['1']]);
});

it('keeps an empty reason phrase', function (): void {
    expect((new Response())->getReasonPhrase())->toBe('')
        ->and((new Response())->withStatus(404)->getReasonPhrase())->toBe('')
        ->and((new Response())->withStatus(404, 'Nope')->getReasonPhrase())->toBe('Nope');
});

it('gives a psr-mock Stream as the default body', function (): void {
    $request = new Request();

    expect($request->getBody())->toBeInstanceOf(Stream::class)->toBe($request->getBody());
});

it('writes the request target through the property', function (): void {
    $request = new Request('GET', 'https://a.com/x');

    expect($request->getRequestTarget())->toBe('');

    $request->requestTarget = '/y';

    expect($request->getRequestTarget())->toBe('/y');
});

it('returns the exact Uri it was given', function (): void {
    $uri = new Uri('https://a.com');

    expect((new Request('GET', $uri))->getUri())->toBe($uri);
});
