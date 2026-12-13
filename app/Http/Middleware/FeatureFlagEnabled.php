<?php

namespace App\Http\Middleware;

use App\Enums\FeatureFlagKey;
use App\Services\FeatureFlags\FeatureFlagService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class FeatureFlagEnabled
{
    public function __construct(private readonly FeatureFlagService $featureFlags) {}

    public function handle(Request $request, Closure $next, string $key): Response
    {
        $flag = FeatureFlagKey::tryFrom($key)
            ?? throw new \InvalidArgumentException("Unknown feature flag [{$key}].");

        if (! $this->featureFlags->enabled($flag)) {
            return response()
                ->view('deferred', status: Response::HTTP_OK)
                ->header('X-Robots-Tag', 'noindex, nofollow');
        }

        return $next($request);
    }
}
