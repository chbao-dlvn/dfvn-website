<?php

namespace App\Http\Requests\Api\Core;

use App\Http\Requests\Api\Request;

class CalculateRequest extends Request
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            '_token' => 'required',
            'qrcode' => 'required',
        ];
    }
}
