<?php

declare(strict_types=1);

namespace PsrMock\Psr7\Contracts;

use Override;

use Psr\Http\Message\{MessageInterface, StreamInterface};

interface MessageContract extends MessageInterface
{
    #[Override]
    public function getBody(): StreamInterface;

    #[Override]
    public function getHeader($name): array;

    #[Override]
    public function getHeaderLine($name): string;

    #[Override]
    public function getHeaders(): array;

    #[Override]
    public function getProtocolVersion(): string;

    #[Override]
    public function hasHeader($name): bool;

    /**
     * @param string          $name
     * @param string|string[] $value
     */
    #[Override]
    public function withAddedHeader($name, $value): static;

    #[Override]
    public function withBody(StreamInterface $body): static;

    /**
     * @param string          $name
     * @param string|string[] $value
     */
    #[Override]
    public function withHeader($name, $value): static;

    /**
     * @param string[][] $headers
     */
    public function withHeaders(array $headers): static;

    #[Override]
    public function withoutHeader($name): static;

    #[Override]
    public function withProtocolVersion($version): static;
}
