<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FundDocumentDetail extends Model
{
    use HasFactory;
    protected $table = 'dfvn_fund_document_detail';
    public $timestamps = false;
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */

     protected $fillable = [
        'id',
        'fund_document_id',
        'language_id',
        'path_alias',
        'path_langcode',
        'name',
        'fund_document_name',
        'document_uri',
        'search_title',
    ];
}
