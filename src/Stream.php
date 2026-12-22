<?php

declare(strict_types=1);

namespace PsrMock\Psr7;

use const SEEK_SET;

use Override;
use Psr\Http\Message\StreamInterface;
use PsrComponents\Http\Message\Stream as Inner;
use PsrMock\Psr7\Contracts\StreamContract;
use Stringable;

use function fstat;
use function is_array;
use function is_resource;
use function pclose;

/**
 * @psalm-api
 */
final readonly class Stream implements StreamContract, StreamInterface, Stringable
{
    private Inner $inner;

    private bool $isPipe;

    /**
     * @param null|resource|string $stream A PHP resource handle or the body as a string.
     */
    public function __construct(
        mixed $stream = null,
    ) {
        $isPipe = false;

        if (is_resource($stream)) {
            $stats = fstat($stream);
            $isPipe = is_array($stats) && ($stats['mode'] & 0o010000) !== 0;
        }

        $this->isPipe = $isPipe;
        $this->inner = new Inner($stream ?? '');
    }

    #[Override]
    public function __toString(): string
    {
        return (string) $this->inner;
    }

    #[Override]
    public function close(): void
    {
        if (! $this->isPipe) {
            $this->inner->close();

            return;
        }

        $resource = $this->inner->detach();

        if (is_resource($resource)) {
            pclose($resource);
        }
    }

    #[Override]
    public function detach(): mixed
    {
        return $this->inner->detach();
    }

    #[Override]
    public function eof(): bool
    {
        return $this->inner->eof();
    }

    #[Override]
    public function getContents(): string
    {
        return $this->inner->getContents();
    }

    #[Override]
    public function getMetadata(?string $key = null): mixed
    {
        return $this->inner->getMetadata($key);
    }

    #[Override]
    public function getSize(): ?int
    {
        return $this->inner->getSize();
    }

    public function isPipe(): bool
    {
        return $this->isPipe;
    }

    #[Override]
    public function isReadable(): bool
    {
        return $this->inner->isReadable();
    }

    #[Override]
    public function isSeekable(): bool
    {
        return $this->inner->isSeekable();
    }

    #[Override]
    public function isWritable(): bool
    {
        return $this->inner->isWritable();
    }

    #[Override]
    public function read(int $length): string
    {
        return $this->inner->read($length);
    }

    #[Override]
    public function rewind(): void
    {
        $this->inner->rewind();
    }

    #[Override]
    public function seek(int $offset, int $whence = SEEK_SET): void
    {
        $this->inner->seek($offset, $whence);
    }

    #[Override]
    public function tell(): int
    {
        return $this->inner->tell();
    }

    #[Override]
    public function write(string $string): int
    {
        return $this->inner->write($string);
    }
}
