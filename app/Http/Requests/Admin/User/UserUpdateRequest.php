<?php

namespace App\Http\Requests\Admin\User;

use Illuminate\Foundation\Http\FormRequest;
use Auth;

class UserUpdateRequest extends FormRequest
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
        if($this->request->get('password') == "*********" && $this->request->get('confirm-password') == "*********"){
            return [
                'name' => 'required',
                'email' => 'required|email|unique:users,email,'.$this->user->id,
                'roles' => 'required'
            ];
        }
        return [
            'name' => 'required',
            'email' => 'required|email|unique:users,email,'.$this->user->id,
            'password' => [
                'same:confirm-password',
                'required',
                'min:8',
                'regex:/^.*(?=.{3,})(?=.*[a-zA-Z])(?=.*[0-9])(?=.*[\d\x])(?=.*[!@#$%^&*]).*$/',
            ],
            'roles' => 'required'
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge(['id' => $this->route('id')]);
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
            'roles.required' => 'Role không để trống!',
            'password' => 'Password cần chứa ít nhất 8 ký tự bao gồm: ký tự in hoa,ký tự in thường, chữ số, và ít nhất 1 ký tự đặc biệt (!@#$%^&*)',
            'confirm-password' => 'Password confirm không giống với password',
        ];
    }
}

