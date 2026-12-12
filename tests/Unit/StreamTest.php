<?php

declare(strict_types=1);

use Psr\Http\Message\StreamInterface;
use PsrMock\Psr7\Stream;

it('can get the stream contents', function (): void {
    $contents = 'Lorem ipsum dolor sit amet';
    $stream = new Stream($contents);

    expect($stream->getContents())
        ->toBe($contents);
});

it('can return the size of the stream', function (): void {
    $contents = 'Lorem ipsum dolor sit amet';
    $stream = new Stream($contents);

    expect($stream->getSize())
        ->toBe(\strlen($contents));
});

it('can tell the current position of the stream', function (): void {
    $contents = 'Lorem ipsum dolor sit amet';
    $stream = new Stream($contents);

    expect($stream->read(6))
        ->toEqual('Lorem ');

    expect($stream->tell())
        ->toBe(6);
});

it('can check if the stream is at the end', function (): void {
    $contents = 'Lorem ipsum dolor sit amet';
    $stream = new Stream($contents);

    expect($stream->eof())
        ->toBeFalse();

    expect($stream->read(\strlen($contents) + 1))
        ->toEqual($contents);

    expect($stream->eof())
        ->toBeTrue();
});

it('can rewind the stream', function (): void {
    $contents = 'Lorem ipsum dolor sit amet';
    $stream = new Stream($contents);

    expect($stream->read(6))
        ->toEqual('Lorem ');

    $stream->rewind();

    expect($stream->tell(0))
        ->toBe(0);
});

it('can read data from the stream', function (): void {
    $contents = 'Lorem ipsum dolor sit amet';
    $stream = new Stream($contents);

    expect($stream->read(11))
        ->toEqual('Lorem ipsum');
});

it('can write data to the stream', function (): void {
    $stream = new Stream();
    $stream->write('Lorem ipsum dolor sit amet');

    expect($stream)
        ->toEqual('Lorem ipsum dolor sit amet');
});

it('isWritable() returns false when a stream is unwriteable', function (): void {
    $stream = new Stream(fopen('php://temp', 'rb'));

    expect($stream->isWritable())
        ->toBeFalse();

    $stream = new Stream(fopen('php://temp', 'r+b'));

    expect($stream->isWritable())
        ->toBeTrue();

    $stream = new Stream(fopen('php://temp', 'wb'));

    expect($stream->isWritable())
        ->toBeTrue();

    $stream = new Stream(fopen('php://temp', 'w+b'));

    expect($stream->isWritable())
        ->toBeTrue();

    $stream = new Stream(fopen('php://temp', 'rw+b'));

    expect($stream->isWritable())
        ->toBeTrue();
});

test('seek() throws an exception', function (): void {
    $resource = fopen('php://temp', 'rb');
    $stream = new Stream($resource);
    $resource = null;
    $stream->seek(-100);
})->throws(RuntimeException::class);

test('rewind() throws an exception', function (): void {
    $resource = fopen('php://temp', 'r+b');
    $stream = new Stream($resource);
    $stream->close();
    $stream->rewind();
})->throws(RuntimeException::class);

test('read() throws an exception', function (): void {
    $resource = fopen('php://temp', 'r+b');
    $stream = new Stream($resource);
    $stream->read(-1000);
})->throws(RuntimeException::class);

test('read() returns an empty string when the length is zero', function (): void {
    $stream = new Stream('testing');
    expect($stream->read(0))->toBe('');
});

test('write() throws an exception', function (): void {
    $stream = new Stream(fopen('php://temp', 'rb'));
    $stream->write(uniqid());
})->throws(RuntimeException::class);

test('getContents() throws an exception', function (): void {
    $resource = fopen('php://temp', 'wb');
    $stream = new Stream($resource);
    $stream->close();
    $stream->getContents();
})->throws(RuntimeException::class);

test('getMetadata() returns an array', function (): void {
    $stream = new Stream();

    expect($stream->getMetadata())
        ->toBeArray();
});

test('getMetadata() returns null with a bad key', function (): void {
    $stream = new Stream();

    expect($stream->getMetadata(uniqid()))
        ->toBeNull();
});

it('should create a new stream from a file', function (): void {
    $file = __DIR__ . '/StreamTest.tmp';
    $stream = new Stream(fopen($file, 'wb'));

    expect($stream)
        ->toBeInstanceOf(StreamInterface::class);

    expect($stream->getMetadata('uri'))
        ->toBe($file);
});

it('should create a new stream from a resource', function (): void {
    $resource = fopen('php://memory', 'rw+b');
    fwrite($resource, 'Hello, world!');

    $stream = new Stream(stream_get_contents($resource, null, 0));

    expect($stream)
        ->toBeInstanceOf(StreamInterface::class);

    expect($stream->getContents())
        ->toBe('Hello, world!');

    expect((string) $stream)
        ->toBe('Hello, world!');

    fclose($resource);
});
