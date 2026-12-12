<?php

declare(strict_types=1);

namespace PsrMock\Psr7\Contracts;

use Override;
use Psr\Http\Message\ResponseInterface;

interface ResponseContract extends ResponseInterface
{
    #[Override]
    public function getReasonPhrase(): string;

    #[Override]
    public function getStatusCode(): int;

    #[Override]
    public function withStatus(int $code, string $reasonPhrase = ''): ResponseInterface;
}
