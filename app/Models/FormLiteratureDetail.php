<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class FormLiteratureDetail extends Model
{
    use HasFactory;
    protected $table = 'dfvn_formsliterature_detail';
    public $timestamps = false;
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */

     protected $fillable = [
        'id',
        'formsliterature_id',
        'language_id',
        'path_alias',
        'path_langcode',
        'name',
        'field_forms_literature_document',
        'document_uri',
        'search_title',
    ];


    public function formLiteratures()
    {
        return $this->belongsTo(FormLiterature::class);
    }
}
