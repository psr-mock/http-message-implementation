<?php

declare(strict_types=1);

namespace PsrMock\Psr7;

use InvalidArgumentException;
use Override;
use Psr\Http\Message\UriInterface;
use PsrMock\Psr7\Contracts\UriContract;

use Stringable;

use function in_array;

/**
 * @psalm-api
 */
final class Uri implements Stringable, UriContract, UriInterface
{
    public function __construct(
        string $url = '',
        public string $scheme = '',
        public string $host = '',
        public ?int $port = null,
        public string $user = '',
        public string $pass = '',
        public string $path = '',
        public string $query = '',
        public string $fragment = '',
    ) {
        if ('' !== $url) {
            $url = parse_url($url);

            if (false === $url || ! isset($url['host']) || ! isset($url['scheme']) || ! in_array($url['scheme'], ['http', 'https'], true)) {
                throw new InvalidArgumentException('Invalid URL');
            }

            $this->scheme = $url['scheme'] ?? '';
            $this->host = $url['host'] ?? '';
            $this->port = $url['port'] ?? null;
            $this->user = $url['user'] ?? '';
            $this->pass = $url['pass'] ?? '';
            $this->path = $url['path'] ?? '';
            $this->query = $url['query'] ?? '';
            $this->fragment = $url['fragment'] ?? '';
        }
    }

    #[Override]
    public function __toString(): string
    {
        $built = '';

        if ('' !== $this->scheme) {
            $built .= $this->scheme . '://';
        }

        if ('' !== $this->user) {
            $built .= $this->user;

            if ('' !== $this->pass) {
                $built .= ':' . $this->pass;
            }

            $built .= '@';
        }

        if ('' !== $this->host) {
            $built .= $this->host;
        }

        if (null !== $this->port) {
            $built .= ':' . $this->port;
        }

        if ('' !== $this->path) {
            $built .= $this->path;
        }

        if ('' !== $this->query) {
            $built .= '?' . $this->query;
        }

        if ('' !== $this->fragment) {
            $built .= '#' . $this->fragment;
        }

        return $built;
    }

    #[Override]
    public function getAuthority(): string
    {
        $userInfo = $this->getUserInfo();

        if ('' !== $userInfo) {
            $userInfo .= '@';
        }

        return $userInfo . $this->host . (null !== $this->port ? ':' . $this->port : '');
    }

    #[Override]
    public function getFragment(): string
    {
        return $this->fragment;
    }

    #[Override]
    public function getHost(): string
    {
        return $this->host;
    }

    #[Override]
    public function getPath(): string
    {
        return $this->path;
    }

    #[Override]
    public function getPort(): ?int
    {
        return $this->port;
    }

    #[Override]
    public function getQuery(): string
    {
        return $this->query;
    }

    #[Override]
    public function getScheme(): string
    {
        return $this->scheme;
    }

    #[Override]
    public function getUserInfo(): string
    {
        return $this->user . ('' !== $this->pass ? ':' . $this->pass : '');
    }

    #[Override]
    public function withFragment(string $fragment): self
    {
        $clone = clone $this;
        $clone->fragment = $fragment;

        return $clone;
    }

    #[Override]
    public function withHost(string $host): self
    {
        $clone = clone $this;
        $clone->host = $host;

        return $clone;
    }

    #[Override]
    public function withPath(string $path): self
    {
        $clone = clone $this;
        $clone->path = $path;

        return $clone;
    }

    #[Override]
    public function withPort(?int $port): self
    {
        if (null !== $port && ($port < 1 || $port > 65535)) {
            throw new InvalidArgumentException('Port must be between 1 and 65535');
        }

        $clone = clone $this;
        $clone->port = $port;

        return $clone;
    }

    #[Override]
    public function withQuery(string $query): self
    {
        $clone = clone $this;
        $clone->query = $query;

        return $clone;
    }

    #[Override]
    public function withScheme(string $scheme): self
    {
        $clone = clone $this;
        $clone->scheme = $scheme;

        return $clone;
    }

    #[Override]
    public function withUserInfo(string $user, ?string $password = null): self
    {
        $clone = clone $this;
        $clone->user = $user;
        $clone->pass = $password ?? '';

        return $clone;
    }
}
