<?php

namespace App\Support;

use Normalizer;
use RuntimeException;

class EmailBlindIndex
{
    public static function make(string $email): string
    {
        $key = config('identity.email_lookup_hmac_key');

        if (! is_string($key) || strlen($key) < 32) {
            throw new RuntimeException('EMAIL_LOOKUP_HMAC_KEY must contain at least 32 characters.');
        }

        $normalized = Normalizer::normalize(trim($email), Normalizer::FORM_C);

        if (! is_string($normalized)) {
            throw new RuntimeException('Email address could not be normalized.');
        }

        return hash_hmac('sha256', mb_strtolower($normalized, 'UTF-8'), $key);
    }
}
