<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required',
            'phone' => 'required|digits:10',
            'email' => 'required|email',
            'province' => 'required',
        ];
    }
    public function messages()
    {
        return [
            'name.required' => 'Thông tin bắt buộc',
            'phone.required' => 'Thông tin bắt buộc',
            'phone.digits' => 'Số điện thoại 10 số',
            'email.required' => 'Thông tin bắt buộc',
            'email.email' => 'Email sai định dạng',
            'province.required' => 'Thông tin bắt buộc',
        ];
    }
}
