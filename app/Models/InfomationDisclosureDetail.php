<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class InfomationDisclosureDetail extends Model
{
    use HasFactory;
    protected $table = 'dfvn_infomation_disclosure_detail';
    public $timestamps = false;
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */

    protected $fillable = [
        'id',
        'infomation_disclosure_id',
        'language_id',
        'path_alias',
        'path_langcode',
        'name',
        'body_info_disclosure_value',
        'document_uri',
        'body_info_disclosure_summary',
        'body_info_disclosure_format'
    ];


    public function infomationDisclosures()
    {
        return $this->belongsTo(InformationDisclosure::class);
    }
}
