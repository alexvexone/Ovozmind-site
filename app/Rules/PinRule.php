<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Validator;
use Illuminate\Translation\PotentiallyTranslatedString;

class PinRule implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  Closure(string): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $validator = Validator::make([
            'pin' => $value,
        ], [
            'pin' => ['string', 'size:14', 'regex:/(^[0-9]*$)/u'],
        ]);

        if ($validator->fails()) {
            $fail(__('validation.pin'));
        }
    }
}
