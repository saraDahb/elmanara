<?php

namespace App\Services\Authorization;

class RecentPasswordConfirmation
{
    public function confirmed(): bool
    {
        $confirmedAt = app('session.store')->get('auth.password_confirmed_at');

        return is_numeric($confirmedAt)
            && now()->timestamp - (int) $confirmedAt <= (int) config('auth.password_timeout', 10800);
    }
}
