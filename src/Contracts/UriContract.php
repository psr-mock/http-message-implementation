<?php

declare(strict_types=1);

namespace PsrMock\Psr7\Contracts;

use Override;
use Psr\Http\Message\UriInterface;

interface UriContract extends UriInterface
{
    public function __toString(): string;

    #[Override]
    public function getAuthority(): string;

    #[Override]
    public function getFragment(): string;

    #[Override]
    public function getHost(): string;

    #[Override]
    public function getPath(): string;

    #[Override]
    public function getPort(): ?int;

    #[Override]
    public function getQuery(): string;

    #[Override]
    public function getScheme(): string;

    #[Override]
    public function getUserInfo(): string;

    #[Override]
    public function withFragment($fragment): UriInterface;

    #[Override]
    public function withHost($host): UriInterface;

    #[Override]
    public function withPath($path): UriInterface;

    #[Override]
    public function withPort($port): UriInterface;

    #[Override]
    public function withQuery($query): UriInterface;

    #[Override]
    public function withScheme($scheme): UriInterface;

    #[Override]
    public function withUserInfo($user, $password = null): UriInterface;
}
