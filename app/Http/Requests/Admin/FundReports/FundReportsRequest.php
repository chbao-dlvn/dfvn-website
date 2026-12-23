<?php

namespace App\Http\Requests\Admin\FundReports;

use Illuminate\Foundation\Http\FormRequest;
use Auth;

class FundReportsRequest extends FormRequest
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
        'invalid_format' => 'Tập tin chỉ được phép có các định dạng: .xls, .xlsx, .pdf, .doc, .docx!',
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
            'category' => 'required',
            'status' => 'required',
            'report_category_id' => 'required',
            'year' => 'required',
            'published_at' => 'required',
            
            'name_lang_vi'  => 'required_with:file_lang_vi|required_without_all:name_lang_en,file_lang_vi,file_lang_en',
            'file_lang_vi'  => [
                'required_with:name_lang_vi',
                function ($attribute, $value, $fail) {
                    if (!empty($value) && !preg_match('/\.(xls|xlsx|pdf|doc|docx)$/i', $value)) {
                        $fail($this->messages['invalid_format']);
                        return;
                    }

                    $absolutePath = public_path($value);

                    if (!empty($value) && !file_exists($absolutePath)) {
                        $fail($this->messages['file_not_found']);
                    }
                },
            ],

            'name_lang_en'  => 'required_with:file_lang_en',
            'file_lang_en'  => [
                'required_with:name_lang_en',
                function ($attribute, $value, $fail) {
                    if (!empty($value) && !preg_match('/\.(xls|xlsx|pdf|doc|docx)$/i', $value)) {
                        $fail($this->messages['invalid_format']);
                        return;
                    }

                    $absolutePath = public_path($value);

                    if (!empty($value) && !file_exists($absolutePath)) {
                        $fail($this->messages['file_not_found']);
                    }
                },
            ]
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
            'category.required' => 'Category không được để trống !',
            'status.required' => 'Status không được để trống !',
            'report_category_id.required' => 'Fund Reports Category không được để trống !',
            'year.required' => 'Fund Reports Year không được để trống !',
            'published_at.required' => 'Fund Reports Published Date không được để trống !',
            
            'name_lang_vi.required_without_all' => 'Vui lòng nhập các trường: (Tiếng Việt) Fund Reports Name  + Fund Reports File hoặc (English) Fund Reports Name  + Fund Reports File.',
            'name_lang_vi.required_with' => 'Fund Reports Name - Tiếng Việt không được để trống !',
            'file_lang_vi.required_with' => 'Fund Reports File - Tiếng Việt không được để trống !',

            'name_lang_en.required_with' => 'Fund Reports Name - English không được để trống !',
            'file_lang_en.required_with' => 'Fund Reports File - English không được để trống !',
        ];
    }
}
