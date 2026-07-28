<?php

declare(strict_types=1);

namespace App\Actions\Auth;

use App\Services\Auth\AuthenticationService;
use Illuminate\Http\Request;

/**
 * Orchestrates the "log a user out" use case.
 */
final class LogoutAction
{
    public function __construct(
        private readonly AuthenticationService $authenticationService,
    ) {
    }

    public function execute(Request $request): void
    {
        $this->authenticationService->logout($request);
    }
}
