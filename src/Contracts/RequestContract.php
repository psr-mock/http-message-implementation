<?php

declare(strict_types=1);

namespace PsrMock\Psr7\Contracts;

use Override;

use Psr\Http\Message\{RequestInterface, UriInterface};

interface RequestContract extends RequestInterface
{
    #[Override]
    public function getMethod(): string;

    #[Override]
    public function getRequestTarget(): string;

    #[Override]
    public function getUri(): UriInterface;

    #[Override]
    public function withMethod($method): static;

    #[Override]
    public function withRequestTarget(mixed $requestTarget): static;

    #[Override]
    public function withUri(UriInterface $uri, $preserveHost = false): static;
}
