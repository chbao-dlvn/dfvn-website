<?php

namespace App\Http\Requests\Admin\FundDocument;

use Illuminate\Foundation\Http\FormRequest;
use Auth;

class FundDocumentRequest extends FormRequest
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
            'status' => 'required',
            'document_date' => 'required',
            'category' => 'required',
            'document_year' => 'required',

            'name_lang_vi'  => 'required_with:document_uri_lang_vi|required_without_all:name_lang_en,document_uri_lang_vi,document_uri_lang_en',
            'document_uri_lang_vi' => [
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
            'name_lang_en'  => 'required_with:document_uri_lang_en',
            'document_uri_lang_en' => [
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
            'status.required' => 'Status không được để trống !',
            'document_date.required' => 'Fund Document Date không được để trống!',
            'category.required' => 'Fund Document Category không được để trống!',
            'document_year.required' => 'Fund Document Year không được để trống!',
            
            'name_lang_vi.required_without_all' => 'Vui lòng nhập các trường: (Tiếng Việt) Fund Document  + Fund Document File hoặc (English) Fund Document  + Fund Document File.',
            'name_lang_vi.required_with' => 'Fund Document - Tiếng Việt không được để trống !',
            'document_uri_lang_vi.required_with' => 'Fund Document File - Tiếng Việt không được để trống !',
            
            'name_lang_en.required_with' => 'Fund Document - English không được để trống !',
            'document_uri_lang_en.required_with' => 'Fund Document File - English không được để trống !',
        ];
    }
}
