<?php

namespace App\Http\Middleware;

use App\Services\Authorization\StaffTotpGuard;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireStaffTotp
{
    public function __construct(private readonly StaffTotpGuard $totpGuard) {}

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null) {
            abort(Response::HTTP_UNAUTHORIZED);
        }

        if (! $this->totpGuard->mayUseAuthenticatedArea($user)) {
            abort(Response::HTTP_FORBIDDEN, 'Staff access remains disabled until TOTP verification is implemented.');
        }

        return $next($request);
    }
}
