<?php

declare(strict_types=1);

namespace ScreenshotAPI\Exceptions;

/**
 * Any failed call. `errorCode` is the package's own word for the kind of error. The API's answer says the
 * rest, and each of the three is null when it doesn't.
 */
class APIException extends \RuntimeException
{
    /**
     * @param ?string $apiCode The API's `code`, such as `SCREENSHOT_FAILED`.
     * @param ?string $fix What to do about it, in a sentence.
     * @param ?bool $retryable Whether the same call may work later without a change.
     */
    public function __construct(
        string $message,
        public readonly int $statusCode,
        public readonly string $errorCode,
        public readonly ?string $apiCode = null,
        public readonly ?string $fix = null,
        public readonly ?bool $retryable = null,
    ) {
        parent::__construct($message, $statusCode);
    }
}
