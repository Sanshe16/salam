<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class CheckBadWords implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $bad_words = bad_words();

        foreach ($bad_words as $badword)
        {
            preg_match("#\b". strtolower($badword) ."\b#", strtolower($value), $matches);

            if (!empty($matches))
            {
                $fail('The :attribute contains a word that is not allowed.');
            }
        }
    }
}
