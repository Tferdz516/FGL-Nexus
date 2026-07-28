<?php

declare(strict_types=1);

namespace App\Services\Auth;

use App\DTOs\Auth\LoginData;
use App\Exceptions\Auth\InvalidCredentialsException;
use App\Exceptions\Auth\TooManyLoginAttemptsException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

/**
 * Encapsulates all interaction with Laravel's authentication primitives
 * (the "web" guard and the RateLimiter) for the login and logout use
 * cases. Contains no HTTP response concerns (no redirects, no views)
 * so it can be reused from any entry point — web controller, console
 * command, or test.
 */
final class AuthenticationService
{
    /**
     * Maximum failed login attempts allowed per throttle key before
     * the account/IP combination is locked out.
     */
    private const MAX_ATTEMPTS = 5;

    /**
     * Lockout window, in seconds, once MAX_ATTEMPTS is exceeded.
     */
    private const DECAY_SECONDS = 60;

    /**
     * Attempt to authenticate against the "web" guard using the given
     * credentials. Applies login rate limiting keyed by email + IP so
     * a lockout on one account does not lock out every user behind
     * the same IP, and vice versa.
     *
     * Password verification itself is handled by Laravel's guard,
     * which compares against the hashed password using the framework's
     * default hashing driver — no custom hashing logic lives here.
     *
     * @throws TooManyLoginAttemptsException
     * @throws InvalidCredentialsException
     */
    public function attempt(LoginData $data, string $ip): void
    {
        $throttleKey = $this->throttleKey($data->email, $ip);

        if (RateLimiter::tooManyAttempts($throttleKey, self::MAX_ATTEMPTS)) {
            throw new TooManyLoginAttemptsException(
                RateLimiter::availableIn($throttleKey)
            );
        }

        $credentials = [
            'email' => $data->email,
            'password' => $data->password,
        ];

        if (! Auth::guard('web')->attempt($credentials, $data->remember)) {
            RateLimiter::hit($throttleKey, self::DECAY_SECONDS);

            throw new InvalidCredentialsException();
        }

        RateLimiter::clear($throttleKey);
    }

    /**
     * Log the current user out of the "web" guard and fully invalidate
     * their session, rotating the CSRF token in the process.
     */
    public function logout(Request $request): void
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

    /**
     * Build a rate-limiter key scoped to this email address and the
     * requesting IP address.
     */
    private function throttleKey(string $email, string $ip): string
    {
        return Str::lower($email) . '|' . $ip;
    }
}
