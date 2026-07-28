<?php

declare(strict_types=1);

namespace App\Exceptions\Auth;

use Exception;

/**
 * Thrown by AuthenticationService when Auth::attempt() fails.
 * Caught at the controller boundary and translated into a
 * standard Laravel ValidationException for the login form.
 */
final class InvalidCredentialsException extends Exception
{
    public function __construct(string $message = 'These credentials do not match our records.')
    {
        parent::__construct($message);
    }
}
