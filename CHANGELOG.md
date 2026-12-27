# Changelog

## 1.1.0

- Waits 120 seconds for an answer instead of 60, as a screenshot can take up to 90. A timeout you set yourself stays as it is. If your platform stops your code sooner, set `timeout` below its limit.
- Errors also carry the API's own code (`apiCode`), what to do about it (`fix`), and whether the same call may work later (`retryable`).
- Sends one request a call. A broken connection could make it two, and two screenshots.
- An exception of your own that extends one of ours can't declare an `$apiCode`, `$fix` or `$retryable` of its own any more.

## 1.0.1

- See the [releases](https://github.com/miketromba/screenshotapi-php/releases).
