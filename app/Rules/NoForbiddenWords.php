<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class NoForbiddenWords implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $forbidden = ['test', 'spam', 'xxx'];
        foreach ($forbidden as $w) {
            if (str_contains(strtolower($value), $w)) {
                $fail("Trường :attribute chứa từ cấm: '$w'");
            }
        }
    }

}
