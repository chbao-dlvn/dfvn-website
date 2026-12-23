<?php

namespace App\Http\Requests\Admin\InformationDisclosure;

use Illuminate\Foundation\Http\FormRequest;
use Auth;

class InformationDisclosureRequest extends FormRequest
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
            'category_infomation_disclo'                => 'required',
            'status'                                    => 'required',
            'disclosure_categor_value'                  => 'required',
            'disclosure_year'                           => 'required',
            'document_date'                             => 'required',
           
            'name_lang_vi'  => 'required_with:document_uri_lang_vi.*|required_without_all:document_uri_lang_vi.*,name_lang_en,document_uri_lang_en.*',
            'document_uri_lang_vi.*' => [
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
            'name_lang_en'  => 'required_with:document_uri_lang_en.*',
            'document_uri_lang_en.*' => [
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
            'category_infomation_disclo.required'       => 'Fund Category không được để trống!',
            'status.required'                           => 'Published không được để trống !',
            'disclosure_categor_value.required'         => 'Document Type Category không được để trống!',
            'disclosure_year.required'                  => 'Published Year không được để trống!',
            'document_date.required'                    => 'Created Date không được để trống!',

            'name_lang_vi.required_with' => 'Information disclosure - Tiếng Việt không được để trống !',
            'name_lang_vi.required_without_all' => 'Vui lòng nhập các trường: (Tiếng Việt) Information disclosure  + Document File hoặc (English) Information disclosure  + Document File.',
            'document_uri_lang_vi.*.required_with' => 'Document File - Tiếng Việt không được để trống !',
            'name_lang_en.required_with' => 'Information disclosure - English không được để trống !',
            'document_uri_lang_en.*.required_with' => 'Document File - English không được để trống !',
        ];
    }
}
