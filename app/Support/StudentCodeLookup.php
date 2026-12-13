<?php

namespace App\Support;

use App\Models\StudentCode;
use RuntimeException;

class StudentCodeLookup
{
    public function hash(string $code): string
    {
        $key = config('identity.student_code_hmac_key');

        if (! is_string($key) || strlen($key) < 32) {
            throw new RuntimeException('STUDENT_CODE_HMAC_KEY must contain at least 32 characters.');
        }

        if ($code === '') {
            throw new RuntimeException('Student code cannot be empty.');
        }

        return hash_hmac('sha256', $code, $key);
    }

    public function findActive(string $code): ?StudentCode
    {
        return StudentCode::query()
            ->where('code_hmac', $this->hash($code))
            ->whereNull('revoked_at')
            ->first();
    }
}
