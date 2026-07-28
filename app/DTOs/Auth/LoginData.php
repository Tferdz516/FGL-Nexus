<?php

declare(strict_types=1);

namespace App\DTOs\Auth;

/**
 * Immutable payload for the "log a user in" use case.
 * Built from LoginRequest, consumed by LoginAction / AuthenticationService.
 */
final readonly class LoginData
{
    public function __construct(
        public string $email,
        public string $password,
        public bool $remember = false,
    ) {
    }
}
