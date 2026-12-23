<?php

namespace App\Http\Requests\Admin\InvestorRelationsNews;

use Illuminate\Foundation\Http\FormRequest;
use Auth;

class InvestorRelationsNewsRequest extends FormRequest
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

    protected $messages = [
        'invalid_format' => 'Tập tin chỉ được phép có các định dạng: .jpg, .jpeg, .png!',
        'file_not_found' => 'Tệp được chỉ định không tồn tại trong hệ thống!',
    ];

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'published_at' => 'required',
            'category' => 'required',

            'name_lang_vi'  => 'required_with:description_lang_vi,image_lang_vi|required_without_all:name_lang_en,description_lang_vi,description_lang_en,image_lang_vi,image_lang_en',
            'description_lang_vi'  => 'required_with:name_lang_vi,image_lang_vi',
            'image_lang_vi' => [
                'required_with:name_lang_vi,description_lang_vi',
                function ($attribute, $value, $fail) {
                    if (!empty($value) && !preg_match('/\.(jpg|jpeg|png)$/i', $value)) {
                        $fail($this->messages['invalid_format']);
                        return;
                    }

                    $absolutePath = public_path($value);

                    if (!empty($value) && !file_exists($absolutePath)) {
                        $fail($this->messages['file_not_found']);
                    }
                },
            ],

            'name_lang_en'  => 'required_with:description_lang_en,image_lang_en',
            'description_lang_en'  => 'required_with:name_lang_en,image_lang_en',
            'image_lang_en' => [
                'required_with:name_lang_en,description_lang_en',
                function ($attribute, $value, $fail) {
                    if (!empty($value) && !preg_match('/\.(jpg|jpeg|png)$/i', $value)) {
                        $fail($this->messages['invalid_format']);
                        return;
                    }

                    $absolutePath = public_path($value);

                    if (!empty($value) && !file_exists($absolutePath)) {
                        $fail($this->messages['file_not_found']);
                    }
                },
            ],
            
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
            'category.required' => 'Vui lòng nhập Category!',
            'published_at.required' => 'Vui lòng nhập Ngày đăng!',

            'name_lang_vi.required_without_all' => 'Vui lòng nhập các trường: (Tiếng Việt) Image + Title  + Body hoặc (English) Image + Title  + Body .',
            'name_lang_vi.required_with' => 'Title - Tiếng Việt không được để trống !',
            'description_lang_vi.required_with' => 'Body - Tiếng Việt không được để trống !',
            'image_lang_vi.required_with' => 'Image - Tiếng Việt không được để trống !',
            
            'name_lang_en.required_with' => 'Title - English không được để trống !',
            'description_lang_en.required_with' => 'Body - English không được để trống !',
            'image_lang_en.required_with' => 'Image - English không được để trống !',
        ];
    }
}
