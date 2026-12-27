<?php

declare(strict_types=1);

namespace ScreenshotAPI\Exceptions;

class InvalidAPIKeyException extends APIException
{
    public function __construct(
        string $message,
        ?string $apiCode = null,
        ?string $fix = null,
        ?bool $retryable = null,
    ) {
        parent::__construct($message, 403, 'invalid_api_key', $apiCode, $fix, $retryable);
    }
}
