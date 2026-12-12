<?php

declare(strict_types=1);

use PsrMock\Psr7\Entities\Header;

it('should store the header name and value', function (): void {
    $name = 'Content-Type';
    $value = 'application/json';
    $header = new Header($name, $value);

    expect($header->getName())->toBe($name);
    expect($header->getValue())->toBe($value);
});

it('should allow updating the header value', function (): void {
    $name = 'Content-Type';
    $value = 'application/json';
    $header = new Header($name, $value);

    $newValue = 'text/html';
    $header->setValue($newValue);

    expect($header->getValue())->toBe($newValue);
});

it('should implement the Stringable interface', function (): void {
    $name = 'Content-Type';
    $value = 'application/json';
    $header = new Header($name, $value);

    expect((string) $header)->toBe("{$name}: {$value}");
});
