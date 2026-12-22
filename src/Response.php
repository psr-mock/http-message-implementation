<?php

declare(strict_types=1);

namespace PsrMock\Psr7;

use Override;
use Psr\Http\Message\{ResponseInterface, StreamInterface};
use PsrComponents\Http\Message\Response as Inner;
use PsrMock\Psr7\Collections\Headers;
use PsrMock\Psr7\Contracts\ResponseContract;

use function assert;

/**
 * @psalm-api
 */
final class Response extends Message implements ResponseContract, ResponseInterface
{
    private string $reasonPhrase;

    public function __construct(
        int $statusCode = 200,
        string $reasonPhrase = '',
        string $protocolVersion = '1.1',
        ?Headers $headers = null,
        ?StreamInterface $stream = null,
    ) {
        $this->inner = new Inner($statusCode, reason: $reasonPhrase);
        $this->reasonPhrase = $reasonPhrase;
        parent::__construct($protocolVersion, $headers, $stream);
    }

    #[Override]
    public function getReasonPhrase(): string
    {
        return $this->reasonPhrase;
    }

    #[Override]
    public function getStatusCode(): int
    {
        return $this->response()->getStatusCode();
    }

    #[Override]
    public function withStatus(int $code, string $reasonPhrase = ''): ResponseInterface
    {
        $clone = clone $this;
        $clone->inner = $this->response()->withStatus($code, $reasonPhrase);
        $clone->reasonPhrase = $reasonPhrase;

        return $clone;
    }

    private function response(): Inner
    {
        $inner = $this->inner;
        assert($inner instanceof Inner);

        return $inner;
    }
}
