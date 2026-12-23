<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class DateMultiFormat implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
//        dd($value);
        $format='Y-m-d H:i:s';
        $dt = \DateTime::createFromFormat($format, $value);

        if ($dt === false) {
            if($attribute == 'published_at')
                $fail('Ngày xuất bản sai định dạng thời gian (Y-m-d H:i:s). ');
            if($attribute == 'expired_at')
                $fail('Ngày hết hạn sai định dạng thời gian (Y-m-d H:i:s). ');
        }
    }
}
