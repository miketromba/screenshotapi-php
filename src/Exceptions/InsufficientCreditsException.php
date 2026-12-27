<?php

declare(strict_types=1);

namespace ScreenshotAPI\Exceptions;

class InsufficientCreditsException extends APIException
{
    public function __construct(
        string $message,
        public readonly int $balance,
        ?string $apiCode = null,
        ?string $fix = null,
        ?bool $retryable = null,
    ) {
        parent::__construct($message, 402, 'insufficient_credits', $apiCode, $fix, $retryable);
    }
}
