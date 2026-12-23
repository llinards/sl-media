<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Validator;

class EmailOrPhone implements ValidationRule
{
    /**
     * Run the validation rule.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $isValid = str_contains((string) $value, '@')
            ? Validator::make(['email' => $value], ['email' => 'email'])->passes()
            : $this->isPhoneNumber((string) $value);

        if (! $isValid) {
            $fail('site.contact.errors.contact_invalid')->translate();
        }
    }

    private function isPhoneNumber(string $value): bool
    {
        $digits = preg_match_all('/\d/', $value);

        return preg_match('/^[\d\s+().-]+$/', $value) === 1 && $digits >= 8 && $digits <= 15;
    }
}
