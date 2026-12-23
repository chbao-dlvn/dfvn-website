<?php

namespace App\Http\Requests\Api\User;

use App\Http\Requests\Api\ApiFormRequest;

class UserEmailRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'email' => ['required', 'email'],
        ];
    }
}
