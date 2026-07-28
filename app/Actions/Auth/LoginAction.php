<?php

declare(strict_types=1);

namespace App\Actions\Auth;

use App\DTOs\Auth\LoginData;
use App\Exceptions\Auth\InvalidCredentialsException;
use App\Exceptions\Auth\TooManyLoginAttemptsException;
use App\Services\Auth\AuthenticationService;
use Illuminate\Http\Request;

/**
 * Orchestrates the "log a user in" use case: delegates credential
 * verification and rate limiting to AuthenticationService, then
 * regenerates the session ID on success to prevent session fixation.
 */
final class LoginAction
{
    public function __construct(
        private readonly AuthenticationService $authenticationService,
    ) {
    }

    /**
     * @throws TooManyLoginAttemptsException
     * @throws InvalidCredentialsException
     */
    public function execute(LoginData $data, Request $request): void
    {
        $this->authenticationService->attempt($data, $request->ip());

        // Regenerate the session ID now that the authenticated identity
        // has changed, to prevent session fixation attacks.
        $request->session()->regenerate();
    }
}
