<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidationRequest implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (is_array($value)) {
            foreach ($value as $v) {
                self::validation($v, $fail);
            }
            return;
        }
        self::validation($value, $fail);
    }

    public function  validation($value, $fail)
    {
        $error = 'Text chứa script vui lòng nhập lại!';
        $match = '/<script\b[^>]*>(.*?)<\/script>/is';
        preg_match($match, $value, $matches);
        if (count($matches) > 0) {
            $fail($error);
        }

        $match = '/javascript:/is';
        preg_match($match, $value, $matches);
        if (count($matches) > 0) {
            $fail($error);
        }

        $match = '/<object>/is';
        preg_match($match, $value, $matches);
        if (count($matches) > 0) {
            $fail($error);
        }

        $match = '/<embed>/is';
        preg_match($match, $value, $matches);
        if (count($matches) > 0) {
            $fail($error);
        }

        $match = '/text\/x-scriptlet/is';
        preg_match($match, $value, $matches);
        if (count($matches) > 0) {
            $fail($error);
        }

        $match = '/<form(.*?)<\/form>/is';
        preg_match($match, $value, $matches);
        if (count($matches) > 0) {
            $fail($error);
        }


        $match = '/(\s|\W)on(?!load)([a-z]|\s+)+=/is';
        preg_match($match, $value, $matches);
        if (count($matches) > 0) {
            $fail($error);
        }
    }
}
