<?php

declare(strict_types=1);

namespace PsrMock\Psr7\Contracts;

use Override;
use Psr\Http\Message\StreamInterface;

interface StreamContract extends StreamInterface
{
    public function __toString(): string;

    #[Override]
    public function close(): void;

    #[Override]
    public function detach(): mixed;

    #[Override]
    public function eof(): bool;

    #[Override]
    public function getContents(): string;

    #[Override]
    public function getMetadata($key = null): mixed;

    #[Override]
    public function getSize(): ?int;

    #[Override]
    public function isReadable(): bool;

    #[Override]
    public function isSeekable(): bool;

    #[Override]
    public function isWritable(): bool;

    #[Override]
    public function read($length): string;

    #[Override]
    public function rewind(): void;

    #[Override]
    public function seek($offset, $whence = SEEK_SET): void;

    #[Override]
    public function tell(): int;

    #[Override]
    public function write($string): int;
}
