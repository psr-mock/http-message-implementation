<?php

declare(strict_types=1);

namespace PsrMock\Psr7;

use Override;
use Psr\Http\Message\{RequestInterface, StreamInterface, UriInterface};
use PsrComponents\Http\Message\Request as Inner;
use PsrMock\Psr7\Collections\Headers;
use PsrMock\Psr7\Contracts\RequestContract;

use function assert;
use function is_string;

/**
 * @psalm-api
 */
final class Request extends Message implements RequestContract, RequestInterface
{
    private ?string $target = null;

    private UriInterface $uri;

    public string $requestTarget {
        get => $this->target ?? '';
        set {
            if ('' === $value) {
                $this->target = null;

                return;
            }

            $this->inner = $this->request()->withRequestTarget($value);
            $this->target = $value;
        }
    }

    public function __construct(
        string $method = 'GET',
        UriInterface | string $uri = '',
        string $protocolVersion = '1.1',
        ?Headers $headers = null,
        ?StreamInterface $stream = null,
    ) {
        $this->uri = is_string($uri) ? new Uri($uri) : $uri;
        $this->inner = new Inner($method, $this->uri);
        parent::__construct($protocolVersion, $headers, $stream);
    }

    #[Override]
    public function getMethod(): string
    {
        return $this->request()->getMethod();
    }

    #[Override]
    public function getRequestTarget(): string
    {
        return $this->requestTarget;
    }

    #[Override]
    public function getUri(): UriInterface
    {
        return $this->uri;
    }

    #[Override]
    public function withMethod(string $method): static
    {
        $clone = clone $this;
        $clone->inner = $this->request()->withMethod($method);

        return $clone;
    }

    #[Override]
    public function withRequestTarget(string $requestTarget): static
    {
        $clone = clone $this;
        $clone->requestTarget = $requestTarget;

        return $clone;
    }

    #[Override]
    public function withUri(UriInterface $uri, bool $preserveHost = false): static
    {
        $clone = clone $this;
        $clone->uri = $uri;
        $clone->inner = $this->request()->withUri($uri, $this->hasHeader('Host'));

        return $clone;
    }

    private function request(): Inner
    {
        $inner = $this->inner;
        assert($inner instanceof Inner);

        return $inner;
    }
}
