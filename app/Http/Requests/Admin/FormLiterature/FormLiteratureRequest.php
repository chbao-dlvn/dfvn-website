<?php

namespace App\Http\Requests\Admin\FormLiterature;

use Illuminate\Foundation\Http\FormRequest;
use Auth;

class FormLiteratureRequest extends FormRequest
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
            'category' => 'required',
            'sub_category' => 'required',

            'name_lang_vi'  => 'required_with:field_forms_literature_document_lang_vi,document_uri_lang_vi|required_without_all:name_lang_en,field_forms_literature_document_lang_vi,field_forms_literature_document_lang_en,document_uri_lang_vi,document_uri_lang_en',
            'field_forms_literature_document_lang_vi'  => 'required_with:name_lang_vi,document_uri_lang_vi',
            'document_uri_lang_vi' => [
                'required_with:name_lang_vi,field_forms_literature_document_lang_vi',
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
            
            'name_lang_en'  => 'required_with:field_forms_literature_document_lang_en,document_uri_lang_en',
            'field_forms_literature_document_lang_en'  => 'required_with:name_lang_en,document_uri_lang_en',
            'document_uri_lang_en' => [
                'required_with:name_lang_en,field_forms_literature_document_lang_en',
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
            'category.required' => 'Danh mục không được để trống!',
            'sub_category.required' => 'Danh mục con không được để trống!',

            'name_lang_vi.required_without_all' => 'Vui lòng nhập các trường: (Tiếng Việt) Forms & Literature  + Forms Literature Doc File hoặc (English) Forms & Literature  + Forms Literature Doc File.',
            'name_lang_vi.required_with' => 'Forms & Literature - Tiếng Việt không được để trống !',
            'field_forms_literature_document_lang_vi.required_with' => 'Forms & Literature Document name - Tiếng Việt không được để trống !',
            'document_uri_lang_vi.required_with' => 'Forms Literature Doc File - Tiếng Việt không được để trống !',
            'name_lang_en.required_with' => 'Forms & Literature - English không được để trống !',
            'field_forms_literature_document_lang_en.required_with' => 'Forms & Literature Document name - English không được để trống !',
            'document_uri_lang_en.required_with' => 'Forms Literature Doc File - English không được để trống !',
        ];
    }
}
