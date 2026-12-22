<?php

declare(strict_types=1);

use PsrMock\Psr7\{Message, Request};

it('supports subclasses defined outside the package', function (): void {
    $message = new class() extends Message {};

    expect($message->withHeader('X-A', '1')->getHeaders())->toBe(['X-A' => ['1']]);
});

it('resets the request target to an empty string', function (): void {
    $request = (new Request())->withRequestTarget('/a')->withRequestTarget('');

    expect($request->getRequestTarget())->toBe('');

    $request->requestTarget = '';

    expect($request->getRequestTarget())->toBe('');
});
