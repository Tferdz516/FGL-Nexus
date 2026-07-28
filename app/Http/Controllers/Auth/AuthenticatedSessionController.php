<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Actions\Auth\LoginAction;
use App\Actions\Auth\LogoutAction;
use App\Exceptions\Auth\InvalidCredentialsException;
use App\Exceptions\Auth\TooManyLoginAttemptsException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

final class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Domain exceptions (invalid credentials / rate limited) are
     * translated into a standard Laravel ValidationException here,
     * so the login form's $errors bag ("email" field) renders them
     * exactly like any other validation error — no special-casing
     * needed in the Blade view.
     */
    public function store(LoginRequest $request, LoginAction $action): RedirectResponse
    {
        try {
            $action->execute($request->toDto(), $request);
        } catch (TooManyLoginAttemptsException|InvalidCredentialsException $e) {
            throw ValidationException::withMessages([
                'email' => $e->getMessage(),
            ]);
        }

        return redirect()->intended(route('dashboard'));
    }

    public function destroy(Request $request, LogoutAction $action): RedirectResponse
    {
        $action->execute($request);

        return redirect()->route('login');
    }
}
