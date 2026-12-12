<?php

declare(strict_types=1);

namespace PsrMock\Psr7;

use Override;
use Psr\Http\Message\{RequestInterface, StreamInterface, UriInterface};
use PsrMock\Psr7\Collections\Headers;

use PsrMock\Psr7\Contracts\RequestContract;

use function is_string;

/**
 * @psalm-api
 */
final class Request extends Message implements RequestContract, RequestInterface
{
    public string $requestTarget = '';

    public function __construct(
        private string $method = 'GET',
        private UriInterface | string $uri = '',
        private string $protocolVersion = '1.1',
        private ?Headers $headers = null,
        private ?StreamInterface $stream = null,
    ) {
        $this->uri = is_string($this->uri) ? new Uri($this->uri) : $this->uri;
        parent::__construct($this->protocolVersion, $this->headers, $this->stream);
    }

    #[Override]
    public function getMethod(): string
    {
        return $this->method;
    }

    #[Override]
    public function getRequestTarget(): string
    {
        return $this->requestTarget;
    }

    #[Override]
    public function getUri(): UriInterface
    {
        // @codeCoverageIgnoreStart
        if (is_string($this->uri)) {
            $this->uri = new Uri($this->uri);
        }
        // @codeCoverageIgnoreEnd

        return $this->uri;
    }

    #[Override]
    public function withMethod(string $method): static
    {
        $clone = clone $this;
        $clone->method = $method;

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

        return $clone;
    }
}
