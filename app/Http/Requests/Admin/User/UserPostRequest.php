<?php

namespace App\Http\Requests\Admin\User;

use Illuminate\Foundation\Http\FormRequest;
use Auth;

class UserPostRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        $user = Auth::user();
        return $user->can('user-create');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => [
                'same:confirm-password',
                'required',
                'min:8',
                'regex:/^.*(?=.{3,})(?=.*[a-zA-Z])(?=.*[0-9])(?=.*[\d\x])(?=.*[!@#$%^&*]).*$/',
            ],
            'confirm-password' => 'required|same:password|min:8',
            'roles' => 'required'
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'email.unique' => 'Email đã tồn tại!',
            'roles.required' => 'Vai trò không để trống!',
            'password' => 'Password cần chứa ít nhất 8 ký tự bào gồm: ký tự in hoa,ký tự in thường, chữ số, và ít nhất 1 ký tự đặc biệt (!@#$%^&*)',
            'confirm-password' => 'Password confirm không giống với password',
        ];
    }
}

