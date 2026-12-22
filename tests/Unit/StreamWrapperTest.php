<?php

declare(strict_types=1);

use PsrMock\Psr7\Stream;

it('delegates to a psr-components stream', function (): void {
    $inner = (new ReflectionProperty(Stream::class, 'inner'))->getValue(new Stream('abc'));

    expect($inner)->toBeInstanceOf(PsrComponents\Http\Message\Stream::class);
});

it('treats null as an empty body', function (): void {
    expect((string) new Stream(null))->toBe('');
});

it('reports a pipe', function (): void {
    $pipe = popen('true', 'r');
    $stream = new Stream($pipe);

    expect($stream->isPipe())->toBeTrue();

    $stream->close();

    expect((new Stream('x'))->isPipe())->toBeFalse();
});
