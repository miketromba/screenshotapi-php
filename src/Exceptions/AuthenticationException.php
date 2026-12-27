<?php

declare(strict_types=1);

namespace ScreenshotAPI\Exceptions;

class AuthenticationException extends APIException
{
    public function __construct(
        string $message,
        ?string $apiCode = null,
        ?string $fix = null,
        ?bool $retryable = null,
    ) {
        parent::__construct($message, 401, 'authentication_error', $apiCode, $fix, $retryable);
    }
}
