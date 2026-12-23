<?php

namespace App\Http\Requests\Api\Customer;

use App\Http\Requests\Api\Request;

class CustomerPostRequest extends Request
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
            'name' => 'required',
            'phone' => 'required',
            '_token' => 'required',
            'cmnd' => 'required',
            'qrcode' => 'required',
//            'cmnd-image-a' => 'nullable|max:10240',
//            'cmnd-image-b' => 'nullable|max:10240',
            //            'image' => 'required',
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

        ];
    }

}

