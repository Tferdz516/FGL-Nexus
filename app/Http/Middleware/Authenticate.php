<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

/**
 * Extends the framework's own Authenticate middleware to point
 * unauthenticated, non-JSON requests at our named "login" route
 * instead of the framework default of "/login" (which happens to
 * match here, but this keeps it explicit and refactor-safe).
 */
final class Authenticate extends Middleware
{
    protected function redirectTo(Request $request): ?string
    {
        return $request->expectsJson() ? null : route('login');
    }
}
