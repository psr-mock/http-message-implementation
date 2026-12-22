<?php

declare(strict_types=1);

namespace PsrMock\Psr7;

use Override;
use Psr\Http\Message\{MessageInterface, StreamInterface};
use PsrComponents\Http\Message\Response as Carrier;
use PsrMock\Psr7\Collections\Headers;
use PsrMock\Psr7\Contracts\MessageContract;

use function is_array;
use function is_string;

abstract class Message implements MessageContract, MessageInterface
{
    private ?StreamInterface $body = null;

    private bool $explicitHost = false;

    protected MessageInterface $inner;

    public function __construct(
        string $protocolVersion = '1.1',
        ?Headers $headers = null,
        ?StreamInterface $stream = null,
    ) {
        if (! isset($this->inner)) {
            $this->inner = new Carrier();
        }

        $this->inner = $this->inner->withProtocolVersion($protocolVersion);

        if ($headers instanceof Headers) {
            foreach ($headers->all() as $name => $values) {
                $this->addHeader((string) $name, $values);
            }
        }

        if ($stream instanceof StreamInterface) {
            $this->body = $stream;
            $this->inner = $this->inner->withBody($stream);
        }
    }

    #[Override]
    final public function getBody(): StreamInterface
    {
        if (! $this->body instanceof StreamInterface) {
            $this->body = new Stream();
            $this->inner = $this->inner->withBody($this->body);
        }

        return $this->body;
    }

    #[Override]
    final public function getHeader(string $name): array
    {
        if ($this->hidden($name)) {
            return [];
        }

        return $this->inner->getHeader($name);
    }

    #[Override]
    final public function getHeaderLine(string $name): string
    {
        return implode(',', $this->getHeader($name));
    }

    #[Override]
    final public function getHeaders(): array
    {
        $headers = [];

        foreach ($this->inner->getHeaders() as $name => $values) {
            if (! $this->hidden((string) $name)) {
                $headers[$name] = $values;
            }
        }

        return $headers;
    }

    #[Override]
    final public function getProtocolVersion(): string
    {
        return $this->inner->getProtocolVersion();
    }

    #[Override]
    final public function hasHeader(string $name): bool
    {
        return ! $this->hidden($name) && $this->inner->hasHeader($name);
    }

    #[Override]
    final public function withAddedHeader(string $name, mixed $value): static
    {
        $clone = clone $this;
        $clone->addHeader($name, $value);

        return $clone;
    }

    #[Override]
    final public function withBody(
        StreamInterface $body,
    ): static {
        if ($body === $this->body) {
            return $this;
        }

        $clone = clone $this;
        $clone->body = $body;
        $clone->inner = $this->inner->withBody($body);

        return $clone;
    }

    #[Override]
    final public function withHeader(string $name, mixed $value): static
    {
        return $this->withoutHeader($name)->withAddedHeader($name, $value);
    }

    #[Override]
    final public function withHeaders(array $headers): static
    {
        $clone = clone $this;

        foreach ($headers as $name => $value) {
            if (! is_string($name)) {
                continue;
            }

            $clone = $clone->withHeader($name, $value);
        }

        return $clone;
    }

    #[Override]
    final public function withoutHeader(string $name): static
    {
        $clone = clone $this;
        $clone->inner = $this->inner->withoutHeader($name);

        if (self::isHost($name)) {
            $clone->explicitHost = false;
        }

        return $clone;
    }

    #[Override]
    final public function withProtocolVersion(string $version): static
    {
        $clone = clone $this;
        $clone->inner = $this->inner->withProtocolVersion($version);

        return $clone;
    }

    private function addHeader(string $name, mixed $value): void
    {
        $values = self::strings($value);

        if ([] === $values) {
            return;
        }

        if (self::isHost($name) && ! $this->explicitHost) {
            $this->inner = $this->inner->withoutHeader($name);
            $this->explicitHost = true;
        }

        $this->inner = $this->inner->withAddedHeader($name, $values);
    }

    private function hidden(string $name): bool
    {
        return ! $this->explicitHost && self::isHost($name);
    }

    private static function isHost(string $name): bool
    {
        return 'host' === strtolower(trim($name));
    }

    /**
     * @return list<string>
     */
    private static function strings(mixed $value): array
    {
        if (is_string($value)) {
            return [$value];
        }

        $strings = [];

        if (is_array($value)) {
            foreach ($value as $item) {
                if (is_string($item)) {
                    $strings[] = $item;
                }
            }
        }

        return $strings;
    }
}
