<?php

declare(strict_types=1);

namespace PsrMock\Psr7;

use Override;
use Psr\Http\Message\{ResponseInterface, StreamInterface};
use PsrMock\Psr7\Collections\Headers;
use PsrMock\Psr7\Contracts\ResponseContract;

/**
 * @psalm-api
 */
final class Response extends Message implements ResponseContract, ResponseInterface
{
    public function __construct(
        private int $statusCode = 200,
        private string $reasonPhrase = '',
        private string $protocolVersion = '1.1',
        private ?Headers $headers = null,
        private ?StreamInterface $stream = null,
    ) {
        parent::__construct($this->protocolVersion, $this->headers, $this->stream);
    }

    #[Override]
    public function getReasonPhrase(): string
    {
        return $this->reasonPhrase;
    }

    #[Override]
    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    #[Override]
    public function withStatus(int $code, string $reasonPhrase = ''): ResponseInterface
    {
        $clone = clone $this;
        $clone->statusCode = $code;
        $clone->reasonPhrase = $reasonPhrase;

        return $clone;
    }
}
