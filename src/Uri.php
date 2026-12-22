<?php

declare(strict_types=1);

namespace PsrMock\Psr7;

use InvalidArgumentException;
use Override;
use Psr\Http\Message\UriInterface;
use PsrComponents\Http\Message\Uri as Inner;
use PsrMock\Psr7\Contracts\UriContract;
use Stringable;

use function explode;
use function in_array;
use function parse_url;

/**
 * @psalm-api
 */
final class Uri implements Stringable, UriContract, UriInterface
{
    private Inner $inner;

    private string $password = '';

    private string $username = '';

    public string $fragment {
        get => $this->inner->getFragment();
        set {
            $this->inner = $this->inner->withFragment($value);
        }
    }

    public string $host {
        get => $this->inner->getHost();
        set {
            $this->inner = $this->inner->withHost($value);
        }
    }

    public string $pass {
        get => $this->password;
        set {
            $this->applyUserInfo($this->username, $value);
        }
    }

    public string $path {
        get => $this->inner->getPath();
        set {
            $this->inner = $this->inner->withPath($value);
        }
    }

    public ?int $port {
        get => $this->inner->getPort();
        set {
            $this->inner = $this->inner->withPort($value);
        }
    }

    public string $query {
        get => $this->inner->getQuery();
        set {
            $this->inner = $this->inner->withQuery($value);
        }
    }

    public string $scheme {
        get => $this->inner->getScheme();
        set {
            $this->inner = $this->inner->withScheme($value);
        }
    }

    public string $user {
        get => $this->username;
        set {
            $this->applyUserInfo($value, $this->password);
        }
    }

    public function __construct(
        string $url = '',
        string $scheme = '',
        string $host = '',
        ?int $port = null,
        string $user = '',
        string $pass = '',
        string $path = '',
        string $query = '',
        string $fragment = '',
    ) {
        if ('' !== $url) {
            $parsed = parse_url($url);

            if (false === $parsed || ! isset($parsed['host'], $parsed['scheme']) || ! in_array($parsed['scheme'], ['http', 'https'], true)) {
                throw new InvalidArgumentException('Invalid URL');
            }

            $this->inner = new Inner($url);
            $parts = explode(':', $this->inner->getUserInfo(), 2);
            $this->username = $parts[0];
            $this->password = $parts[1] ?? '';

            return;
        }

        $this->inner = (new Inner())
            ->withScheme($scheme)
            ->withHost($host)
            ->withPort($port)
            ->withPath($path)
            ->withQuery($query)
            ->withFragment($fragment);
        $this->applyUserInfo($user, $pass);
    }

    #[Override]
    public function __toString(): string
    {
        return (string) $this->inner;
    }

    #[Override]
    public function getAuthority(): string
    {
        return $this->inner->getAuthority();
    }

    #[Override]
    public function getFragment(): string
    {
        return $this->inner->getFragment();
    }

    #[Override]
    public function getHost(): string
    {
        return $this->inner->getHost();
    }

    #[Override]
    public function getPath(): string
    {
        return $this->inner->getPath();
    }

    #[Override]
    public function getPort(): ?int
    {
        return $this->inner->getPort();
    }

    #[Override]
    public function getQuery(): string
    {
        return $this->inner->getQuery();
    }

    #[Override]
    public function getScheme(): string
    {
        return $this->inner->getScheme();
    }

    #[Override]
    public function getUserInfo(): string
    {
        return $this->inner->getUserInfo();
    }

    #[Override]
    public function withFragment(string $fragment): self
    {
        return $this->with($this->inner->withFragment($fragment));
    }

    #[Override]
    public function withHost(string $host): self
    {
        return $this->with($this->inner->withHost($host));
    }

    #[Override]
    public function withPath(string $path): self
    {
        return $this->with($this->inner->withPath($path));
    }

    #[Override]
    public function withPort(?int $port): self
    {
        return $this->with($this->inner->withPort($port));
    }

    #[Override]
    public function withQuery(string $query): self
    {
        return $this->with($this->inner->withQuery($query));
    }

    #[Override]
    public function withScheme(string $scheme): self
    {
        return $this->with($this->inner->withScheme($scheme));
    }

    #[Override]
    public function withUserInfo(string $user, ?string $password = null): self
    {
        $clone = clone $this;
        $clone->applyUserInfo($user, $password ?? '');

        return $clone;
    }

    private function applyUserInfo(string $user, string $password): void
    {
        $this->username = $user;
        $this->password = $password;
        $this->inner = $this->inner->withUserInfo($user, '' === $password ? null : $password);
    }

    private function with(Inner $inner): self
    {
        $clone = clone $this;
        $clone->inner = $inner;

        return $clone;
    }
}
