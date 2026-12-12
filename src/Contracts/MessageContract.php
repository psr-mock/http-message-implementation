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
    public function getHeader(string $name): array;

    #[Override]
    public function getHeaderLine(string $name): string;

    #[Override]
    public function getHeaders(): array;

    #[Override]
    public function getProtocolVersion(): string;

    #[Override]
    public function hasHeader(string $name): bool;

    /**
     * @param string|string[] $value
     */
    #[Override]
    public function withAddedHeader(string $name, mixed $value): static;

    #[Override]
    public function withBody(StreamInterface $body): static;

    /**
     * @param string|string[] $value
     */
    #[Override]
    public function withHeader(string $name, mixed $value): static;

    /**
     * @param string[][] $headers
     */
    public function withHeaders(array $headers): static;

    #[Override]
    public function withoutHeader(string $name): static;

    #[Override]
    public function withProtocolVersion(string $version): static;
}
