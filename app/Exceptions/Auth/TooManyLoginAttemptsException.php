<?php

declare(strict_types=1);

namespace App\Exceptions\Auth;

use Exception;

/**
 * Thrown by AuthenticationService when the login rate limiter has
 * been exceeded for the current email + IP throttle key.
 */
final class TooManyLoginAttemptsException extends Exception
{
    public function __construct(
        public readonly int $secondsUntilAvailable,
    ) {
        parent::__construct(
            "Too many login attempts. Please try again in {$secondsUntilAvailable} seconds."
        );
    }
}
